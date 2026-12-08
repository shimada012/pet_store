<?php
require_once __DIR__ . '/../config.php';
sessao_iniciar();
exigir_metodo('POST');
if (!mesma_origem() || !csrf_valido()) json_erro('Sessão expirada. Recarregue a página e tente de novo.', 403);

$in    = json_entrada();
$email = mb_strtolower(trim((string)($in['email'] ?? '')));
$senha = (string)($in['senha'] ?? '');

if (!email_valido($email))      json_erro('Digite um e-mail válido.', 422);
if (strlen($senha) < 6)         json_erro('A senha deve ter pelo menos 6 caracteres.', 422);
if (strlen($senha) > 200)       json_erro('E-mail ou senha incorretos.', 401);

try {
    $st = db()->prepare(
        'SELECT id, nome, email, senha_hash, tipo, ativo, tentativas_login,
                (bloqueado_ate IS NOT NULL AND bloqueado_ate > NOW()) AS bloqueado
           FROM usuarios WHERE email = ?'
    );
    $st->execute([$email]);
    $u = $st->fetch();

    if ($u && (int)$u['bloqueado'] === 1) {
        json_erro('Muitas tentativas incorretas. Tente novamente em alguns minutos.', 429);
    }

    // password_verify também roda para e-mail inexistente (tempo de resposta parecido)
    $hash = $u['senha_hash'] ?? '$2y$10$usesomesillystringforsaltuA1b2C3d4E5f6G7h8I9j0K1l2M3n4O';
    $ok = password_verify($senha, $hash);

    if (!$u || !$ok || (int)$u['ativo'] !== 1) {
        if ($u) {
            $n = (int)$u['tentativas_login'] + 1;
            if ($n >= 5) {
                db()->prepare('UPDATE usuarios SET tentativas_login = 0, bloqueado_ate = DATE_ADD(NOW(), INTERVAL 10 MINUTE) WHERE id = ?')->execute([$u['id']]);
            } else {
                db()->prepare('UPDATE usuarios SET tentativas_login = ? WHERE id = ?')->execute([$n, $u['id']]);
            }
        }
        json_erro('E-mail ou senha incorretos.', 401);
    }

    db()->prepare('UPDATE usuarios SET tentativas_login = 0, bloqueado_ate = NULL, ultimo_login = NOW() WHERE id = ?')->execute([$u['id']]);
    if (password_needs_rehash($u['senha_hash'], PASSWORD_DEFAULT)) {
        db()->prepare('UPDATE usuarios SET senha_hash = ? WHERE id = ?')->execute([password_hash($senha, PASSWORD_DEFAULT), $u['id']]);
    }
    logar_usuario($u);
    json_out(['ok' => true, 'redirect' => destino_seguro($in['next'] ?? null)]);
} catch (Throwable $e) {
    erro_banco($e);
}
