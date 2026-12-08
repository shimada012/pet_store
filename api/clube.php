<?php
/* Inscrição no Clube PetStore (formulário da Home). */
require_once __DIR__ . '/../config.php';
exigir_metodo('POST');
if (!mesma_origem()) json_erro('Origem não permitida.', 403);
$email = mb_strtolower(trim((string)(json_entrada()['email'] ?? '')));
if (!email_valido($email)) json_erro('Digite um e-mail válido.', 422);
try {
    $st = db()->prepare('INSERT IGNORE INTO clube_emails (email) VALUES (?)');
    $st->execute([$email]);
    if ($st->rowCount() === 1) {            // só envia se a inscrição é nova
        require_once __DIR__ . '/../resend.php';
        enviar_boas_vindas_clube($email);
        avisar_novo_clube($email);
    }
    json_out(['ok' => true]);
} catch (Throwable $e) { erro_banco($e); }