<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Revisão do pedido</title>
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

      <h1 class="loja__titulo">Revise e confirme<small>Confira se está tudo certo antes de seguir para o pagamento.</small></h1>

      <div class="layout">
        <div class="layout__principal">

          <div class="rev-grade">
            <section class="painel" aria-label="Seus dados">
              <h2 class="painel__titulo"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#ff6a00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg> Seus dados <a class="editar" href="checkout.php">Editar</a></h2>
              <div class="rev-bloco" id="revCliente"></div>
            </section>
            <section class="painel" aria-label="Endereço de entrega">
              <h2 class="painel__titulo"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#ff6a00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg> Entrega <a class="editar" href="checkout.php">Editar</a></h2>
              <div class="rev-bloco" id="revEndereco"></div>
            </section>
          </div>

          <section class="painel" aria-label="Prazo de entrega">
            <h2 class="painel__titulo"><svg viewBox="0 0 32 24" width="28" height="22" fill="#ff6a00"><path d="M1 3h19v14H1z"/><path d="M22 8h5l4 5v4h-9z"/><circle cx="8" cy="19" r="3" stroke="#fff" stroke-width="1.5"/><circle cx="26" cy="19" r="3" stroke="#fff" stroke-width="1.5"/></svg> Prazo de entrega</h2>
            <div class="rev-bloco" id="revEntrega"></div>
          </section>

          <section class="painel" aria-label="Itens do pedido">
            <h2 class="painel__titulo"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#ff6a00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 7h14l-1 14H6z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg> Itens do pedido <a class="editar" href="compra.php">Alterar</a></h2>
            <div id="revItens"></div>
          </section>

          <section class="painel" aria-label="Forma de pagamento">
            <h2 class="painel__titulo"><svg viewBox="0 0 24 28" width="24" height="28"><path d="M12 1l10 3.5v8c0 6-4.5 11-10 13-5.5-2-10-7-10-13v-8z" fill="#ff6a00"/><path d="M7.5 13l3.5 3.5 6-7" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg> Forma de pagamento</h2>
            <label class="pag">
              <input type="radio" name="pagamento" value="pix">
              <span class="pag__radio"></span><svg class="pag__icone" viewBox="0 0 512 512" width="38" height="38"><path fill="#32BCAD" d="M242.4 292.5C247.8 287.1 257.1 287.1 262.5 292.5L339.5 369.5C353.7 383.7 372.6 391.5 392.6 391.5H407.7L310.6 488.6C280.3 518.1 231.1 518.1 200.8 488.6L103.3 391.2H112.6C132.6 391.2 151.5 383.4 165.7 369.2L242.4 292.5zM262.5 218.9C256.1 224.4 247.9 224.4 242.4 218.9L165.7 142.2C151.5 127.9 132.6 120.2 112.6 120.2H103.3L200.7 22.8C231.1-7.6 280.3-7.6 310.6 22.8L407.8 119.9H392.6C372.6 119.9 353.7 127.7 339.5 141.9L262.5 218.9zM112.6 142.7C126.4 142.7 139.1 148.3 149.7 158.1L226.4 234.8C233.6 241.1 243 245.6 252.5 245.6C261.9 245.6 271.3 241.1 278.5 234.8L355.5 157.8C365.3 148.1 378.8 142.5 392.6 142.5H430.3L488.6 200.8C518.9 231.1 518.9 280.3 488.6 310.6L430.3 368.9H392.6C378.8 368.9 365.3 363.3 355.5 353.7L278.5 276.7C264.6 262.8 240.2 262.8 226.4 276.7L149.7 353.4C139.1 363.2 126.4 368.8 112.6 368.8H80.8L22.8 310.6C-7.6 280.3-7.6 231.1 22.8 200.8L80.8 142.7H112.6z"/></svg>
              <span class="pag__texto"><strong>Pix</strong><small>Aprovação imediata</small></span>
            </label>
            <label class="pag">
              <input type="radio" name="pagamento" value="credito">
              <span class="pag__radio"></span><svg class="pag__icone" viewBox="0 0 40 40" width="38" height="38"><rect x="3" y="8" width="34" height="24" rx="4" fill="#3b4652"/><rect x="3" y="14" width="34" height="5" fill="#fff"/><rect x="8" y="24" width="10" height="3" rx="1" fill="#fff"/></svg>
              <span class="pag__texto"><strong>Cartão de crédito</strong><small>Em até 12x</small></span>
            </label>
            <label class="pag">
              <input type="radio" name="pagamento" value="boleto">
              <span class="pag__radio"></span><svg class="pag__icone" viewBox="0 0 40 40" width="38" height="38"><g fill="#3b4652"><rect x="4" y="7" width="3" height="26"/><rect x="9" y="7" width="2" height="26"/><rect x="13" y="7" width="4" height="26"/><rect x="19" y="7" width="2" height="26"/><rect x="23" y="7" width="3" height="26"/><rect x="28" y="7" width="2" height="26"/><rect x="32" y="7" width="4" height="26"/></g></svg>
              <span class="pag__texto"><strong>Boleto</strong><small>Até 3 dias úteis</small></span>
            </label>
          </section>

          <div class="confirma-linha">
            <label class="check"><input type="checkbox" id="confirmaDados"> Confirmo que os dados acima estão corretos.</label>
            <p class="confirma-erro" id="erroConfirma" role="alert"></p>
          </div>

          <button type="button" class="btn-primario" id="btnConfirmar"><svg viewBox="0 0 24 24" width="20" height="20" fill="#fff"><path d="M7 10V8a5 5 0 0 1 10 0v2h1.5A1.5 1.5 0 0 1 20 11.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 20.5v-9A1.5 1.5 0 0 1 5.5 10zm2 0h6V8a3 3 0 0 0-6 0z"/></svg> Confirmar e ir para o pagamento</button>
          <a class="link-voltar" href="checkout.php">← Voltar e editar dados</a>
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
  <script src="revisao.js"></script>
</body>
</html>
