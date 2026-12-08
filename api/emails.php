<?php
/* Painel Administrador — lista de e-mails cadastrados (somente leitura).
   lista=clube  → inscritos no Clube PetStore (tabela clube_emails)
   lista=contas → contas criadas no site (tabela usuarios)
   formato=json (padrão) | csv (planilha para baixar) | emails (todos os e-mails, para copiar) */
require_once __DIR__ . '/../config.php';
sessao_iniciar();

if (!ADMIN_LIVRE) {
    try {
        if (!usuario_atual())  json_erro('Faça login para continuar.', 401);
        if (!eh_admin_banco()) json_erro('Acesso restrito a administradores.', 403);
    } catch (Throwable $e) { erro_banco($e); }
}
exigir_metodo('GET');

/* Evita que uma célula do CSV seja lida como fórmula pelo Excel (=, +, -, @) */
function csv_celula(string $v): string {
    if ($v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) $v = "'" . $v;
    return '"' . str_replace('"', '""', $v) . '"';
}

try {
    $lista   = (string)($_GET['lista'] ?? 'clube');
    $formato = (string)($_GET['formato'] ?? 'json');
    $q       = trim((string)($_GET['q'] ?? ''));
    if (!in_array($lista, ['clube', 'contas'], true)) json_erro('Lista inválida.', 400);

    $args = [];
    if ($lista === 'clube') {
        $de = 'clube_emails'; $cols = 'id, email, criado_em'; $busca = 'email LIKE ?'; $ordem = 'criado_em DESC, id DESC';
    } else {
        $de = 'usuarios'; $cols = 'id, nome, email, telefone, tipo, ativo, criado_em'; $busca = '(email LIKE ? OR nome LIKE ?)'; $ordem = 'criado_em DESC, id DESC';
    }
    $where = '';
    if ($q !== '') {
        $like = '%' . addcslashes($q, '\\%_') . '%';
        $where = "WHERE $busca";
        $args = $lista === 'clube' ? [$like] : [$like, $like];
    }

    /* ---- Todos os e-mails de uma vez (botão "Copiar e-mails") ---- */
    if ($formato === 'emails') {
        $st = db()->prepare("SELECT email FROM $de $where ORDER BY $ordem LIMIT 20000");
        $st->execute($args);
        json_out(['ok' => true, 'emails' => $st->fetchAll(PDO::FETCH_COLUMN)]);
    }

    /* ---- Planilha CSV (abre direto no Excel) ---- */
    if ($formato === 'csv') {
        $st = db()->prepare("SELECT $cols FROM $de $where ORDER BY $ordem LIMIT 20000");
        $st->execute($args);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="petstore-' . ($lista === 'clube' ? 'clube' : 'contas') . '-' . date('Y-m-d') . '.csv"');
        header('Cache-Control: no-store');
        echo "\xEF\xBB\xBF"; // BOM: o Excel entende os acentos
        if ($lista === 'clube') {
            echo "E-mail;Inscrito em\r\n";
            foreach ($st as $r) echo csv_celula($r['email']) . ';' . csv_celula($r['criado_em']) . "\r\n";
        } else {
            echo "Nome;E-mail;Telefone;Tipo;Cadastro\r\n";
            foreach ($st as $r) {
                echo csv_celula($r['nome']) . ';' . csv_celula($r['email']) . ';' . csv_celula((string)($r['telefone'] ?? '')) . ';'
                   . csv_celula($r['tipo'] === 'admin' ? 'Administrador' : 'Cliente') . ';' . csv_celula($r['criado_em']) . "\r\n";
            }
        }
        exit;
    }

    /* ---- Lista paginada ---- */
    $porPagina = max(1, min(50, (int)($_GET['por_pagina'] ?? 10)));
    $pagina    = max(1, (int)($_GET['pagina'] ?? 1));

    $st = db()->prepare("SELECT COUNT(*) FROM $de $where");
    $st->execute($args);
    $total   = (int)$st->fetchColumn();
    $paginas = max(1, (int)ceil($total / $porPagina));
    $pagina  = min($pagina, $paginas);
    $offset  = ($pagina - 1) * $porPagina;

    $st = db()->prepare("SELECT $cols FROM $de $where ORDER BY $ordem LIMIT $porPagina OFFSET $offset");
    $st->execute($args);
    $itens = array_map(function (array $r): array {
        $r['id'] = (int)$r['id'];
        if (isset($r['ativo'])) $r['ativo'] = (int)$r['ativo'] === 1;
        return $r;
    }, $st->fetchAll());

    $totais = [
        'clube'  => (int)db()->query('SELECT COUNT(*) FROM clube_emails')->fetchColumn(),
        'contas' => (int)db()->query('SELECT COUNT(*) FROM usuarios')->fetchColumn(),
    ];

    json_out(['ok' => true, 'lista' => $lista, 'itens' => $itens, 'total' => $total, 'pagina' => $pagina, 'paginas' => $paginas,
              'por_pagina' => $porPagina, 'totais' => $totais]);
} catch (Throwable $e) {
    erro_banco($e);
}
