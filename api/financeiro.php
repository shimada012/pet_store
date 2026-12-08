<?php
/* Painel Administrador — relatório financeiro (somente leitura).
   periodo = 7 | 30 | 90 | 365 | todos   (padrão: 30 dias)
   "Recebido" = pedidos com pagamento_status 'pago'; "A receber" = pedidos 'aguardando'. */
require_once __DIR__ . '/../config.php';
sessao_iniciar();

if (!ADMIN_LIVRE) {
    try {
        if (!usuario_atual())  json_erro('Faça login para continuar.', 401);
        if (!eh_admin_banco()) json_erro('Acesso restrito a administradores.', 403);
    } catch (Throwable $e) { erro_banco($e); }
}
exigir_metodo('GET');

try {
    $periodo = (string)($_GET['periodo'] ?? '30');
    if (!in_array($periodo, ['7', '30', '90', '365', 'todos'], true)) json_erro('Período inválido.', 400);

    $where = ''; $args = [];
    if ($periodo !== 'todos') { $where = 'AND pe.criado_em >= DATE_SUB(NOW(), INTERVAL ' . (int)$periodo . ' DAY)'; }

    /* ---- Resumo ---- */
    $r = db()->query("SELECT
            COALESCE(SUM(CASE WHEN pe.pagamento_status = 'pago' THEN pe.total END), 0)       AS recebido,
            COALESCE(SUM(CASE WHEN pe.pagamento_status = 'aguardando' THEN pe.total END), 0) AS a_receber,
            COALESCE(SUM(CASE WHEN pe.pagamento_status = 'pago' THEN pe.frete END), 0)       AS frete,
            SUM(pe.pagamento_status = 'pago')       AS pedidos_pagos,
            SUM(pe.pagamento_status = 'aguardando') AS pedidos_aguardando
        FROM pedidos pe WHERE 1=1 $where")->fetch();
    $pagos = (int)$r['pedidos_pagos'];
    $resumo = [
        'recebido'           => round((float)$r['recebido'], 2),
        'a_receber'          => round((float)$r['a_receber'], 2),
        'frete'              => round((float)$r['frete'], 2),
        'pedidos_pagos'      => $pagos,
        'pedidos_aguardando' => (int)$r['pedidos_aguardando'],
        'ticket_medio'       => $pagos > 0 ? round((float)$r['recebido'] / $pagos, 2) : 0,
    ];
    $it = db()->query("SELECT COALESCE(SUM(i.quantidade), 0) FROM itens_pedido i JOIN pedidos pe ON pe.id = i.pedido_id
                       WHERE pe.pagamento_status = 'pago' $where");
    $resumo['unidades'] = (int)$it->fetchColumn();

    /* ---- Por forma de pagamento (só recebido) ---- */
    $metodos = db()->query("SELECT pe.pagamento_metodo AS metodo, COUNT(*) AS pedidos, COALESCE(SUM(pe.total), 0) AS valor
        FROM pedidos pe WHERE pe.pagamento_status = 'pago' $where GROUP BY pe.pagamento_metodo ORDER BY valor DESC")->fetchAll();
    $metodos = array_map(fn($m) => ['metodo' => $m['metodo'], 'pedidos' => (int)$m['pedidos'], 'valor' => round((float)$m['valor'], 2)], $metodos);

    /* ---- Recebido por mês (últimos 6 meses, independe do período escolhido) ---- */
    $linhas = db()->query("SELECT DATE_FORMAT(pe.criado_em, '%Y-%m') AS mes, COALESCE(SUM(pe.total), 0) AS valor
        FROM pedidos pe WHERE pe.pagamento_status = 'pago' AND pe.criado_em >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 5 MONTH), '%Y-%m-01')
        GROUP BY mes")->fetchAll(PDO::FETCH_KEY_PAIR);
    $meses = [];
    for ($i = 5; $i >= 0; $i--) {
        $k = date('Y-m', strtotime("first day of -$i month"));
        $meses[] = ['mes' => $k, 'valor' => round((float)($linhas[$k] ?? 0), 2)];
    }

    /* ---- Produtos que mais faturaram ---- */
    $top = db()->query("SELECT i.nome, SUM(i.quantidade) AS unidades, SUM(i.preco * i.quantidade) AS valor
        FROM itens_pedido i JOIN pedidos pe ON pe.id = i.pedido_id
        WHERE pe.pagamento_status = 'pago' $where GROUP BY i.nome ORDER BY valor DESC LIMIT 5")->fetchAll();
    $top = array_map(fn($t) => ['nome' => $t['nome'], 'unidades' => (int)$t['unidades'], 'valor' => round((float)$t['valor'], 2)], $top);

    /* ---- Últimos pedidos ---- */
    $ult = db()->query("SELECT pe.numero, pe.cliente_nome, pe.pagamento_metodo AS metodo, pe.pagamento_status AS status, pe.total, pe.criado_em
        FROM pedidos pe WHERE 1=1 $where ORDER BY pe.criado_em DESC, pe.id DESC LIMIT 8")->fetchAll();
    $ult = array_map(function ($u) { $u['total'] = round((float)$u['total'], 2); return $u; }, $ult);

    json_out(['ok' => true, 'periodo' => $periodo, 'resumo' => $resumo, 'metodos' => $metodos, 'meses' => $meses, 'top' => $top, 'ultimos' => $ult]);
} catch (Throwable $e) {
    erro_banco($e);
}
