<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Pagamento com boleto</title>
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

      <h1 class="loja__titulo">Pagamento com boleto<small>O pedido é liberado após a compensação, em até 3 dias úteis.</small></h1>

      <div class="layout">
        <div class="layout__principal">
          <section class="painel" aria-label="Boleto bancário">
            <h2 class="painel__titulo"><svg viewBox="0 0 40 40" width="30" height="30"><g fill="#3b4652"><rect x="4" y="7" width="3" height="26"/><rect x="9" y="7" width="2" height="26"/><rect x="13" y="7" width="4" height="26"/><rect x="19" y="7" width="2" height="26"/><rect x="23" y="7" width="3" height="26"/><rect x="28" y="7" width="2" height="26"/><rect x="32" y="7" width="4" height="26"/></g></svg> Seu boleto</h2>

            <div class="boleto-destaque">
              <div>Valor<strong class="laranja" id="bolValor">R$ 0,00</strong></div>
              <div>Vencimento<strong id="bolVencDestaque">--/--/----</strong></div>
            </div>

            <div class="boleto-folha">
              <div class="boleto-folha__topo">
                <img src="img/logo.png" alt="PetStore">
                <span>999-9</span>
                <div class="boleto-linha-dig" id="bolLinha"></div>
              </div>
              <div class="boleto-campos">
                <div class="boleto-campo boleto-campo--2"><small>Beneficiário</small><span>PetStore Produtos para Pets</span></div>
                <div class="boleto-campo"><small>Vencimento</small><span id="bolVenc"></span></div>
                <div class="boleto-campo"><small>Valor do documento</small><span id="bolValor2"></span></div>
                <div class="boleto-campo"><small>Nº do pedido</small><span id="bolNumero"></span></div>
                <div class="boleto-campo"><small>Data do documento</small><span id="bolEmissao"></span></div>
                <div class="boleto-campo boleto-campo--2"><small>Espécie</small><span>R$ — Boleto de compra online</span></div>
                <div class="boleto-campo boleto-campo--4"><small>Pagador</small><div id="bolPagador"></div></div>
              </div>
              <div class="boleto-barras" id="bolBarras"></div>
            </div>

            <div class="codigo-boleto">
              <label>Linha digitável</label>
              <div class="codigo-boleto__linha">
                <code id="bolLinha2"></code>
                <button type="button" class="btn-secundario" id="btnCopiarBoleto">Copiar código</button>
              </div>
            </div>

            <div class="boleto-acoes">
              <button type="button" class="btn-secundario" id="btnImprimirBoleto">Imprimir boleto</button>
            </div>
          </section>

          <p class="aviso-demo">Ambiente de demonstração: este boleto é ilustrativo e não pode ser pago em nenhum banco. Ao clicar em “Concluir pedido”, o pedido é registrado como aguardando pagamento.</p>

          <button type="button" class="btn-primario" id="btnConcluirBoleto">Concluir pedido</button>
          <a class="link-voltar" href="revisao.php">← Escolher outra forma de pagamento</a>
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
  <script src="boleto.js"></script>
</body>
</html>
