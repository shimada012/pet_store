<?php
/* Formulário da página Contato: grava a mensagem no banco e avisa o dono da loja por e-mail. */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../resend.php';
sessao_iniciar();
exigir_metodo('POST');
if (!mesma_origem() || !csrf_valido()) json_erro('Sessão expirada. Recarregue a página e tente de novo.', 403);

$in       = json_entrada();
$nome     = trim(preg_replace('/\s+/', ' ', (string)($in['nome'] ?? '')));
$email    = mb_strtolower(trim((string)($in['email'] ?? '')));
$assunto  = trim(preg_replace('/\s+/', ' ', (string)($in['assunto'] ?? '')));
$mensagem = trim((string)($in['mensagem'] ?? ''));

/* Campo-armadilha: pessoas não veem; robôs preenchem. Finge sucesso e descarta. */
if (!empty($in['site'])) json_out(['ok' => true]);

if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100)         json_erro('Informe seu nome.', 422);
if (!email_valido($email))                                  json_erro('Digite um e-mail válido.', 422);
if (mb_strlen($assunto) < 3 || mb_strlen($assunto) > 150)   json_erro('Descreva o assunto (de 3 a 150 caracteres).', 422);
if (mb_strlen($mensagem) < 10)                              json_erro('Escreva uma mensagem com pelo menos 10 caracteres.', 422);
if (mb_strlen($mensagem) > 3000)                            json_erro('A mensagem pode ter no máximo 3000 caracteres.', 422);

try {
    $ip = substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);

    /* Limite simples contra abuso: 5 mensagens por IP a cada 10 minutos */
    $st = db()->prepare('SELECT COUNT(*) FROM mensagens_contato WHERE ip = ? AND criado_em > DATE_SUB(NOW(), INTERVAL 10 MINUTE)');
    $st->execute([$ip]);
    if ((int)$st->fetchColumn() >= 5) json_erro('Você enviou muitas mensagens. Tente de novo em alguns minutos.', 429);

    db()->prepare('INSERT INTO mensagens_contato (nome, email, assunto, mensagem, ip) VALUES (?, ?, ?, ?, ?)')
        ->execute([$nome, $email, $assunto, $mensagem, $ip]);

    avisar_contato($nome, $email, $assunto, $mensagem); // se o e-mail falhar, a mensagem já está salva no banco
    json_out(['ok' => true]);
} catch (Throwable $e) {
    erro_banco($e);
}
