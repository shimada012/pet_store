<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Carrinho</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="checkout.css">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
  <link rel="stylesheet" href="carrinho.css">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <main class="loja">
    <svg class="deco deco--pata2" viewBox="0 0 64 64" aria-hidden="true"><ellipse cx="32" cy="42" rx="14" ry="11"/><ellipse cx="14" cy="28" rx="6" ry="8"/><ellipse cx="26" cy="16" rx="6" ry="8.5"/><ellipse cx="38" cy="16" rx="6" ry="8.5"/><ellipse cx="50" cy="28" rx="6" ry="8"/></svg>

    <div class="loja__wrap">
      <h1 class="loja__titulo">Meu carrinho<small id="cartSub">Confira os itens antes de finalizar a compra.</small></h1>

      <div class="painel cart-vazio" id="cartVazio" hidden>
        <svg viewBox="0 0 36 30" width="90" height="75" fill="none" stroke="#ff6a00" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.5 2h5l3 15h18l4-11H9"/><path d="M8 10h24M9 17l1 5h17"/><circle cx="12" cy="26" r="2" fill="#ff6a00"/><circle cx="26" cy="26" r="2" fill="#ff6a00"/></svg>
        <h2>Seu carrinho está vazio</h2>
        <p>Que tal escolher algo especial para o seu pet?</p>
        <div class="cart-vazio__links">
          <a class="btn-secundario" href="produtoscao.php">Produtos para cães</a>
          <a class="btn-secundario" href="produtosgato.php">Produtos para gatos</a>
        </div>
      </div>

      <div class="layout" id="cartLayout" hidden>
        <div class="layout__principal">
          <section class="painel" aria-label="Itens do carrinho">
            <h2 class="painel__titulo">Itens do carrinho
              <button type="button" class="editar" id="btnLimpar">Remover todos</button>
            </h2>
            <div id="cartItens"></div>
          </section>
          <a class="link-voltar" href="produtoscao.php">← Continuar comprando</a>
        </div>
        <div class="layout__lateral" id="resumoPedido"></div>
      </div>
    </div>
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

  <script src="navzoom.js"></script>
  <script src="loja.js"></script>
  <script src="carrinho.js"></script>
</body>
</html>
