<?php
require_once __DIR__ . '/config.php';
sessao_iniciar();
/* Cliente logado: nome, e-mail (e telefone, se já salvo no perfil) vêm preenchidos. CPF fica vazio. */
$__cliente = null;
if ($__su = usuario_atual()) {
    $__cliente = ['nome' => (string)$__su['nome'], 'email' => (string)($__su['email'] ?? ''), 'tel' => ''];
    try {
        $__st = db()->prepare('SELECT nome, email, telefone FROM usuarios WHERE id = ? AND ativo = 1');
        $__st->execute([$__su['id']]);
        if ($__r = $__st->fetch()) {
            $__cliente = ['nome' => (string)$__r['nome'], 'email' => (string)$__r['email'], 'tel' => (string)($__r['telefone'] ?? '')];
        }
    } catch (Throwable $__e) { /* sem banco/coluna: usa os dados da sessão */ }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Dados da compra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="checkout.css?v=2">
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

      <h1 class="loja__titulo">Dados para a entrega<small>Preencha seus dados e o endereço onde vamos entregar o pedido.</small></h1>

      <div class="layout">
        <form id="formCheckout" class="layout__principal" novalidate>

          <section class="painel" aria-label="Dados pessoais">
            <h2 class="painel__titulo"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#ff6a00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg> Dados pessoais</h2>
            <?php if ($__cliente): ?><p class="painel__aviso">Preenchemos seu nome e e-mail com os dados da sua conta. Falta só o CPF e o telefone.</p><?php endif; ?>
            <div class="campos">
              <div class="campo">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" autocomplete="name" placeholder="Como está no seu documento">
                <span class="campo__erro"></span>
              </div>
              <div class="campo campo--3">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" inputmode="numeric" autocomplete="off" placeholder="000.000.000-00">
                <span class="campo__erro"></span>
              </div>
              <div class="campo campo--3">
                <label for="tel">Telefone / WhatsApp</label>
                <input type="tel" id="tel" inputmode="tel" autocomplete="tel" placeholder="(00) 00000-0000">
                <span class="campo__erro"></span>
              </div>
              <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" id="email" autocomplete="email" placeholder="voce@email.com">
                <span class="campo__erro"></span>
              </div>
            </div>
          </section>

          <section class="painel" aria-label="Endereço de entrega">
            <h2 class="painel__titulo"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#ff6a00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg> Endereço de entrega</h2>
            <div class="campos">
              <div class="campo campo--2">
                <label for="cep">CEP</label>
                <input type="text" id="cep" inputmode="numeric" autocomplete="postal-code" placeholder="00000-000">
                <span class="campo__dica" id="statusCep"></span>
                <span class="campo__erro"></span>
              </div>
              <div class="campo campo--4">
                <label for="rua">Rua / Avenida</label>
                <input type="text" id="rua" autocomplete="address-line1">
                <span class="campo__erro"></span>
              </div>
              <div class="campo campo--2">
                <label for="numero">Número</label>
                <input type="text" id="numero" inputmode="numeric">
                <label class="check"><input type="checkbox" id="semNumero"> Sem número</label>
                <span class="campo__erro"></span>
              </div>
              <div class="campo campo--4">
                <label for="comp">Complemento <span style="font-weight:400;color:#9aa3ac">(opcional)</span></label>
                <input type="text" id="comp" autocomplete="address-line2" placeholder="Apto, bloco, referência…">
                <span class="campo__erro"></span>
              </div>
              <div class="campo campo--2">
                <label for="bairro">Bairro</label>
                <input type="text" id="bairro">
                <span class="campo__erro"></span>
              </div>
              <div class="campo campo--3">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" autocomplete="address-level2">
                <span class="campo__erro"></span>
              </div>
              <div class="campo campo--1" style="grid-column: span 1">
                <label for="uf">Estado</label>
                <select id="uf" autocomplete="address-level1"><option value="">UF</option><option value="AC">AC</option><option value="AL">AL</option><option value="AP">AP</option><option value="AM">AM</option><option value="BA">BA</option><option value="CE">CE</option><option value="DF">DF</option><option value="ES">ES</option><option value="GO">GO</option><option value="MA">MA</option><option value="MT">MT</option><option value="MS">MS</option><option value="MG">MG</option><option value="PA">PA</option><option value="PB">PB</option><option value="PR">PR</option><option value="PE">PE</option><option value="PI">PI</option><option value="RJ">RJ</option><option value="RN">RN</option><option value="RS">RS</option><option value="RO">RO</option><option value="RR">RR</option><option value="SC">SC</option><option value="SP">SP</option><option value="SE">SE</option><option value="TO">TO</option></select>
                <span class="campo__erro"></span>
              </div>
            </div>
          </section>

          <button type="submit" class="btn-primario">Continuar para a revisão</button>
          <a class="link-voltar" href="carrinho.php">← Voltar ao carrinho</a>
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
  <script>window.PS_CLIENTE = <?= json_encode($__cliente, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
  <script src="checkout.js"></script>
</body>
</html>
