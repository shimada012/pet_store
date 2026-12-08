<?php

require_once __DIR__ . '/config.php';

$h = fn($t) => htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8');
$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$erro = ''; $ok = false; $jaInstalado = false;

function dividir_sql(string $sql): array {
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    return array_values(array_filter(array_map('trim', preg_split('/;\s*\n/', $sql . "\n"))));
}

function conectar_sem_banco(): PDO {
    return new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
}

if ($local) {
    try {
        $pdo = conectar_sem_banco();
        $existe = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'")->fetchColumn();
        if ($existe) {
            $pdo->exec('USE `' . DB_NAME . '`');
            try { $jaInstalado = (int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE tipo = 'admin'")->fetchColumn() > 0; }
            catch (Throwable $e) { $jaInstalado = false; }
        }
    } catch (Throwable $e) {
        $erro = 'Não consegui conectar ao MySQL. Ligue o MySQL no painel do XAMPP e confira usuário/senha em config.php.';
    }

    if (!$erro && !$jaInstalado && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $nome  = trim((string)($_POST['nome'] ?? ''));
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $senha = (string)($_POST['senha'] ?? '');
        if (mb_strlen($nome) < 2)        $erro = 'Informe o nome do administrador.';
        elseif (!email_valido($email))   $erro = 'Digite um e-mail válido.';
        elseif (strlen($senha) < 8)      $erro = 'Use uma senha com pelo menos 8 caracteres.';
        elseif (strlen($senha) > 72)     $erro = 'A senha pode ter no máximo 72 caracteres.';
        else {
            try {
                foreach (['schema.sql', 'seed_produtos.sql'] as $arq) {
                    foreach (dividir_sql(file_get_contents(__DIR__ . '/database/' . $arq)) as $cmd) $pdo->exec($cmd);
                }
                $st = $pdo->prepare(
                    "INSERT INTO usuarios (nome, email, senha_hash, tipo) VALUES (?, ?, ?, 'admin')
                     ON DUPLICATE KEY UPDATE nome = VALUES(nome), senha_hash = VALUES(senha_hash), tipo = 'admin', ativo = 1"
                );
                $st->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
                $ok = true;
            } catch (Throwable $e) {
                error_log('[PetStore instalar] ' . $e->getMessage());
                $erro = 'Falha ao criar o banco: ' . $e->getMessage();
            }
        }
    }
}
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PetStore — Instalação</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;min-height:100vh;display:grid;place-items:center;background:#fffaf5;font:16px/1.5 'Montserrat',Arial,sans-serif;color:#222}
  .box{width:min(440px,92vw);background:#fff;border-radius:18px;padding:32px;box-shadow:0 8px 30px rgba(0,0,0,.12);border-top:5px solid #ff6a00}
  h1{margin:0 0 6px;font-size:26px} p{margin:0 0 16px;color:#555}
  label{display:block;font-weight:600;margin:14px 0 4px;font-size:14px}
  input{width:100%;height:44px;padding:0 12px;border:1px solid #d9d9d9;border-radius:10px;font:inherit}
  input:focus{outline:2px solid rgba(255,106,0,.35);border-color:#ff6a00}
  button,.btn{display:block;width:100%;margin-top:22px;height:46px;border:0;border-radius:10px;background:#ff6a00;color:#fff;font-weight:600;font-size:16px;font-family:inherit;text-align:center;line-height:46px;text-decoration:none;cursor:pointer}
  .err{background:#fdecea;color:#b3261e;border-radius:10px;padding:10px 12px;margin:0 0 12px;font-size:14px}
  .okbox{background:#e8f7ee;color:#1b6b3a;border-radius:10px;padding:10px 12px;margin:0 0 12px;font-size:14px}
</style>
</head>
<body>
<div class="box">
  <h1>Instalação do PetStore</h1>
<?php if (!$local): ?>
  <div class="err">Por segurança, o instalador só abre no próprio computador (localhost).</div>
<?php elseif ($ok): ?>
  <div class="okbox">Tudo pronto! Banco criado, produtos importados e administrador cadastrado.</div>
  <p>Agora entre com o e-mail e a senha que você acabou de definir e abra <strong>Painel</strong> na barra de navegação (esse atalho só aparece para administradores). Depois você já pode apagar o arquivo <code>instalar.php</code>.</p>
  <a class="btn" href="login.php?next=admin.php">Entrar como administrador</a>
<?php elseif ($jaInstalado): ?>
  <p>O banco já está instalado e tem um administrador. Por segurança este instalador não faz mais nada — pode apagar o <code>instalar.php</code>.</p>
  <a class="btn" href="inicio.php">Ir para a loja</a>
<?php else: ?>
  <p>Cria o banco de dados, as tabelas e importa os produtos da loja. Defina abaixo o administrador do site.</p>
<?php if ($erro): ?><div class="err"><?= $h($erro) ?></div><?php endif; ?>
<?php if (!$erro || $_SERVER['REQUEST_METHOD'] === 'POST'): ?>
  <form method="post" autocomplete="off">
    <label for="nome">Nome</label>
    <input id="nome" name="nome" maxlength="100" required value="<?= $h($_POST['nome'] ?? '') ?>">
    <label for="email">E-mail do administrador</label>
    <input id="email" name="email" type="email" maxlength="150" required value="<?= $h($_POST['email'] ?? '') ?>">
    <label for="senha">Senha (mínimo 8 caracteres)</label>
    <input id="senha" name="senha" type="password" minlength="8" maxlength="72" required autocomplete="new-password">
    <button type="submit">Instalar</button>
  </form>
<?php endif; ?>
<?php endif; ?>
</div>
</body>
</html>
