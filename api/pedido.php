<?php
/* Guarda no banco o pedido finalizado no checkout (compra como visitante ou logado). */
require_once __DIR__ . '/../config.php';
sessao_iniciar();
exigir_metodo('POST');
if (!mesma_origem()) json_erro('Origem não permitida.', 403);

$in = json_entrada();
$c  = is_array($in['cliente'] ?? null)  ? $in['cliente']  : [];
$e  = is_array($in['endereco'] ?? null) ? $in['endereco'] : [];
$p  = is_array($in['pagamento'] ?? null) ? $in['pagamento'] : [];
$itens = is_array($in['itens'] ?? null) ? $in['itens'] : [];

$numero = (string)($in['numero'] ?? '');
if (!preg_match('/^PS\d{8}$/', $numero)) json_erro('Número de pedido inválido.', 422);
$nome  = mb_substr(trim((string)($c['nome'] ?? '')), 0, 120);
$email = mb_strtolower(trim((string)($c['email'] ?? '')));
if ($nome === '' || !email_valido($email)) json_erro('Dados do cliente inválidos.', 422);
if (!$itens || count($itens) > 100)        json_erro('Pedido sem itens.', 422);

$metodo = (string)($p['metodo'] ?? '');
if (!in_array($metodo, ['pix', 'credito', 'boleto'], true)) json_erro('Forma de pagamento inválida.', 422);
$statusPg = ($p['status'] ?? '') === 'aguardando' ? 'aguardando' : 'pago';
$s = fn($v, $n) => mb_substr(trim((string)$v), 0, $n);

try {
    $pdo = db();
    $pdo->beginTransaction();

    $existe = $pdo->prepare('SELECT 1 FROM pedidos WHERE numero = ?');
    $existe->execute([$numero]);
    if ($existe->fetchColumn()) { $pdo->rollBack(); json_out(['ok' => true, 'duplicado' => true]); }

    $busca = $pdo->prepare('SELECT id, preco FROM produtos WHERE slug = ?');
    $linhas = []; $subtotal = 0.0;
    foreach ($itens as $i) {
        if (!is_array($i)) continue;
        $qtd = (int)($i['qtd'] ?? 0);
        if ($qtd < 1 || $qtd > 99) continue;
        $preco = round((float)($i['preco'] ?? 0), 2);
        $prodId = null;
        $busca->execute([(string)($i['id'] ?? '')]);
        if ($r = $busca->fetch()) { $prodId = (int)$r['id']; $preco = (float)$r['preco']; } // preço oficial do catálogo
        if ($preco <= 0) continue;
        $linhas[] = [$prodId, $s($i['nome'] ?? '', 150), $s($i['peso'] ?? '', 30), $preco, $qtd];
        $subtotal += $preco * $qtd;
    }
    if (!$linhas) { $pdo->rollBack(); json_erro('Pedido sem itens válidos.', 422); }

    $frete = 0.0;
    $total = round($subtotal + $frete, 2);
    // Cartão parcelado com juros: o total pago pelo cliente pode ser maior que o subtotal
    $totalCliente = round((float)($in['total'] ?? 0), 2);
    if ($metodo === 'credito' && $totalCliente > $total && $totalCliente < $total * 2) $total = $totalCliente;

    $u = usuario_atual();
    $st = $pdo->prepare(
        'INSERT INTO pedidos (numero, usuario_id, cliente_nome, cliente_email, cliente_cpf, cliente_tel,
            end_cep, end_rua, end_numero, end_complemento, end_bairro, end_cidade, end_uf,
            pagamento_metodo, pagamento_status, cartao_bandeira, cartao_final, parcelas, subtotal, frete, total)
         VALUES (?,?,?,?,?,?, ?,?,?,?,?,?,?, ?,?,?,?,?,?,?,?)'
    );
    $final = preg_replace('/\D/', '', (string)($p['final'] ?? ''));
    $st->execute([
        $numero, $u ? $u['id'] : null, $nome, $email, $s($c['cpf'] ?? '', 14), $s($c['tel'] ?? '', 20),
        $s($e['cep'] ?? '', 9), $s($e['rua'] ?? '', 150), $s($e['numero'] ?? '', 20), $s($e['comp'] ?? '', 80),
        $s($e['bairro'] ?? '', 80), $s($e['cidade'] ?? '', 80), strtoupper($s($e['uf'] ?? '', 2)),
        $metodo, $statusPg,
        $metodo === 'credito' ? $s($p['bandeira'] ?? '', 20) : null,
        $metodo === 'credito' && strlen($final) === 4 ? $final : null,
        max(1, min(24, (int)($p['parcelas'] ?? 1))), round($subtotal, 2), $frete, $total,
    ]);
    $pedidoId = (int)$pdo->lastInsertId();

    $ins = $pdo->prepare('INSERT INTO itens_pedido (pedido_id, produto_id, nome, peso, preco, quantidade) VALUES (?,?,?,?,?,?)');
    $baixa = $pdo->prepare('UPDATE produtos SET estoque = GREATEST(CAST(estoque AS SIGNED) - ?, 0) WHERE id = ?');
    foreach ($linhas as [$prodId, $n, $peso, $preco, $qtd]) {
        $ins->execute([$pedidoId, $prodId, $n, $peso, $preco, $qtd]);
        if ($prodId) $baixa->execute([$qtd, $prodId]);
    }
    $pdo->commit();
    json_out(['ok' => true, 'pedido' => $numero], 201);
} catch (Throwable $ex) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    erro_banco($ex);
}
