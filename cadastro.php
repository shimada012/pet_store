<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
  <title>PetStore - Cadastro</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="login.css">
  <link rel="stylesheet" href="cadastro.css">
  <link rel="stylesheet" href="auth-layout.css">
  <link rel="stylesheet" href="privacidade.css">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>
  <!-- Header -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px"></a>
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

  <!-- Cadastro -->
  <main class="main">
    <div class="card-wrap">
      <span class="dots dots--1"></span><span class="dots dots--2"></span><span class="dots dots--3"></span>

      <section class="card">
        <div class="card__brand">
          <img src="img/logo-grande.png" alt="PetStore">
        </div>

        <div class="card__form">
          <h1>Comece Agora</h1>

          <form id="cadastroForm" novalidate>
            <div class="field field--nome">
              <label for="nome">Nome</label>
              <input type="text" id="nome" name="nome" placeholder="Insira seu nome" autocomplete="name" maxlength="100" required>
              <span class="erro" id="erroNome" aria-live="polite"></span>
            </div>
            <div class="field field--email">
              <label for="email">Endereço de email</label>
              <input type="email" id="email" name="email" placeholder="Insira seu email" autocomplete="email" required>
              <span class="erro" id="erroEmail" aria-live="polite"></span>
            </div>
            <div class="field field--senha">
              <label for="senha">Senha</label>
              <input type="password" id="senha" name="senha" placeholder="Insira sua senha" autocomplete="new-password" required>
              <span class="erro" id="erroSenha" aria-live="polite"></span>
            </div>
            <label class="termos">
              <input type="checkbox" id="termos" required>
              <span>Eu li e concordo com os termos da <a href="#" class="termos__link">Política de Privacidade</a></span>
            </label>
            <span class="erro erro--termos" id="erroTermos" aria-live="polite"></span>
            <button type="submit" class="btn-login">Cadastrar-se</button>
            <p class="cadastro-aviso" id="cadastroAviso" role="status" aria-live="polite"></p>
          </form>

          <div class="ou"><span>Ou</span></div>

          <div class="social">
            <button type="button" class="btn-social" data-provedor="Google"><img src="img/google.png" alt="">Entrar com o Google</button>
            <button type="button" class="btn-social" data-provedor="Apple"><img src="img/apple.png" alt="">Entrar com a Apple</button>
          </div>

          <p class="cadastro">Já possui uma conta? <a href="login.php">Entrar</a></p>
        </div>
      </section>
    </div>
  </main>

  <!-- Política de Privacidade (modal) -->
  <div class="priv-overlay" id="privOverlay" hidden>
    <div class="priv-modal" role="dialog" aria-modal="true" aria-labelledby="privTitulo">
      <button type="button" class="priv-close" aria-label="Fechar"><svg viewBox="0 0 22 22" fill="none" aria-hidden="true"><path d="M2 2l18 18M20 2L2 20" stroke="#000" stroke-width="1.8" stroke-linecap="round"/></svg></button>
      <h2 id="privTitulo">Política de Privacidade</h2>
      <p>A PetStore valoriza a privacidade e a segurança dos seus usuários. Esta Política de Privacidade explica como coletamos, utilizamos e protegemos as informações fornecidas durante a utilização da nossa plataforma de compra e venda de produtos para pets.</p>
      <p>Podemos coletar informações como nome, CPF ou CNPJ, e-mail, telefone, endereço, dados relacionados a pedidos, pagamentos e anúncios, além de informações de navegação, como endereço IP, dispositivo e cookies. Esses dados são utilizados para permitir o funcionamento da plataforma, processar compras e vendas, realizar entregas, oferecer atendimento, melhorar nossos serviços, prevenir fraudes e cumprir obrigações legais.</p>
      <p>Não vendemos ou comercializamos os dados pessoais dos nossos usuários.</p>
      <p>Adotamos medidas de segurança para proteger as informações contra acessos não autorizados, alterações, perdas ou divulgações indevidas. Os dados serão mantidos pelo período necessário para cumprir as finalidades para as quais foram coletados ou para atender obrigações legais.</p>
      <p>De acordo com a Lei Geral de Proteção de Dados (LGPD), o usuário poderá solicitar informações sobre seus dados pessoais, correção, atualização ou, quando aplicável, exclusão e revogação do consentimento. Para exercer seus direitos ou esclarecer dúvidas sobre esta Política.</p>
      <p>Esta Política poderá ser atualizada sempre que necessário para refletir mudanças em nossos serviços ou na legislação. Recomendamos que os usuários consultem esta página periodicamente.</p>
      <p>Ao utilizar a PetStore, o usuário declara estar ciente desta Política de Privacidade.</p>
    </div>
  </div>

  </div>

  <script src="cadastro.js"></script>
<script src="auth-layout.js"></script>
<script src="privacidade.js"></script>
  <script src="loja.js"></script>
</body>
</html>
