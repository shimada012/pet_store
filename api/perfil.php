<?php
/* Meu perfil: atualiza dados pessoais, foto, e-mail e senha da conta logada. */
require_once __DIR__ . '/../config.php';
sessao_iniciar();
exigir_metodo('POST');
$sessao = usuario_atual();
if (!$sessao) json_erro('Faça login para continuar.', 401);
if (!mesma_origem() || !csrf_valido()) json_erro('Sessão expirada. Recarregue a página e tente de novo.', 403);

const MAX_FOTO = 4 * 1024 * 1024;
const RAIZ_PERFIL = __DIR__ . '/..';

function foto_do_sistema(?string $p): bool {
    return (bool)$p && (bool)preg_match('#^img/perfis/perfil_\d+_[a-f0-9]{16}\.(jpg|png|webp)$#', $p);
}

/* Valida e grava a foto enviada. Com GD, recorta no centro em 400x400 e regrava como JPG
   (isso também descarta qualquer dado escondido no arquivo). */
function salvar_foto(int $uid): ?string {
    if (empty($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES['foto'];
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) json_erro('A foto deve ter no máximo 4 MB.', 422);
    if ($f['error'] !== UPLOAD_ERR_OK) json_erro('Não foi possível enviar a foto.', 422);
    if ($f['size'] > MAX_FOTO) json_erro('A foto deve ter no máximo 4 MB.', 422);

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $info = @getimagesize($f['tmp_name']);
    $exts = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
    if (!isset($exts[$mime]) || $info === false) json_erro('Envie uma imagem PNG, JPG ou WEBP.', 422);
    if ($info[0] > 6000 || $info[1] > 6000) json_erro('A imagem é grande demais (máximo 6000 x 6000 px).', 422);

    $dir = RAIZ_PERFIL . '/img/perfis';
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) json_erro('Não foi possível criar a pasta img/perfis.', 500);
    if (!is_writable($dir)) json_erro('A pasta img/perfis não permite gravação.', 500);
    $base = 'perfil_' . $uid . '_' . bin2hex(random_bytes(8));

    $criar = ['image/png' => 'imagecreatefrompng', 'image/jpeg' => 'imagecreatefromjpeg', 'image/webp' => 'imagecreatefromwebp'][$mime];
    if (extension_loaded('gd') && function_exists($criar)) {
        $src = @$criar($f['tmp_name']);
        if ($src) {
            $w = imagesx($src); $h = imagesy($src); $lado = min($w, $h);
            $dst = imagecreatetruecolor(400, 400);
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
            imagecopyresampled($dst, $src, 0, 0, intdiv($w - $lado, 2), intdiv($h - $lado, 2), 400, 400, $lado, $lado);
            $ok = imagejpeg($dst, "$dir/$base.jpg", 86);
            imagedestroy($src); imagedestroy($dst);
            if ($ok) return "img/perfis/$base.jpg";
        }
    }
    /* Sem GD: grava o arquivo já validado como está */
    $nome = $base . '.' . $exts[$mime];
    if (!move_uploaded_file($f['tmp_name'], "$dir/$nome")) json_erro('Não foi possível gravar a foto.', 500);
    return "img/perfis/$nome";
}

function apagar_foto(?string $p): void {
    if (foto_do_sistema($p) && is_file(RAIZ_PERFIL . '/' . $p)) @unlink(RAIZ_PERFIL . '/' . $p);
}

function usuario_json(array $r): array {
    return [
        'nome' => $r['nome'], 'email' => $r['email'], 'telefone' => $r['telefone'] ?? '',
        'foto' => $r['foto'] ?? '', 'pet_nome' => $r['pet_nome'] ?? '', 'pet_especie' => $r['pet_especie'] ?? '',
    ];
}

$acao = (string)($_POST['acao'] ?? '');

try {
    $st = db()->prepare('SELECT * FROM usuarios WHERE id = ? AND ativo = 1');
    $st->execute([$sessao['id']]);
    $u = $st->fetch();
    if (!$u) json_erro('Conta não encontrada.', 404);
    if (!array_key_exists('foto', $u)) json_erro('O banco ainda não foi atualizado. Execute database/atualizacao_v17.sql no phpMyAdmin.', 500);

    /* ---------------- Dados pessoais + foto ---------------- */
    if ($acao === 'dados') {
        $nome = trim(preg_replace('/\s+/', ' ', (string)($_POST['nome'] ?? '')));
        $tel  = preg_replace('/\D+/', '', (string)($_POST['telefone'] ?? ''));
        $pet  = trim(preg_replace('/\s+/', ' ', (string)($_POST['pet_nome'] ?? '')));
        $esp  = (string)($_POST['pet_especie'] ?? '');

        if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) json_erro('Informe seu nome (de 2 a 100 caracteres).', 422);
        if ($tel !== '' && !preg_match('/^\d{10,11}$/', $tel)) json_erro('Telefone inválido. Use DDD + número, ex.: (12) 99260-5658.', 422);
        if (mb_strlen($pet) > 60) json_erro('O nome do pet pode ter até 60 caracteres.', 422);
        if (!in_array($esp, ['', 'cao', 'gato', 'outro'], true)) json_erro('Espécie inválida.', 422);

        $foto = $u['foto'];
        $nova = salvar_foto((int)$u['id']);
        if ($nova !== null) $foto = $nova;
        elseif (!empty($_POST['remover_foto'])) $foto = null;

        db()->prepare('UPDATE usuarios SET nome = ?, telefone = ?, foto = ?, pet_nome = ?, pet_especie = ? WHERE id = ?')
            ->execute([$nome, $tel !== '' ? $tel : null, $foto, $pet !== '' ? $pet : null, $esp !== '' ? $esp : null, $u['id']]);
        if ($foto !== $u['foto']) apagar_foto($u['foto']);

        $_SESSION['usuario']['nome'] = $nome;
        $_SESSION['usuario']['foto'] = (string)$foto;
        json_out(['ok' => true, 'mensagem' => 'Perfil atualizado!', 'usuario' => usuario_json(array_merge($u, [
            'nome' => $nome, 'telefone' => $tel, 'foto' => $foto, 'pet_nome' => $pet, 'pet_especie' => $esp,
        ]))]);
    }

    /* ---------------- E-mail e senha ---------------- */
    if ($acao === 'credenciais') {
        $atual = (string)($_POST['senha_atual'] ?? '');
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $nova  = (string)($_POST['nova_senha'] ?? '');

        if ($atual === '' || !password_verify($atual, $u['senha_hash'])) json_erro('A senha atual está incorreta.', 403);
        $mudaEmail = $email !== '' && $email !== $u['email'];
        $mudaSenha = $nova !== '';
        if (!$mudaEmail && !$mudaSenha) json_erro('Informe um novo e-mail ou uma nova senha.', 422);
        if ($mudaEmail && !email_valido($email)) json_erro('Digite um e-mail válido.', 422);
        if ($mudaSenha && strlen($nova) < 6)  json_erro('A nova senha deve ter pelo menos 6 caracteres.', 422);
        if ($mudaSenha && strlen($nova) > 72) json_erro('A nova senha pode ter no máximo 72 caracteres.', 422);

        try {
            if ($mudaEmail) db()->prepare('UPDATE usuarios SET email = ? WHERE id = ?')->execute([$email, $u['id']]);
            if ($mudaSenha) db()->prepare('UPDATE usuarios SET senha_hash = ? WHERE id = ?')->execute([password_hash($nova, PASSWORD_DEFAULT), $u['id']]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') json_erro('Este e-mail já está em uso por outra conta.', 409);
            throw $e;
        }
        if ($mudaEmail) $_SESSION['usuario']['email'] = $email;
        if ($mudaSenha) session_regenerate_id(true);
        json_out(['ok' => true, 'email' => $mudaEmail ? $email : $u['email'],
                  'mensagem' => $mudaSenha && $mudaEmail ? 'E-mail e senha atualizados!' : ($mudaSenha ? 'Senha atualizada!' : 'E-mail atualizado!')]);
    }

    json_erro('Ação desconhecida.', 400);
} catch (Throwable $e) {
    erro_banco($e);
}
