<?php
/* API do painel Administrador — só responde para usuários admin logados. */
require_once __DIR__ . '/../config.php';
sessao_iniciar();

if (!ADMIN_LIVRE) {
    try {
        if (!usuario_atual())  json_erro('Faça login para continuar.', 401);
        if (!eh_admin_banco()) json_erro('Acesso restrito a administradores.', 403);
    } catch (Throwable $e) { erro_banco($e); }
}

const RAIZ = __DIR__ . '/..';
const MAX_IMG = 3 * 1024 * 1024;

function preco_para_decimal(string $v): ?string {
    $v = trim(str_ireplace(['R$', ' '], '', $v));
    if ($v === '') return null;
    if (strpos($v, ',') !== false) $v = str_replace(',', '.', str_replace('.', '', $v));
    if (!preg_match('/^\d{1,7}(\.\d{1,2})?$/', $v)) return null;
    return number_format((float)$v, 2, '.', '');
}

function imagem_local_valida(string $p): bool {
    return (bool)preg_match('#^img/[A-Za-z0-9_\-./]+\.(png|jpe?g|webp)$#i', $p) && strpos($p, '..') === false;
}

function item_json(array $r): array {
    return [
        'id'           => (int)$r['id'],
        'codigo'       => $r['codigo'],
        'nome'         => $r['nome'],
        'informacao'   => $r['informacao'],
        'categoria'    => $r['categoria'],
        'categoria_id' => (int)$r['categoria_id'],
        'especie'      => $r['especie'],
        'preco'        => (float)$r['preco'],
        'estoque'      => (int)$r['estoque'],
        'peso'         => $r['peso'],
        'imagem'       => $r['imagem'],
        'status'       => $r['status'],
        'vendidos'     => (int)($r['vendidos'] ?? 0),
        'aguardando'   => (int)($r['aguardando'] ?? 0),
    ];
}

function apagar_upload_orfao(string $caminho): void {
    if (!preg_match('#^img/produtos/upload_[a-f0-9]{16}\.(png|jpg|webp)$#', $caminho)) return;
    $st = db()->prepare('SELECT COUNT(*) FROM produtos WHERE imagem = ?');
    $st->execute([$caminho]);
    if ((int)$st->fetchColumn() === 0 && is_file(RAIZ . '/' . $caminho)) @unlink(RAIZ . '/' . $caminho);
}

function salvar_upload(): ?string {
    if (empty($_FILES['imagem_arquivo']) || $_FILES['imagem_arquivo']['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES['imagem_arquivo'];
    if ($f['error'] !== UPLOAD_ERR_OK) json_erro('Não foi possível enviar a imagem.', 422);
    if ($f['size'] > MAX_IMG) json_erro('A imagem deve ter no máximo 3 MB.', 422);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $exts = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
    if (!isset($exts[$mime]) || @getimagesize($f['tmp_name']) === false) json_erro('Envie uma imagem PNG, JPG ou WEBP.', 422);
    $dir = RAIZ . '/img/produtos';
    if (!is_dir($dir) || !is_writable($dir)) json_erro('A pasta img/produtos não permite gravação.', 500);
    $nome = 'upload_' . bin2hex(random_bytes(8)) . '.' . $exts[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $nome)) json_erro('Não foi possível gravar a imagem.', 500);
    return 'img/produtos/' . $nome;
}

function proximo_codigo(string $prefixo): string {
    $st = db()->prepare('SELECT MAX(CAST(SUBSTRING(codigo, 3) AS UNSIGNED)) FROM produtos WHERE codigo LIKE ?');
    $st->execute([$prefixo . '%']);
    return $prefixo . str_pad((string)((int)$st->fetchColumn() + 1), 3, '0', STR_PAD_LEFT);
}

function slug_unico(string $base): string {
    $base = $base !== '' ? substr($base, 0, 170) : 'produto';
    $slug = $base; $n = 1;
    $st = db()->prepare('SELECT 1 FROM produtos WHERE slug = ?');
    while (true) {
        $st->execute([$slug]);
        if (!$st->fetchColumn()) return $slug;
        $slug = $base . '-' . (++$n);
    }
}

try {
    $metodo = $_SERVER['REQUEST_METHOD'];

    /* ---------------- LISTAR ---------------- */
    if ($metodo === 'GET') {
        $q         = trim((string)($_GET['q'] ?? ''));
        $categoria = (int)($_GET['categoria'] ?? 0);
        $status    = (string)($_GET['status'] ?? '');
        $ordem     = (string)($_GET['ordem'] ?? '');
        $porPagina = max(1, min(50, (int)($_GET['por_pagina'] ?? 7)));
        $pagina    = max(1, (int)($_GET['pagina'] ?? 1));

        $where = []; $args = [];
        if ($q !== '') {
            $like = '%' . addcslashes($q, '\\%_') . '%';
            $where[] = '(p.nome LIKE ? OR p.codigo LIKE ? OR c.nome LIKE ?)';
            array_push($args, $like, $like, $like);
        }
        if ($categoria > 0) { $where[] = 'p.categoria_id = ?'; $args[] = $categoria; }
        if (in_array($status, ['ativo', 'inativo'], true)) { $where[] = 'p.status = ?'; $args[] = $status; }
        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        /* "Mais vendidos" ordena por unidades vendidas (pagas + aguardando pagamento) */
        $sqlOrdem = $ordem === 'vendidos' ? 'vendidos + aguardando DESC, p.id ASC' : 'p.id ASC';

        $st = db()->prepare("SELECT COUNT(*) FROM produtos p JOIN categorias c ON c.id = p.categoria_id $sqlWhere");
        $st->execute($args);
        $total  = (int)$st->fetchColumn();
        $paginas = max(1, (int)ceil($total / $porPagina));
        $pagina = min($pagina, $paginas);
        $offset = ($pagina - 1) * $porPagina;

        $st = db()->prepare(
            "SELECT p.*, c.nome AS categoria,
                    COALESCE((SELECT SUM(i.quantidade) FROM itens_pedido i JOIN pedidos pe ON pe.id = i.pedido_id
                               WHERE i.produto_id = p.id AND pe.pagamento_status = 'pago'), 0) AS vendidos,
                    COALESCE((SELECT SUM(i.quantidade) FROM itens_pedido i JOIN pedidos pe ON pe.id = i.pedido_id
                               WHERE i.produto_id = p.id AND pe.pagamento_status = 'aguardando'), 0) AS aguardando
             FROM produtos p JOIN categorias c ON c.id = p.categoria_id
             $sqlWhere ORDER BY $sqlOrdem LIMIT $porPagina OFFSET $offset"
        );
        $st->execute($args);
        $itens = array_map('item_json', $st->fetchAll());

        $s = db()->query("SELECT COUNT(*) AS total, COALESCE(SUM(status='ativo'),0) AS ativos, COALESCE(SUM(status='inativo'),0) AS inativos FROM produtos")->fetch();
        $nCat = (int)db()->query('SELECT COUNT(*) FROM categorias')->fetchColumn();
        $v = db()->query("SELECT COALESCE(SUM(CASE WHEN pe.pagamento_status = 'pago' THEN i.quantidade END), 0) AS pagos,
                                  COALESCE(SUM(CASE WHEN pe.pagamento_status = 'aguardando' THEN i.quantidade END), 0) AS aguardando
                           FROM itens_pedido i JOIN pedidos pe ON pe.id = i.pedido_id")->fetch();
        $cats = db()->query('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();

        json_out([
            'ok' => true, 'itens' => $itens, 'total' => $total, 'pagina' => $pagina, 'paginas' => $paginas, 'por_pagina' => $porPagina,
            'stats' => ['total' => (int)$s['total'], 'ativos' => (int)$s['ativos'], 'inativos' => (int)$s['inativos'], 'categorias' => $nCat,
                       'vendidos' => (int)$v['pagos'], 'aguardando' => (int)$v['aguardando']],
            'categorias' => $cats,
        ]);
    }

    /* ---------------- ESCRITA ---------------- */
    exigir_metodo('POST');
    if (!mesma_origem() || !csrf_valido()) json_erro('Sessão expirada. Recarregue a página e tente de novo.', 403);
    $acao = (string)($_POST['acao'] ?? '');

    if ($acao === 'salvar') {
        $id     = (int)($_POST['id'] ?? 0);
        $nome   = trim(preg_replace('/\s+/', ' ', (string)($_POST['nome'] ?? '')));
        $info   = trim((string)($_POST['informacao'] ?? ''));
        $catId  = (int)($_POST['categoria_id'] ?? 0);
        $preco  = preco_para_decimal((string)($_POST['preco'] ?? ''));
        $estRaw = trim((string)($_POST['estoque'] ?? ''));
        $status = (string)($_POST['status'] ?? 'ativo');
        $especie = (string)($_POST['especie'] ?? 'ambos');
        $peso   = trim((string)($_POST['peso'] ?? ''));
        $codigo = strtoupper(trim((string)($_POST['codigo'] ?? '')));
        $imgAtual = trim((string)($_POST['imagem_atual'] ?? ''));

        if (mb_strlen($nome) < 2 || mb_strlen($nome) > 150) json_erro('Informe o nome do produto (até 150 caracteres).', 422);
        if (mb_strlen($info) > 190)                          json_erro('A descrição curta pode ter até 190 caracteres.', 422);
        if ($preco === null || (float)$preco <= 0)           json_erro('Informe um preço válido, por exemplo 24,90.', 422);
        if (!ctype_digit($estRaw) || (int)$estRaw > 1000000) json_erro('Informe o estoque com um número inteiro (0 ou mais).', 422);
        if (!in_array($status, ['ativo', 'inativo'], true))  json_erro('Status inválido.', 422);
        if (!in_array($especie, ['cao', 'gato', 'ambos'], true)) json_erro('Espécie inválida.', 422);
        if (mb_strlen($peso) > 30)                           json_erro('O peso/volume pode ter até 30 caracteres.', 422);
        if ($codigo !== '' && !preg_match('/^[A-Z0-9-]{3,20}$/', $codigo)) json_erro('O código deve ter de 3 a 20 letras, números ou hífens.', 422);

        $st = db()->prepare('SELECT id, nome, prefixo FROM categorias WHERE id = ?');
        $st->execute([$catId]);
        $cat = $st->fetch();
        if (!$cat) json_erro('Escolha uma categoria.', 422);

        $novaImg = salvar_upload();
        $imagem = $novaImg ?? ($imgAtual !== '' && imagem_local_valida($imgAtual) ? $imgAtual : '');
        if ($imagem === '' ) json_erro('Envie uma imagem do produto.', 422);

        try {
            if ($id > 0) {
                $st = db()->prepare('SELECT imagem FROM produtos WHERE id = ?');
                $st->execute([$id]);
                $antiga = $st->fetchColumn();
                if ($antiga === false) json_erro('Produto não encontrado.', 404);
                if ($codigo === '') {
                    $st = db()->prepare('SELECT codigo FROM produtos WHERE id = ?'); $st->execute([$id]); $codigo = $st->fetchColumn();
                }
                $st = db()->prepare(
                    'UPDATE produtos SET codigo=?, nome=?, informacao=?, categoria_id=?, especie=?, preco=?, estoque=?, imagem=?, peso=?, status=? WHERE id=?'
                );
                $st->execute([$codigo, $nome, $info, $catId, $especie, $preco, (int)$estRaw, $imagem, $peso, $status, $id]);
                if ($antiga !== $imagem) apagar_upload_orfao((string)$antiga);
            } else {
                if ($codigo === '') $codigo = proximo_codigo($cat['prefixo']);
                $slug = slug_unico(slugify($nome . ' ' . $info));
                $st = db()->prepare(
                    'INSERT INTO produtos (codigo, slug, nome, informacao, categoria_id, especie, preco, estoque, imagem, peso, status) VALUES (?,?,?,?,?,?,?,?,?,?,?)'
                );
                $st->execute([$codigo, $slug, $nome, $info, $catId, $especie, $preco, (int)$estRaw, $imagem, $peso, $status]);
                $id = (int)db()->lastInsertId();
            }
        } catch (PDOException $e) {
            if ($novaImg) apagar_upload_orfao($novaImg);
            if ($e->getCode() === '23000') json_erro('Já existe um produto com esse código.', 409);
            throw $e;
        }
        json_out(['ok' => true, 'id' => $id, 'mensagem' => 'Produto salvo.']);
    }

    if ($acao === 'excluir' || $acao === 'massa') {
        if ($acao === 'excluir') { $ids = [(int)($_POST['id'] ?? 0)]; $op = 'excluir'; }
        else {
            $ids = array_values(array_unique(array_filter(array_map('intval', (array)($_POST['ids'] ?? [])))));
            $op  = (string)($_POST['operacao'] ?? '');
        }
        $ids = array_values(array_filter($ids, fn($i) => $i > 0));
        if (!$ids || count($ids) > 200) json_erro('Selecione pelo menos um produto.', 422);
        if (!in_array($op, ['ativar', 'inativar', 'excluir'], true)) json_erro('Operação inválida.', 422);

        $marcas = implode(',', array_fill(0, count($ids), '?'));
        if ($op === 'excluir') {
            $st = db()->prepare("SELECT imagem FROM produtos WHERE id IN ($marcas)");
            $st->execute($ids);
            $imgs = $st->fetchAll(PDO::FETCH_COLUMN);
            $st = db()->prepare("DELETE FROM produtos WHERE id IN ($marcas)");
            $st->execute($ids);
            foreach ($imgs as $im) apagar_upload_orfao((string)$im);
        } else {
            $st = db()->prepare("UPDATE produtos SET status = ? WHERE id IN ($marcas)");
            $st->execute(array_merge([$op === 'ativar' ? 'ativo' : 'inativo'], $ids));
        }
        json_out(['ok' => true, 'afetados' => $st->rowCount()]);
    }

    json_erro('Ação desconhecida.', 400);
} catch (Throwable $e) {
    erro_banco($e);
}
