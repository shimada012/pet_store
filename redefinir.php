<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
  <title>PetStore - Redefinir senha</title>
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
          <h1>Redefina sua senha</h1>
          <p class="redef__sub">Informe o endereço de e-mail da sua conta e enviaremos um link para você redefinir sua senha</p>

          <form id="redefinirForm" novalidate>
            <div class="field field--email">
              <label for="email">Endereço de e-mail</label>
              <input type="email" id="email" name="email" placeholder="Insira seu endereço de e-mail" autocomplete="email">
              <span class="erro" id="erroEmail"></span>
            </div>

            <p class="redef__status" id="redefStatus" role="status" aria-live="polite"></p>

            <button type="submit" class="btn-login" id="redefBtn">Redefinir Senha</button>
          </form>

          <div class="ou"><span>Ou</span></div>

          <p class="cadastro">Lembrou sua senha? <a href="login.php">Voltar para o login</a></p>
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
