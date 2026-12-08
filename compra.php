<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Ração Frango, Arroz e Vegetais</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="compra.css?v=3">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <!-- SVG REUTILIZÁVEL -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-paw" viewBox="0 0 64 64">
      <ellipse cx="32" cy="42" rx="14" ry="11"/>
      <ellipse cx="14" cy="28" rx="6" ry="8"/>
      <ellipse cx="26" cy="16" rx="6" ry="8.5"/>
      <ellipse cx="38" cy="16" rx="6" ry="8.5"/>
      <ellipse cx="50" cy="28" rx="6" ry="8"/>
    </symbol>
  </svg>

  <main class="compra">

    <!-- Decoração de fundo -->
    <svg class="deco deco--pata1" aria-hidden="true"><use href="#i-paw"/></svg>
    <svg class="deco deco--pata2" aria-hidden="true"><use href="#i-paw"/></svg>
    <svg class="deco deco--pata3" aria-hidden="true"><use href="#i-paw"/></svg>
    <svg class="deco deco--onda" viewBox="0 0 300 160" preserveAspectRatio="none" aria-hidden="true">
      <path d="M300 0 C 230 10, 215 70, 150 120 C 110 150, 50 158, 0 160 L300 160 Z" fill="#ff6a00"/>
      <path d="M300 38 C 245 52, 232 92, 180 130 C 150 150, 110 158, 60 160" fill="none" stroke="#fff" stroke-width="3" opacity=".85"/>
    </svg>

    <div class="compra__grade">

      <!-- GALERIA -->
      <section class="galeria card" aria-label="Fotos do produto">
        <div class="galeria__miniaturas">
          <button type="button" class="galeria__seta" id="thumbCima" aria-label="Foto anterior">
            <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l5-5 5 5"/></svg>
          </button>

          <button type="button" class="thumb is-active" data-zoom="1" data-x="50" data-y="50" aria-label="Foto 1: embalagem">
            <img src="img/produtos/peqcard1.png" alt="">
          </button>
          <button type="button" class="thumb" data-zoom="2.3" data-x="78" data-y="62" aria-label="Foto 2: filhote">
            <img src="img/produtos/peqcard1.png" alt="">
          </button>
          <button type="button" class="thumb" data-zoom="2.3" data-x="40" data-y="84" aria-label="Foto 3: ração no pote">
            <img src="img/produtos/peqcard1.png" alt="">
          </button>
          <button type="button" class="thumb" data-zoom="2.3" data-x="50" data-y="22" aria-label="Foto 4: rótulo">
            <img src="img/produtos/peqcard1.png" alt="">
          </button>

          <button type="button" class="galeria__seta" id="thumbBaixo" aria-label="Próxima foto">
            <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6l5 5 5-5"/></svg>
          </button>
        </div>

        <div class="galeria__principal">
          <img id="fotoPrincipal" src="img/produtos/peqcard1.png" alt="Ração PetStore Frango, Arroz e Vegetais 1kg">
        </div>
      </section>

      <!-- INFORMAÇÕES -->
      <section class="info" aria-label="Informações do produto">
        <a class="info__categoria" href="produtoscao.php">Ração</a>
        <h1 class="info__titulo">Ração PetStore Frango, Arroz e Vegetais</h1>

        <div class="info__avaliacao">
          <span class="estrelas" aria-hidden="true">
            <svg viewBox="0 0 20 20"><use href="#i-estrela"/></svg><svg viewBox="0 0 20 20"><use href="#i-estrela"/></svg><svg viewBox="0 0 20 20"><use href="#i-estrela"/></svg><svg viewBox="0 0 20 20"><use href="#i-estrela"/></svg><svg viewBox="0 0 20 20"><use href="#i-estrela"/></svg>
          </span>
          <strong>4,8</strong> <span>(124 avaliações)</span>
        </div>

        <p class="info__texto">Ração completa e balanceada, desenvolvida com ingredientes de alta qualidade para garantir mais saúde, energia e vitalidade ao seu filhote. Ideal para cães filhotes de raças pequenas.</p>

        <div class="preco-bloco">
          <strong class="preco-bloco__valor" id="precoUnit">R$ 24,90</strong>
          <p class="preco-bloco__parcela" id="precoParcela">ou em até 3x de <strong>R$ 8,30</strong> sem juros</p>
        </div>

        <!-- Tamanho -->
        <div class="tamanho card">
          <h2 class="titulo-sessao">
            <svg viewBox="0 0 24 24" width="26" height="26"><circle cx="12" cy="12" r="12" fill="#ff6a00"/><path d="M6.5 12.5l3.7 3.7 7.3-7.6" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Escolha o tamanho
          </h2>

          <div class="tamanho__opcoes">
            <button type="button" class="tamanho__opcao is-active" data-peso="1 kg" data-preco="24.90" aria-pressed="true">
              <svg class="tamanho__check" viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="12" r="12" fill="#ff6a00"/><path d="M6.5 12.5l3.7 3.7 7.3-7.6" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span class="tamanho__peso">1 kg</span>
              <span class="tamanho__valor">R$ 24,90</span>
            </button>
          </div>

          <div class="comprar-linha">
            <div class="quantidade">
              <span class="quantidade__rotulo">Quantidade</span>
              <div class="quantidade__controle">
                <button type="button" id="qtdMenos" aria-label="Diminuir quantidade">−</button>
                <input type="text" id="qtdInput" value="1" inputmode="numeric" aria-label="Quantidade" readonly>
                <button type="button" id="qtdMais" aria-label="Aumentar quantidade">+</button>
              </div>
            </div>
            <button type="button" class="btn-carrinho" id="btnAdicionar">
              <svg viewBox="0 0 36 30" width="28" height="24" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M1.5 2h5l3 15h18l4-11H9"/><path d="M8 10h24M9 17l1 5h17"/><path d="M14 7v10M20 7v10M26 7v10" stroke-width="2"/><circle cx="12" cy="26" r="2" fill="#fff"/><circle cx="26" cy="26" r="2" fill="#fff"/></svg>
              <span id="btnAdicionarTxt">Adicionar ao carrinho</span>
            </button>
          </div>
        </div>
        <a class="info__carrinho" href="carrinho.php">Ver meu carrinho <svg viewBox="0 0 24 20" width="16" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 10h19M13 2l8 8-8 8"/></svg></a>

        <ul class="beneficios" aria-label="Vantagens">
          <li>
            <span class="beneficios__ico"><svg viewBox="0 0 44 30" width="26" height="19" fill="#ff6a00"><path d="M0 4a3 3 0 013-3h22a3 3 0 013 3v4h8.5c1.2 0 2.3.6 3 1.6L44 16v8a2 2 0 01-2 2h-2.5a5 5 0 01-9.9 0H16.4a5 5 0 01-9.8 0H3a3 3 0 01-3-3z"/></svg></span>
            <span><strong>Frete grátis</strong><small>Na sua primeira compra</small></span>
          </li>
          <li>
            <span class="beneficios__ico"><svg viewBox="0 0 24 28" width="21" height="24"><path d="M12 1l10 3.5v8c0 6-4.5 11-10 13-5.5-2-10-7-10-13v-8z" fill="#ff6a00"/><path d="M7.5 13l3.5 3.5 6-7" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <span><strong>Compra segura</strong><small>Pix, cartão ou boleto</small></span>
          </li>
          <li>
            <span class="beneficios__ico"><svg viewBox="0 0 64 64" width="24" height="24" fill="#ff6a00"><use href="#i-paw"/></svg></span>
            <span><strong>Qualidade PetStore</strong><small>Ingredientes selecionados</small></span>
          </li>
        </ul>
      </section>

      <!-- DESCRIÇÃO COMPLETA -->
      <section class="descricao card" aria-label="Descrição completa">
        <button type="button" class="descricao__topo" id="descToggle" aria-expanded="true" aria-controls="descCorpo">
          <svg viewBox="0 0 64 64" width="30" height="30" fill="#ff6a00"><use href="#i-paw"/></svg>
          <span>Descrição completa</span>
          <svg class="descricao__seta" viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="#ff6a00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l5-5 5 5"/></svg>
        </button>
        <div class="descricao__corpo" id="descCorpo">
          <p>A Ração PetStore Frango, Arroz e Vegetais é formulada com ingredientes selecionados, vitaminas e minerais essenciais para o desenvolvimento e bem-estar do seu filhote de raça pequena. Além de fortalecer o sistema imunológico, contribui para uma pelagem mais bonita e um coração mais saudável.</p>
          <ul class="destaques">
            <li><svg viewBox="0 0 24 24" width="22" height="22"><circle cx="12" cy="12" r="12" fill="#ff6a00"/><path d="M6.5 12.5l3.7 3.7 7.3-7.6" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Ingredientes selecionados de alta qualidade</li>
            <li><svg viewBox="0 0 24 24" width="22" height="22"><circle cx="12" cy="12" r="12" fill="#ff6a00"/><path d="M6.5 12.5l3.7 3.7 7.3-7.6" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Vitaminas e minerais essenciais</li>
            <li><svg viewBox="0 0 24 24" width="22" height="22"><circle cx="12" cy="12" r="12" fill="#ff6a00"/><path d="M6.5 12.5l3.7 3.7 7.3-7.6" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Fortalece o sistema imunológico</li>
            <li><svg viewBox="0 0 24 24" width="22" height="22"><circle cx="12" cy="12" r="12" fill="#ff6a00"/><path d="M6.5 12.5l3.7 3.7 7.3-7.6" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Pelagem mais bonita e coração saudável</li>
            <li><svg viewBox="0 0 24 24" width="22" height="22"><circle cx="12" cy="12" r="12" fill="#ff6a00"/><path d="M6.5 12.5l3.7 3.7 7.3-7.6" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Ideal para filhotes de raças pequenas</li>
          </ul>
        </div>
      </section>

      <!-- VOCÊ TAMBÉM PODE GOSTAR -->
      <section class="relacionados" aria-label="Você também pode gostar">
        <h2 class="relacionados__titulo">Você também pode gostar</h2>
        <div class="relacionados__lista">
          <a class="rel" href="produtoscao.php"><span class="rel__img"><img src="img/racao-caes.png" alt=""></span><span class="rel__nome">PetStore Cães Adultos Frango e Arroz</span><strong class="rel__preco">R$ 109,90</strong></a>
          <a class="rel" href="produtoscao.php"><span class="rel__img"><img src="img/ossinho.png" alt=""></span><span class="rel__nome">Ossinho Mordedor PetStore</span><strong class="rel__preco">R$ 19,90</strong></a>
          <a class="rel" href="produtosgato.php"><span class="rel__img"><img src="img/racao-gatos.png" alt=""></span><span class="rel__nome">PetStore Gatos Adultos Frango e Carne</span><strong class="rel__preco">R$ 29,90</strong></a>
          <a class="rel" href="produtosgato.php"><span class="rel__img"><img src="img/ratinho.png" alt=""></span><span class="rel__nome">Ratinho de Brinquedo Para Gatos</span><strong class="rel__preco">R$ 14,90</strong></a>
        </div>
      </section>

    </div>
  </main>

  <!-- ESTRELA (definição) -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-estrela" viewBox="0 0 20 20"><path d="M10 1.5l2.6 5.5 6 .8-4.4 4.2 1.1 6L10 15.100 4.700 18l1.100-6L1.400 7.800l6-.8z" fill="#ff6a00"/></symbol>
  </svg>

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

  <script src="navzoom.js"></script>
  <script src="compra.js"></script>
</body>
</html>
