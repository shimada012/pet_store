<?php
/* Página aberta pelo link do e-mail de redefinição: o cliente digita a nova senha. */
require_once __DIR__ . '/config.php';
sessao_iniciar();

$token  = (string)($_GET['token'] ?? '');
$valido = false; $erroBanco = false;
if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    try {
        $st = db()->prepare('SELECT 1 FROM redefinicao_senha WHERE token_hash = ? AND usado_em IS NULL AND expira_em > NOW()');
        $st->execute([hash('sha256', $token)]);
        $valido = (bool)$st->fetchColumn();
    } catch (Throwable $e) {
        error_log('[PetStore nova-senha] ' . $e->getMessage());
        $erroBanco = true;
    }
}
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <meta name="referrer" content="no-referrer">
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
  <title>PetStore - Criar nova senha</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Lilita+One&family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="login.css">
  <link rel="stylesheet" href="auth-layout.css">
  <link rel="stylesheet" href="redefinir.css?v=2">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>
  <!-- Header -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px" alt="PetStore"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <div class="stage">
  <!-- Fundo decorativo -->
  <svg class="bg-paw bg-paw--tr" viewBox="0 0 200 200" aria-hidden="true">
    <g fill="#ececec"><ellipse cx="100" cy="128" rx="52" ry="42"/><ellipse cx="38" cy="78" rx="20" ry="27" transform="rotate(-18 38 78)"/><ellipse cx="82" cy="40" rx="20" ry="28" transform="rotate(-6 82 40)"/><ellipse cx="128" cy="40" rx="20" ry="28" transform="rotate(8 128 40)"/><ellipse cx="170" cy="82" rx="20" ry="27" transform="rotate(20 170 82)"/></g>
  </svg>
  <svg class="bg-paw bg-paw--bl" viewBox="0 0 200 200" aria-hidden="true">
    <g fill="#ececec"><ellipse cx="100" cy="128" rx="52" ry="42"/><ellipse cx="38" cy="78" rx="20" ry="27" transform="rotate(-18 38 78)"/><ellipse cx="82" cy="40" rx="20" ry="28" transform="rotate(-6 82 40)"/><ellipse cx="128" cy="40" rx="20" ry="28" transform="rotate(8 128 40)"/><ellipse cx="170" cy="82" rx="20" ry="27" transform="rotate(20 170 82)"/></g>
  </svg>
  <svg class="bg-wave" viewBox="893 428 387 358" preserveAspectRatio="none" aria-hidden="true">
    <path d="M1280 456 C1215 478 1180 520 1168 590 C1158 650 1100 670 1040 688 C985 704 940 740 925 786 L1280 786 Z" fill="#F97316"/>
    <path d="M1280 428 C1200 470 1156 530 1148 590 C1140 655 1070 690 1010 702 C950 715 910 750 893 786" fill="none" stroke="#F97316" stroke-width="1"/>
  </svg>

  <main class="main">
    <div class="card-wrap">
      <span class="dots dots--1"></span><span class="dots dots--2"></span><span class="dots dots--3"></span>

      <section class="card">
        <div class="card__brand">
          <img src="img/logo-grande.png" alt="PetStore">
        </div>

        <div class="card__form card__form--redef">
<?php if ($valido): ?>
          <h1>Crie uma nova senha</h1>
          <p class="redef__sub">Escolha uma senha nova para a sua conta. Use pelo menos 6 caracteres.</p>

          <form id="novaSenhaForm" novalidate>
            <input type="hidden" id="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

            <div class="field field--email">
              <label for="senha">Nova senha</label>
              <input type="password" id="senha" name="senha" placeholder="Digite a nova senha" autocomplete="new-password" maxlength="72">
              <span class="erro" id="erroSenha"></span>
            </div>

            <div class="field field--senha">
              <label for="senha2">Confirmar nova senha</label>
              <input type="password" id="senha2" name="senha2" placeholder="Repita a nova senha" autocomplete="new-password" maxlength="72">
              <span class="erro" id="erroSenha2"></span>
            </div>

            <p class="redef__status" id="redefStatus" role="status" aria-live="polite"></p>

            <button type="submit" class="btn-login" id="redefBtn">Salvar nova senha</button>
          </form>

          <div class="ou"><span>Ou</span></div>
          <p class="cadastro">Lembrou sua senha? <a href="login.php">Voltar para o login</a></p>
<?php else: ?>
          <h1><?= $erroBanco ? 'Banco indisponível' : 'Link expirado' ?></h1>
          <p class="redef__sub"><?= $erroBanco
              ? 'Não foi possível verificar o link agora. Tente de novo em instantes.'
              : 'Este link de redefinição é inválido, já foi usado ou passou de 1 hora. Peça um novo link para continuar.' ?></p>
          <a class="btn-login redef__link" href="redefinir.php">Pedir novo link</a>
          <div class="ou"><span>Ou</span></div>
          <p class="cadastro">Lembrou sua senha? <a href="login.php">Voltar para o login</a></p>
<?php endif; ?>
        </div>
      </section>
    </div>
  </main>
  </div>

  <script src="redefinir.js"></script>
  <script src="auth-layout.js"></script>
  <script src="loja.js"></script>
</body>
</html>
