<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Sobre Nós</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="sobrenos.css?v=5">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px" alt="PetStore"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <main class="sobre">

    <!-- TOPO -->
    <section class="sobre-hero">
      <img class="sobre-hero__forma sobre-hero__forma--tl" src="img/ellipse.png" alt="">
      <img class="sobre-hero__forma sobre-hero__forma--br" src="img/ellipse.png" alt="">
      <div class="sobre-hero__in">
        <span class="sobre-hero__eyebrow">CONHEÇA A PETSTORE</span>
        <h1>Sobre Nós</h1>
        <p>Cuidar de um pet deve ser simples, acessível e cheio de carinho. É por isso que a PetStore existe.</p>
      </div>
    </section>

    <!-- DESTAQUES -->
    <section class="destaques" aria-label="Destaques">
      <div class="destaque">
        <span class="destaque__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3.3 7.5L12 12.5l8.7-5M12 22V12.5"/></svg></span>
        <div><strong>4 categorias</strong><span>Rações, brinquedos, acessórios e higiene</span></div>
      </div>
      <div class="destaque">
        <span class="destaque__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-4.4-9.3-9A5.3 5.3 0 0112 6.5 5.3 5.3 0 0121.300 12C19 16.600 12 21 12 21z"/></svg></span>
        <div><strong>Para cães e gatos</strong><span>Tudo de A a Z para o seu pet</span></div>
      </div>
      <div class="destaque">
        <span class="destaque__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg></span>
        <div><strong>Frete grátis</strong><span>Na sua primeira compra</span></div>
      </div>
    </section>

    <div class="sobre__in">

      <!-- QUEM SOMOS -->
      <section class="historia">
        <div class="historia__img"><img src="img/sobre-loja.png" alt="Fachada da loja PetStore"></div>
        <div class="historia__texto">
          <span class="rotulo"><svg viewBox="0 0 200 200" aria-hidden="true"><g fill="currentColor"><ellipse cx="100" cy="132" rx="54" ry="44"/><ellipse cx="34" cy="84" rx="21" ry="28" transform="rotate(-18 34 84)"/><ellipse cx="80" cy="42" rx="21" ry="29" transform="rotate(-6 80 42)"/><ellipse cx="130" cy="42" rx="21" ry="29" transform="rotate(8 130 42)"/><ellipse cx="173" cy="86" rx="21" ry="28" transform="rotate(20 173 86)"/></g></svg>Quem somos</span>
          <h2>Somos a PetStore</h2>
          <p>A PetStore nasceu com o propósito de tornar o cuidado com os animais de estimação mais simples, acessível e especial. Somos uma loja dedicada a oferecer produtos de qualidade para atender às diferentes necessidades dos pets e de seus tutores.</p>
          <a class="botao" href="inicio.php#produtos">Ver produtos</a>
        </div>
      </section>

      <!-- PRODUTOS -->
      <section class="historia historia--inversa">
        <div class="historia__texto">
          <span class="rotulo"><svg viewBox="0 0 200 200" aria-hidden="true"><g fill="currentColor"><ellipse cx="100" cy="132" rx="54" ry="44"/><ellipse cx="34" cy="84" rx="21" ry="28" transform="rotate(-18 34 84)"/><ellipse cx="80" cy="42" rx="21" ry="29" transform="rotate(-6 80 42)"/><ellipse cx="130" cy="42" rx="21" ry="29" transform="rotate(8 130 42)"/><ellipse cx="173" cy="86" rx="21" ry="28" transform="rotate(20 173 86)"/></g></svg>O que oferecemos</span>
          <h2>Nossos produtos</h2>
          <p>A PetStore é o lugar ideal para encontrar tudo o que seu companheiro de quatro patas precisa para viver com saúde e alegria. Oferecemos uma seleção cuidadosa de rações nutritivas, brinquedos divertidos, acessórios confortáveis e produtos de higiene de alta qualidade, garantindo sempre o melhor atendimento e carinho para o seu pet.</p>
          <ul class="chips">
            <li>Rações</li><li>Brinquedos</li><li>Acessórios</li><li>Higiene</li>
          </ul>
        </div>
        <div class="historia__img historia__img--solto"><img src="img/sobre-racoes.png" alt="Rações PetStore para cães e gatos"></div>
      </section>

      <!-- DIFERENCIAL -->
      <section class="diferencial">
        <div class="diferencial__img"><img src="img/sobre-pets.png" alt="Cachorro e gato juntos na grama"></div>
        <div class="diferencial__texto">
          <span class="rotulo"><svg viewBox="0 0 200 200" aria-hidden="true"><g fill="currentColor"><ellipse cx="100" cy="132" rx="54" ry="44"/><ellipse cx="34" cy="84" rx="21" ry="28" transform="rotate(-18 34 84)"/><ellipse cx="80" cy="42" rx="21" ry="29" transform="rotate(-6 80 42)"/><ellipse cx="130" cy="42" rx="21" ry="29" transform="rotate(8 130 42)"/><ellipse cx="173" cy="86" rx="21" ry="28" transform="rotate(20 173 86)"/></g></svg>Por que escolher a PetStore</span>
          <h2>Nosso diferencial</h2>
          <p>O diferencial das nossas rações é a combinação de ingredientes 100% naturais e nutrição sob medida, sem corantes ou conservantes. Oferecemos fórmulas de alta digestibilidade que melhoram a saúde intestinal, fortalecem a imunidade e deixam a pelagem do seu pet mais bonita.</p>
          <div class="valores">
            <div class="valor"><span class="valor__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c3 3 6 3 8 3 0 8-3 13-8 15-5-2-8-7-8-15 2 0 5 0 8-3z"/><path d="M8.500 12l2.500 2.500 4.500-5"/></svg></span><div><strong>100% natural</strong><span>Sem corantes ou conservantes</span></div></div>
            <div class="valor"><span class="valor__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-4.400-9.300-9A5.300 5.300 0 0112 6.500 5.300 5.300 0 0121.300 12C19 16.600 12 21 12 21z"/></svg></span><div><strong>Saúde intestinal</strong><span>Fórmulas de alta digestibilidade</span></div></div>
            <div class="valor"><span class="valor__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg></span><div><strong>Imunidade e pelagem</strong><span>Mais vitalidade e beleza</span></div></div>
          </div>
        </div>
      </section>

      <!-- CHAMADA FINAL -->
      <section class="chamada">
        <div>
          <h2>Ficou com alguma dúvida?</h2>
          <p>Nossa equipe adora conversar sobre pets. Mande sua mensagem e responderemos o quanto antes.</p>
        </div>
        <a class="botao botao--claro" href="contato.php">Fale com a gente</a>
      </section>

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

  <script src="navzoom.js"></script>
  <script src="loja.js"></script>
</body>
</html>
