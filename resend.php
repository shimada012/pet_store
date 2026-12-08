<?php
const RESEND_API_KEY   = 're_...git add .';
const RESEND_REMETENTE = 'PetStore <onboarding@resend.dev>';
const EMAIL_AVISO      = 'arthurseiji09@gmail.com';


const RESEND_VERIFICAR_SSL = true;

/* Envia um e-mail pelo Resend. Retorna true se foi aceito. Nunca lança exceção:
   uma falha de e-mail não pode impedir o cadastro do cliente. */
function resend_enviar(string $para, string $assunto, string $html, string $texto = '', string $responderPara = ''): bool {
    if (strpos(RESEND_API_KEY, 're_') !== 0 || strpos(RESEND_API_KEY, '...') !== false) {
        error_log('[PetStore e-mail] Chave do Resend não configurada em resend.php.');
        return false;
    }
    if (!filter_var($para, FILTER_VALIDATE_EMAIL)) {
        error_log('[PetStore e-mail] EMAIL_AVISO inválido em resend.php.');
        return false;
    }
    if (!function_exists('curl_init')) {
        error_log('[PetStore e-mail] Extensão cURL do PHP desativada (ative extension=curl no php.ini).');
        return false;
    }

    $corpo = ['from' => RESEND_REMETENTE, 'to' => [$para], 'subject' => $assunto, 'html' => $html];
    if ($texto !== '') $corpo['text'] = $texto;
    if ($responderPara !== '' && filter_var($responderPara, FILTER_VALIDATE_EMAIL)) $corpo['reply_to'] = $responderPara;

    try {
        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_SSL_VERIFYPEER => RESEND_VERIFICAR_SSL,
            CURLOPT_SSL_VERIFYHOST => RESEND_VERIFICAR_SSL ? 2 : 0,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . RESEND_API_KEY,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS     => json_encode($corpo, JSON_UNESCAPED_UNICODE),
        ]);
        $resp   = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $erro   = curl_error($ch);
        curl_close($ch);

        if ($resp === false) {
            error_log('[PetStore e-mail] Falha de conexão com o Resend: ' . $erro);
            return false;
        }
        if ($status < 200 || $status >= 300) {
            error_log('[PetStore e-mail] Resend respondeu ' . $status . ': ' . $resp);
            return false;
        }
        return true;
    } catch (Throwable $e) {
        error_log('[PetStore e-mail] ' . $e->getMessage());
        return false;
    }
}

/* Aviso ao dono da loja: "alguém criou uma conta". Nunca inclui a senha. */
function avisar_novo_cadastro(string $nome, string $email): bool {
    $quando = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('d/m/Y \à\s H:i');
    $h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');

    $html = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:480px;margin:0 auto;padding:24px;border:1px solid #eee;border-radius:12px">'
          . '<h2 style="margin:0 0 12px;color:#F97316">Nova conta na PetStore 🐾</h2>'
          . '<p style="margin:0 0 16px;color:#333">Alguém acabou de criar uma conta no site.</p>'
          . '<table style="width:100%;border-collapse:collapse;font-size:15px;color:#222">'
          . '<tr><td style="padding:8px 0;color:#777;width:90px">Nome</td><td style="padding:8px 0"><strong>' . $h($nome) . '</strong></td></tr>'
          . '<tr><td style="padding:8px 0;color:#777">E-mail</td><td style="padding:8px 0">' . $h($email) . '</td></tr>'
          . '<tr><td style="padding:8px 0;color:#777">Data</td><td style="padding:8px 0">' . $h($quando) . '</td></tr>'
          . '</table></div>';

    $texto = "Nova conta na PetStore\n\nNome: $nome\nE-mail: $email\nData: $quando\n";

    return resend_enviar(EMAIL_AVISO, 'Nova conta criada na PetStore: ' . $nome, $html, $texto);
}

/* Aviso ao dono da loja: nova mensagem do formulário de Contato.
   "Responder" no e-mail já vai direto para o cliente (reply_to). */
function avisar_contato(string $nome, string $email, string $assunto, string $mensagem): bool {
    $quando = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('d/m/Y \à\s H:i');
    $h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');

    $html = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:560px;margin:0 auto;padding:24px;border:1px solid #eee;border-radius:12px">'
          . '<h2 style="margin:0 0 12px;color:#F97316">Nova mensagem de contato 🐾</h2>'
          . '<table style="width:100%;border-collapse:collapse;font-size:15px;color:#222">'
          . '<tr><td style="padding:8px 0;color:#777;width:90px">Nome</td><td style="padding:8px 0"><strong>' . $h($nome) . '</strong></td></tr>'
          . '<tr><td style="padding:8px 0;color:#777">E-mail</td><td style="padding:8px 0">' . $h($email) . '</td></tr>'
          . '<tr><td style="padding:8px 0;color:#777">Assunto</td><td style="padding:8px 0">' . $h($assunto) . '</td></tr>'
          . '<tr><td style="padding:8px 0;color:#777">Data</td><td style="padding:8px 0">' . $h($quando) . '</td></tr>'
          . '</table>'
          . '<p style="margin:16px 0 6px;color:#777">Mensagem</p>'
          . '<div style="padding:14px;background:#faf7f3;border-radius:8px;color:#222;line-height:1.5;white-space:pre-wrap">' . $h($mensagem) . '</div></div>';

    $texto = "Nova mensagem de contato\n\nNome: $nome\nE-mail: $email\nAssunto: $assunto\nData: $quando\n\n$mensagem\n";

    return resend_enviar(EMAIL_AVISO, 'Contato PetStore: ' . $assunto, $html, $texto, $email);
}

/* E-mail para o cliente com o link de redefinição de senha. */
function enviar_link_redefinicao(string $para, string $nome, string $link): bool {
    $h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');

    $html = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:480px;margin:0 auto;padding:24px;border:1px solid #eee;border-radius:12px">'
          . '<h2 style="margin:0 0 12px;color:#F97316">Redefinir sua senha 🐾</h2>'
          . '<p style="margin:0 0 16px;color:#333">Olá, ' . $h($nome) . '! Recebemos um pedido para redefinir a senha da sua conta na PetStore.</p>'
          . '<p style="margin:0 0 20px"><a href="' . $h($link) . '" style="display:inline-block;padding:12px 22px;background:#F97316;color:#fff;text-decoration:none;border-radius:10px;font-weight:bold">Criar nova senha</a></p>'
          . '<p style="margin:0 0 8px;color:#555;font-size:14px">O link vale por 1 hora e só pode ser usado uma vez.</p>'
          . '<p style="margin:0;color:#555;font-size:14px">Se não foi você, ignore este e-mail: sua senha continua a mesma.</p></div>';

    $texto = "Olá, $nome!\n\nPara criar uma nova senha na PetStore, abra o link (vale por 1 hora):\n$link\n\nSe não foi você, ignore este e-mail.\n";

    return resend_enviar($para, 'Redefinição de senha — PetStore', $html, $texto);
}

/* Boas-vindas para quem entrou no Clube PetStore */
function enviar_boas_vindas_clube(string $para): bool {
    $html = '<div style="font-family:Arial,Helvetica,sans-serif;max-width:480px;margin:0 auto;padding:24px;border:1px solid #eee;border-radius:12px">'
          . '<h2 style="margin:0 0 12px;color:#F97316">Bem-vindo ao Clube PetStore 🐾</h2>'
          . '<p style="margin:0 0 12px;color:#333">Que bom ter você com a gente! A partir de agora você recebe novidades, dicas para o seu pet e ofertas exclusivas.</p>'
          . '<p style="margin:0;color:#555;font-size:14px">Se não foi você que se inscreveu, é só ignorar este e-mail.</p></div>';
    $texto = "Bem-vindo ao Clube PetStore!\n\nA partir de agora você recebe novidades, dicas para o seu pet e ofertas exclusivas.\n\nSe não foi você que se inscreveu, ignore este e-mail.\n";
    return resend_enviar($para, 'Bem-vindo ao Clube PetStore 🐾', $html, $texto);
}

/* Aviso para o dono da loja: nova inscrição no Clube */
function avisar_novo_clube(string $email): bool {
    $h = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    return resend_enviar(EMAIL_AVISO, 'Nova inscrição no Clube PetStore',
        '<p style="font-family:Arial,sans-serif">Novo inscrito no Clube PetStore: <strong>' . $h . '</strong></p>',
        "Novo inscrito no Clube PetStore: $email\n");
}