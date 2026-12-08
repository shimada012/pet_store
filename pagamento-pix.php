<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Pagamento com Pix</title>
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

      <h1 class="loja__titulo">Pagamento com Pix<small>Aprovação imediata, 24 horas por dia.</small></h1>

      <div class="layout">
        <div class="layout__principal">
          <section class="painel" aria-label="Pagar com Pix">
            <h2 class="painel__titulo"><svg viewBox="0 0 512 512" width="30" height="30"><path fill="#32BCAD" d="M242.4 292.5C247.8 287.1 257.1 287.1 262.5 292.5L339.5 369.5C353.7 383.7 372.6 391.5 392.6 391.5H407.7L310.6 488.6C280.3 518.1 231.1 518.1 200.8 488.6L103.3 391.2H112.6C132.6 391.2 151.5 383.4 165.7 369.2L242.4 292.5zM262.5 218.9C256.1 224.4 247.9 224.4 242.4 218.9L165.7 142.2C151.5 127.9 132.6 120.2 112.6 120.2H103.3L200.7 22.8C231.1-7.6 280.3-7.6 310.6 22.8L407.8 119.9H392.6C372.6 119.9 353.7 127.7 339.5 141.9L262.5 218.9zM112.6 142.7C126.4 142.7 139.1 148.3 149.7 158.1L226.4 234.8C233.6 241.1 243 245.6 252.5 245.6C261.9 245.6 271.3 241.1 278.5 234.8L355.5 157.8C365.3 148.1 378.8 142.5 392.6 142.5H430.3L488.6 200.8C518.9 231.1 518.9 280.3 488.6 310.6L430.3 368.9H392.6C378.8 368.9 365.3 363.3 355.5 353.7L278.5 276.7C264.6 262.8 240.2 262.8 226.4 276.7L149.7 353.4C139.1 363.2 126.4 368.8 112.6 368.8H80.8L22.8 310.6C-7.6 280.3-7.6 231.1 22.8 200.8L80.8 142.7H112.6z"/></svg> Escaneie o QR Code</h2>

            <div class="pix">
              <div class="pix__qr" id="pixQr" aria-live="polite"></div>

              <div>
                <p class="pix__valor">Valor a pagar<strong id="pixValor">R$ 0,00</strong></p>
                <div class="pix__timer" id="pixTimer">Este código expira em <strong id="pixTempo">30:00</strong></div>

                <ol class="passos">
                  <li>Abra o app do seu banco e escolha pagar com Pix.</li>
                  <li>Aponte a câmera para o QR Code ou use o “copia e cola”.</li>
                  <li>Confira os dados, confirme e volte aqui.</li>
                </ol>
              </div>
            </div>

            <div class="copia">
              <label for="pixCodigo">Pix copia e cola</label>
              <div class="copia__linha">
                <input type="text" id="pixCodigo" readonly>
                <button type="button" class="btn-secundario" id="btnCopiarPix">Copiar código</button>
              </div>
            </div>

            <div class="expirado" id="pixExpirado" hidden>
              <span>O tempo para pagar acabou. Gere um novo código para continuar.</span>
              <button type="button" id="btnNovoPix">Gerar novo código</button>
            </div>
          </section>

          <p class="aviso-demo">Ambiente de demonstração: o QR Code usa uma chave fictícia e o pagamento não é cobrado de verdade. Ao clicar em “Já fiz o pagamento”, o pedido é confirmado para você testar o fluxo.</p>

          <button type="button" class="btn-primario" id="btnPaguei">Já fiz o pagamento</button>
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
  <script src="qrcode.js"></script>
  <script src="loja.js"></script>
  <script src="pix.js"></script>
</body>
</html>
