<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../resend.php';
sessao_iniciar();
exigir_metodo('POST');
if (!mesma_origem() || !csrf_valido()) json_erro('Sessão expirada. Recarregue a página e tente de novo.', 403);

$in    = json_entrada();
$nome  = trim(preg_replace('/\s+/', ' ', (string)($in['nome'] ?? '')));
$email = mb_strtolower(trim((string)($in['email'] ?? '')));
$senha = (string)($in['senha'] ?? '');

if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) json_erro('Informe seu nome.', 422);
if (!email_valido($email))                          json_erro('Digite um e-mail válido.', 422);
if (strlen($senha) < 6)                             json_erro('Use pelo menos 6 caracteres.', 422);
if (strlen($senha) > 72)                            json_erro('A senha pode ter no máximo 72 caracteres.', 422);
if (empty($in['termos']))                           json_erro('Aceite os termos para continuar.', 422);

try {
    $st = db()->prepare("INSERT INTO usuarios (nome, email, senha_hash, tipo) VALUES (?, ?, ?, 'cliente')");
    $st->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
    $id = (int)db()->lastInsertId();
    logar_usuario(['id' => $id, 'nome' => $nome, 'email' => $email, 'tipo' => 'cliente']);
    avisar_novo_cadastro($nome, $email); // avisa o dono da loja por e-mail (Resend); se falhar, o cadastro segue normal
    json_out(['ok' => true, 'redirect' => 'inicio.php'], 201);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') json_erro('Este e-mail já está cadastrado.', 409);
    erro_banco($e);
} catch (Throwable $e) {
    erro_banco($e);
}
