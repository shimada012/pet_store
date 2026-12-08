<?php
/* Redefinição de senha.
   acao = "solicitar": recebe o e-mail e envia um link (vale 1 hora, uso único).
   acao = "confirmar": recebe o token do link e a nova senha. */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../resend.php';
sessao_iniciar();
exigir_metodo('POST');
if (!mesma_origem() || !csrf_valido()) json_erro('Sessão expirada. Recarregue a página e tente de novo.', 403);

$in   = json_entrada();
$acao = (string)($in['acao'] ?? '');

try {
    /* ---------------- 1) Pedir o link ---------------- */
    if ($acao === 'solicitar') {
        $email = mb_strtolower(trim((string)($in['email'] ?? '')));
        if (!email_valido($email)) json_erro('Digite um e-mail válido.', 422);

        /* Resposta idêntica exista a conta ou não, para ninguém descobrir quem tem cadastro. */
        $resposta = ['ok' => true, 'mensagem' => 'Se esse e-mail estiver cadastrado, enviamos um link para redefinir a senha. Confira também a caixa de spam.'];

        $st = db()->prepare('SELECT id, nome FROM usuarios WHERE email = ? AND ativo = 1');
        $st->execute([$email]);
        $u = $st->fetch();
        if (!$u) json_out($resposta);

        /* No máximo 1 link a cada 2 minutos por conta */
        $st = db()->prepare('SELECT COUNT(*) FROM redefinicao_senha WHERE usuario_id = ? AND criado_em > DATE_SUB(NOW(), INTERVAL 2 MINUTE)');
        $st->execute([$u['id']]);
        if ((int)$st->fetchColumn() > 0) json_out($resposta);

        $token = bin2hex(random_bytes(32));
        db()->prepare('INSERT INTO redefinicao_senha (usuario_id, token_hash, expira_em) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))')
            ->execute([$u['id'], hash('sha256', $token)]);

        $link = rtrim(SITE_URL, '/') . '/nova-senha.php?token=' . $token;
        $enviado = enviar_link_redefinicao($email, $u['nome'], $link);


        if (!$enviado && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
            error_log('[PetStore redefinir] E-mail não enviado. Link de teste: ' . $link);
        }
        json_out($resposta);
    }

    /* ---------------- 2) Gravar a nova senha ---------------- */
    if ($acao === 'confirmar') {
        $token = (string)($in['token'] ?? '');
        $senha = (string)($in['senha'] ?? '');
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) json_erro('Link inválido ou expirado. Peça um novo.', 400);
        if (strlen($senha) < 6)                      json_erro('A senha deve ter pelo menos 6 caracteres.', 422);
        if (strlen($senha) > 72)                     json_erro('A senha pode ter no máximo 72 caracteres.', 422);

        $pdo = db();
        $pdo->beginTransaction();
        $st = $pdo->prepare('SELECT id, usuario_id FROM redefinicao_senha WHERE token_hash = ? AND usado_em IS NULL AND expira_em > NOW() FOR UPDATE');
        $st->execute([hash('sha256', $token)]);
        $r = $st->fetch();
        if (!$r) { $pdo->rollBack(); json_erro('Link inválido ou expirado. Peça um novo.', 400); }

        $pdo->prepare('UPDATE usuarios SET senha_hash = ?, tentativas_login = 0, bloqueado_ate = NULL WHERE id = ?')
            ->execute([password_hash($senha, PASSWORD_DEFAULT), $r['usuario_id']]);
        /* Gasta este link e qualquer outro ainda aberto desta conta */
        $pdo->prepare('UPDATE redefinicao_senha SET usado_em = NOW() WHERE usuario_id = ? AND usado_em IS NULL')->execute([$r['usuario_id']]);
        $pdo->commit();

        json_out(['ok' => true, 'redirect' => 'login.php']);
    }

    json_erro('Ação desconhecida.', 400);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    erro_banco($e);
}
