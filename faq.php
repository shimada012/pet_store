<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Perguntas Frequentes</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="faq.css">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <main class="faq">
    <h1 class="faq__titulo">Perguntas Frequentes</h1>

    <div class="faq__lista">
      <div class="faq__item">
        <button class="faq__pergunta" type="button" aria-expanded="false" aria-controls="resp1" id="perg1">
          <span>Quais produtos a PetStore oferece?</span>
          <svg class="faq__seta" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M3 9l12 12L27 9" stroke="#000" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq__resposta" id="resp1" role="region" aria-labelledby="perg1">
          <div><p>Trabalhamos com rações, produtos de higiene, acessórios e brinquedos para cães e gatos. Tudo pensado para cuidar do seu pet de A a Z, com qualidade e carinho.</p></div>
        </div>
      </div>

      <div class="faq__item">
        <button class="faq__pergunta" type="button" aria-expanded="false" aria-controls="resp2" id="perg2">
          <span>É necessário criar uma conta e estar logado para finalizar a compra?</span>
          <svg class="faq__seta" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M3 9l12 12L27 9" stroke="#000" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq__resposta" id="resp2" role="region" aria-labelledby="perg2">
          <div><p>Sim. Com uma conta você acompanha seus pedidos, salva seus dados e finaliza a compra com mais rapidez. O cadastro é gratuito e leva só alguns instantes.</p></div>
        </div>
      </div>

      <div class="faq__item">
        <button class="faq__pergunta" type="button" aria-expanded="false" aria-controls="resp3" id="perg3">
          <span>A empresa realiza entregas?</span>
          <svg class="faq__seta" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M3 9l12 12L27 9" stroke="#000" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq__resposta" id="resp3" role="region" aria-labelledby="perg3">
          <div><p>Sim, entregamos os pedidos no endereço que você informar na compra. Na 1ª compra o frete é grátis, e o prazo e o valor das demais são calculados no carrinho.</p></div>
        </div>
      </div>

      <div class="faq__item">
        <button class="faq__pergunta" type="button" aria-expanded="false" aria-controls="resp4" id="perg4">
          <span>Os produtos vendidos são de qualidade e originais?</span>
          <svg class="faq__seta" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M3 9l12 12L27 9" stroke="#000" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq__resposta" id="resp4" role="region" aria-labelledby="perg4">
          <div><p>Com certeza. Todos os produtos são originais e passam por controle de qualidade. As rações PetStore são feitas com nutrição completa e equilibrada para cães e gatos.</p></div>
        </div>
      </div>

      <div class="faq__item">
        <button class="faq__pergunta" type="button" aria-expanded="false" aria-controls="resp5" id="perg5">
          <span>Como posso entrar em contato com os administradores?</span>
          <svg class="faq__seta" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M3 9l12 12L27 9" stroke="#000" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq__resposta" id="resp5" role="region" aria-labelledby="perg5">
          <div><p>Você pode falar com a gente pelo e-mail petstore@gmail.com ou pelo WhatsApp +55 12 99260-5658. Será um prazer ajudar!</p></div>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="footer-content">

    <div class="footer-col">
      <a href="inicio.php"><img class="logo-img" src="img/logo.png" alt="PetStore"></a>
    </div>
    <div class="footer-col">
      <h4>Produtos</h4>
      <a href="#">Rações</a>
      <a href="#">Higiene</a>
      <a href="#">Acessórios</a>
      <a href="#">Brinquedos</a>
    </div>
    <div class="footer-col">
      <h4>Saiba mais</h4>
      <a href="sobrenos.php">Sobre Nós</a>
      <a href="faq.php">Perguntas Frequentes</a>
      </div>
    <div class="footer-col">
      <h4>Contato</h4>
      <a href="#">petstore@gmail.com</a>
      <a href="#">+55 12 99260-5658</a>
      <div class="footer-social">
        <a href="#" aria-label="Instagram"><img src="img/instagram.png" alt=""></a>
        <a href="#" aria-label="WhatsApp"><img src="img/whatsapp.png" alt=""></a>
        <a href="#" aria-label="E-mail"><img src="img/email.png" alt=""></a>
      </div>
    </div>
  </div>
</footer>

  <script src="faq.js"></script>
  <script src="navzoom.js"></script>
  <script src="loja.js"></script>
</body>
</html>
