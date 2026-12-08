<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="style.css?v=6">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <!-- HERO -->
  <section class="hero" id="inicio">
    <img class="hero__shape hero__shape--tl" src="img/ellipse.png" alt="">
    <img class="hero__shape hero__shape--br" src="img/ellipse.png" alt="">

    <div class="hero__in">
    <img class="hero__gato" src="img/hero-gato.png" alt="Gato">
    <img class="hero__cachorro" src="img/hero-cachorro.png" alt="Cachorro">

    <div class="hero__text">
      <h1 class="hero__title">PetStore</h1>
      <h2 class="hero__sub">Seu pet merece<br>o melhor cuidado.</h2>
      <p class="hero__desc">Conheça a linha <strong>PetStore,</strong> com produtos de qualidade feitos com cuidado para seu pet.</p>
      <a href="#produtos" class="btn-confira">Confira</a>
    </div>

    <div class="hero__features">
      <div class="hero__feature">
        <svg viewBox="0 0 44 30" width="44" height="31" fill="#5B4636"><path d="M0 4a3 3 0 013-3h22a3 3 0 013 3v4h8.5c1.2 0 2.3.6 3 1.6L44 16v8a2 2 0 01-2 2h-2.5a5 5 0 01-9.9 0H16.4a5 5 0 01-9.8 0H3a3 3 0 01-3-3z"/><circle cx="11.5" cy="26" r="3.2" fill="#F97316"/><circle cx="34.5" cy="26" r="3.2" fill="#F97316"/><path d="M31 11h4.5l3.6 5H31z" fill="#F97316"/></svg>
        <span>Frete grátis na 1ª compra</span>
      </div>
      <span class="hero__divider"></span>
      <div class="hero__feature">
        <img src="img/paw.png" alt="" width="45" height="45">
        <span>Tudo de A-Z para o seu pet!</span>
      </div>
    </div>
    </div>
  </section>

  <main>
    <!-- FÓRMULA -->
    <section class="formula" id="sobre">
      <img class="formula__img" src="img/racao-formula.png" alt="Ração">
      <div class="formula__text">
        <span class="formula__eyebrow">POR TRÁS DO ALIMENTO DO SEU PET</span>
        <h2 class="formula__title">A Fórmula: Nutrição Completa e Equilibrada</h2>
        <p class="formula__intro">A alimentação adequada é a base para uma vida longa, ativa e saudável para os animais<br>de estimação. A PetStore desenvolve suas rações com base em pesquisas nutricionais<br>avançadas, garantindo uma refeição completa e balanceada que atende a todas as<br>necessidades biológicas de cães e gatos em cada etapa da vida.</p>

        <h3 class="formula__item"><img src="img/muscle.png" alt="" width="25" height="25">Massa muscular e nutrição</h3>
        <p>Fontes proteicas que auxiliam na manutenção do corpo e no desenvolvimento diário.</p>

        <h3 class="formula__item">
          <svg viewBox="0 0 25 25" width="25" height="25"><path d="M14.5 2L5 14h6l-1.5 9L20 10h-6.2z" fill="#F97316"/></svg>
          Energia e bem-estar
        </h3>
        <p>Combinação equilibrada de nutrientes que mantém o pet ativo e com disposição total.</p>

        <h3 class="formula__item"><img src="img/heart-pulse.png" alt="" width="25" height="25">Pele e pelo saudável</h3>
        <p>Rica em ácidos essenciais que fortalecem a barreira da pele e deixam o pelo radiante.</p>
      </div>
    </section>

    <!-- CÃES / GATOS -->
    <section class="categorias">
      <a href="produtoscao.php" class="categoria">
        <img src="img/card-caes.jpg" alt="Para cães">
        <span class="categoria__nome">Para cães</span>
        <span class="categoria__btn">Explorar <svg viewBox="0 0 24 20" width="24" height="20" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M2 10h19M13 2l8 8-8 8"/></svg></span>
      </a>
      <a href="produtosgato.php" class="categoria">
        <img src="img/card-gatos.jpg" alt="Para gatos">
        <span class="categoria__nome">Para gatos</span>
        <span class="categoria__btn">Explorar <svg viewBox="0 0 24 20" width="24" height="20" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M2 10h19M13 2l8 8-8 8"/></svg></span>
      </a>
    </section>

    <!-- PRODUTOS -->
    <section class="produtos" id="produtos">
      <span class="produtos__eyebrow">OS FAVORITOS DA PETSTORE</span>
      <h2 class="produtos__titulo">Produtos mais vendidos</h2>
      <div class="produtos__lista">
        <article class="produto" data-nome="PetStore Cães Adultos Frango e Arroz" data-preco="109.90" data-peso="10kg" data-img="img/racao-caes.png">
          <img class="produto__img produto__img--racao-caes" src="img/racao-caes.png" alt="PetStore Cães Adultos Frango e Arroz">
          <p class="produto__nome">PetStore Cães Adultos<br>Frango e Arroz</p>
          <div class="produto__acoes"><button class="comprar-home btn-comprar" type="button">Comprar</button><button class="btn-comprar add-carrinho" type="button" title="Adicionar ao carrinho" aria-label="Adicionar ao carrinho"><svg viewBox="0 0 24 20" width="19" height="16" fill="#fff"><path d="M0 1.2C0 .5.5 0 1.2 0h2.6c.5 0 1 .3 1.1.8L5.3 3H22c1.2 0 2 1.1 1.7 2.2l-1.6 6.5c-.2.8-.9 1.3-1.7 1.3H8.4l.4 1.7h11.7c.7 0 1.2.5 1.2 1.2s-.5 1.2-1.2 1.2H7.8c-.6 0-1.1-.4-1.2-1L3 2.4H1.2C.5 2.4 0 1.9 0 1.2z"/><circle cx="9" cy="18" r="1.9"/><circle cx="19" cy="18" r="1.9"/></svg>Adicionar</button></div>
        </article>
        <article class="produto" data-nome="Ossinho Mordedor PetStore" data-preco="19.90" data-peso="Unidade" data-img="img/ossinho.png">
          <img class="produto__img produto__img--ossinho" src="img/ossinho.png" alt="Ossinho Mordedor PetStore">
          <p class="produto__nome">Ossinho Mordedor<br>PetStore</p>
          <div class="produto__acoes"><button class="comprar-home btn-comprar" type="button">Comprar</button><button class="btn-comprar add-carrinho" type="button" title="Adicionar ao carrinho" aria-label="Adicionar ao carrinho"><svg viewBox="0 0 24 20" width="19" height="16" fill="#fff"><path d="M0 1.2C0 .5.5 0 1.2 0h2.6c.5 0 1 .3 1.1.8L5.3 3H22c1.2 0 2 1.1 1.7 2.2l-1.6 6.5c-.2.8-.9 1.3-1.7 1.3H8.4l.4 1.7h11.7c.7 0 1.2.5 1.2 1.2s-.5 1.2-1.2 1.2H7.8c-.6 0-1.1-.4-1.2-1L3 2.4H1.2C.5 2.4 0 1.9 0 1.2z"/><circle cx="9" cy="18" r="1.9"/><circle cx="19" cy="18" r="1.9"/></svg>Adicionar</button></div>
        </article>
        <article class="produto" data-nome="PetStore Gatos Adultos Frango e Carne" data-preco="29.90" data-peso="1kg" data-img="img/racao-gatos.png">
          <img class="produto__img produto__img--racao-gatos" src="img/racao-gatos.png" alt="PetStore Gatos Adultos Frango e Carne">
          <p class="produto__nome">PetStore Gatos Adultos<br>Frango e Carne</p>
          <div class="produto__acoes"><button class="comprar-home btn-comprar" type="button">Comprar</button><button class="btn-comprar add-carrinho" type="button" title="Adicionar ao carrinho" aria-label="Adicionar ao carrinho"><svg viewBox="0 0 24 20" width="19" height="16" fill="#fff"><path d="M0 1.2C0 .5.5 0 1.2 0h2.6c.5 0 1 .3 1.1.8L5.3 3H22c1.2 0 2 1.1 1.7 2.2l-1.6 6.5c-.2.8-.9 1.3-1.7 1.3H8.4l.4 1.7h11.7c.7 0 1.2.5 1.2 1.2s-.5 1.2-1.2 1.2H7.8c-.6 0-1.1-.4-1.2-1L3 2.4H1.2C.5 2.4 0 1.9 0 1.2z"/><circle cx="9" cy="18" r="1.9"/><circle cx="19" cy="18" r="1.9"/></svg>Adicionar</button></div>
        </article>
        <article class="produto" data-nome="PetStore Ratinho de Brinquedo Para Gatos" data-preco="14.90" data-peso="Unidade" data-img="img/ratinho.png">
          <img class="produto__img produto__img--ratinho" src="img/ratinho.png" alt="PetStore Ratinho de Brinquedo Para Gatos">
          <p class="produto__nome">PetStore Ratinho de<br>Brinquedo Para Gatos</p>
          <div class="produto__acoes"><button class="comprar-home btn-comprar" type="button">Comprar</button><button class="btn-comprar add-carrinho" type="button" title="Adicionar ao carrinho" aria-label="Adicionar ao carrinho"><svg viewBox="0 0 24 20" width="19" height="16" fill="#fff"><path d="M0 1.2C0 .5.5 0 1.2 0h2.6c.5 0 1 .3 1.1.8L5.3 3H22c1.2 0 2 1.1 1.7 2.2l-1.6 6.5c-.2.8-.9 1.3-1.7 1.3H8.4l.4 1.7h11.7c.7 0 1.2.5 1.2 1.2s-.5 1.2-1.2 1.2H7.8c-.6 0-1.1-.4-1.2-1L3 2.4H1.2C.5 2.4 0 1.9 0 1.2z"/><circle cx="9" cy="18" r="1.9"/><circle cx="19" cy="18" r="1.9"/></svg>Adicionar</button></div>
        </article>
      </div>
    </section>

    <!-- CLUBE -->
    <section class="clube">
      <img class="clube__img" src="img/caixa.png" alt="Caixa PetStore">
      <div class="clube__text">
        <h2>Clube PetStore</h2>
        <p>Cadastre-se e receba ofertas exclusivas,<br>dicas e novidades para o seu pet</p>
      </div>
      <form class="clube__form" id="clubeForm" novalidate>
        <input type="email" id="clubeEmail" placeholder="Insira seu e-mail" aria-label="E-mail">
        <button type="submit">Quero participar!</button>
      </form>
      <p class="clube__msg" id="clubeMsg" role="status"></p>
    </section>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="footer-content">

    <div class="footer-col">
      <a href="inicio.php"><img class="logo-img" src="img/logo.png"></a>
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
    </div>
  </div>
</footer>

  <script src="loja.js"></script>
  <script src="script.js"></script>
</body>
</html>
