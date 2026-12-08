<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Pedido confirmado</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="checkout.css">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <main class="loja">
    <svg class="deco deco--pata1" viewBox="0 0 64 64" aria-hidden="true"><ellipse cx="32" cy="42" rx="14" ry="11"/><ellipse cx="14" cy="28" rx="6" ry="8"/><ellipse cx="26" cy="16" rx="6" ry="8.5"/><ellipse cx="38" cy="16" rx="6" ry="8.5"/><ellipse cx="50" cy="28" rx="6" ry="8"/></svg>
    <svg class="deco deco--pata2" viewBox="0 0 64 64" aria-hidden="true"><ellipse cx="32" cy="42" rx="14" ry="11"/><ellipse cx="14" cy="28" rx="6" ry="8"/><ellipse cx="26" cy="16" rx="6" ry="8.5"/><ellipse cx="38" cy="16" rx="6" ry="8.5"/><ellipse cx="50" cy="28" rx="6" ry="8"/></svg>
    <svg class="deco deco--onda" viewBox="0 0 300 160" preserveAspectRatio="none" aria-hidden="true"><path d="M300 0 C 230 10, 215 70, 150 120 C 110 150, 50 158, 0 160 L300 160 Z" fill="#ff6a00"/><path d="M300 38 C 245 52, 232 92, 180 130 C 150 150, 110 158, 60 160" fill="none" stroke="#fff" stroke-width="3" opacity=".85"/></svg>

    <div class="loja__wrap">
      <ol id="etapas"></ol>

      <div class="conf-topo">
        <svg class="conf-icone" viewBox="0 0 84 84" aria-hidden="true"><circle cx="42" cy="42" r="40" fill="#e6f5e8"/><circle cx="42" cy="42" r="30" fill="#2e9a3e"/><path d="M29 43l9 9 18-19" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h1 id="confTitulo"></h1>
        <p id="confSub"></p>
        <p>Enviamos os detalhes para <strong id="confEmail"></strong>.</p>
      </div>

      <div class="conf-pedido">
        <div>Número do pedido<strong id="confNumero"></strong></div>
        <div>Status<strong><span class="status-selo" id="confStatus"></span></strong></div>
        <div>Total<strong id="confTotal"></strong></div>
      </div>

      <div class="conf-grade">
        <section class="painel" aria-label="Itens do pedido">
          <h2 class="painel__titulo"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#ff6a00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 7h14l-1 14H6z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg> Itens do pedido</h2>
          <div id="confItens"></div>
          <div class="conf-totais">
            <div class="resumo__linha"><span>Subtotal</span><strong id="confSubtotal"></strong></div>
            <div class="resumo__linha"><span>Frete</span><strong class="verde">Grátis</strong></div>
            <div class="resumo__linha" id="confJurosLinha" hidden><span>Juros</span><strong id="confJuros"></strong></div>
          </div>
        </section>

        <div class="rev-grade">
          <section class="painel" aria-label="Entrega">
            <h2 class="painel__titulo"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#ff6a00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg> Entrega</h2>
            <div class="rev-bloco" id="confEndereco"></div>
            <div class="rev-bloco" style="margin-top:12px"><span id="confPrevisao"></span></div>
          </section>
          <section class="painel" aria-label="Pagamento">
            <h2 class="painel__titulo"><svg viewBox="0 0 24 28" width="24" height="28"><path d="M12 1l10 3.5v8c0 6-4.5 11-10 13-5.5-2-10-7-10-13v-8z" fill="#ff6a00"/><path d="M7.5 13l3.5 3.5 6-7" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg> Pagamento</h2>
            <div class="rev-bloco" id="confPagamento"></div>
            <div class="rev-bloco" style="margin-top:12px" id="confCliente"></div>
          </section>
        </div>

        <div class="conf-acoes">
          <a class="btn-primario" href="produtoscao.php">Continuar comprando</a>
          <button type="button" class="btn-secundario" id="btnImprimirPedido">Imprimir pedido</button>
        </div>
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
  <script src="confirmado.js"></script>
</body>
</html>
