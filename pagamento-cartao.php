<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Pagamento com cartão</title>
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

      <h1 class="loja__titulo">Pagamento com cartão de crédito<small>Parcele em até 12x. Até 3x sem juros.</small></h1>

      <div class="layout">
        <form class="layout__principal" id="formCartao" novalidate>
          <section class="painel" aria-label="Dados do cartão">
            <h2 class="painel__titulo"><svg viewBox="0 0 40 40" width="30" height="30"><rect x="3" y="8" width="34" height="24" rx="4" fill="#3b4652"/><rect x="3" y="14" width="34" height="5" fill="#fff"/><rect x="8" y="24" width="10" height="3" rx="1" fill="#fff"/></svg> Dados do cartão</h2>

            <div class="cartao-grade">
              <div class="cartao-visual" id="cartaoVisual" aria-hidden="true">
                <div class="cartao-visual__giro">
                  <div class="cartao-face">
                    <div class="cartao-topo"><div class="cartao-chip"></div><span id="prevBandeira"></span></div>
                    <div class="cartao-numero" id="prevNumero">•••• •••• •••• ••••</div>
                    <div class="cartao-base">
                      <div><small>TITULAR</small><span id="prevNome">NOME DO TITULAR</span></div>
                      <div><small>VALIDADE</small><span id="prevValidade">MM/AA</span></div>
                    </div>
                  </div>
                  <div class="cartao-face cartao-face--verso">
                    <div class="cartao-tarja"></div>
                    <div class="cartao-assinatura" id="prevCvv">•••</div>
                    <div></div>
                  </div>
                </div>
              </div>

              <div class="campos">
                <div class="campo">
                  <label for="cartaoNumero">Número do cartão</label>
                  <input type="text" id="cartaoNumero" inputmode="numeric" autocomplete="cc-number" placeholder="0000 0000 0000 0000">
                  <span class="campo__erro"></span>
                </div>
                <div class="campo">
                  <label for="cartaoNome">Nome impresso no cartão</label>
                  <input type="text" id="cartaoNome" autocomplete="cc-name">
                  <span class="campo__erro"></span>
                </div>
                <div class="campo campo--3">
                  <label for="cartaoValidade">Validade</label>
                  <input type="text" id="cartaoValidade" inputmode="numeric" autocomplete="cc-exp" placeholder="MM/AA">
                  <span class="campo__erro"></span>
                </div>
                <div class="campo campo--3">
                  <label for="cartaoCvv">CVV</label>
                  <input type="text" id="cartaoCvv" inputmode="numeric" autocomplete="cc-csc" placeholder="000">
                  <span class="campo__erro"></span>
                </div>
                <div class="campo campo--3">
                  <label for="cartaoCpf">CPF do titular</label>
                  <input type="text" id="cartaoCpf" inputmode="numeric" placeholder="000.000.000-00">
                  <span class="campo__erro"></span>
                </div>
                <div class="campo">
                  <label for="parcelas">Parcelas</label>
                  <select id="parcelas"></select>
                </div>
              </div>
            </div>

            <p class="seguro">
              <svg viewBox="0 0 24 24" width="18" height="18"><path d="M12 2l9 3v7c0 5-4 9-9 10-5-1-9-5-9-10V5z" fill="#3b4652"/><path d="M8 12l3 3 5-6" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              Pagamento seguro. Guardamos apenas os 4 últimos dígitos do cartão.
            </p>
          </section>

          <p class="aviso-demo">Ambiente de demonstração: nenhum valor é cobrado e os dados do cartão não saem do seu navegador. Parcelas acima de 3x usam juros de 1,99% ao mês (valor de exemplo).</p>

          <button type="submit" class="btn-primario" id="btnPagar"><svg viewBox="0 0 24 24" width="20" height="20" fill="#fff"><path d="M7 10V8a5 5 0 0 1 10 0v2h1.5A1.5 1.5 0 0 1 20 11.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 20.5v-9A1.5 1.5 0 0 1 5.5 10zm2 0h6V8a3 3 0 0 0-6 0z"/></svg> <span id="btnPagarTxt">Pagar</span>&nbsp;<strong id="btnPagarValor"></strong></button>
          <a class="link-voltar" href="revisao.php">← Escolher outra forma de pagamento</a>
        </form>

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
  <script src="cartao.js"></script>
</body>
</html>
