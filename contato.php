<?php
require_once __DIR__ . '/config.php';
sessao_iniciar();
$usuario = usuario_atual();
$emailLogado = $usuario['email'] ?? '';
$nomeLogado = $usuario['nome'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
  <title>PetStore - Contato</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Inter:wght@400;500&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="contato.css?v=2">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px" alt="PetStore"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <main class="contato">
    <section class="contato__form">
      <h1>Entre em contato</h1>
      <p class="contato__sub">Alguma pergunta ou observação sobre nossa empresa?</p>

      <form id="contatoForm" novalidate>
        <div class="campo">
          <label for="cNome">Nome</label>
          <input id="cNome" name="nome" type="text" maxlength="100" placeholder="Insira seu nome" autocomplete="name" value="<?= htmlspecialchars($nomeLogado, ENT_QUOTES, 'UTF-8') ?>">
          <span class="erro" id="erroNome"></span>
        </div>

        <div class="campo">
          <label for="cEmail">E-mail</label>
          <input id="cEmail" name="email" type="email" maxlength="150" placeholder="Ex: exemplo@email.com" autocomplete="email" value="<?= htmlspecialchars($emailLogado, ENT_QUOTES, 'UTF-8') ?>">
          <span class="erro" id="erroEmail"></span>
        </div>

        <div class="campo">
          <label for="cAssunto">Assunto</label>
          <input id="cAssunto" name="assunto" type="text" maxlength="150" placeholder="Descreva sua solicitação" autocomplete="off">
          <span class="erro" id="erroAssunto"></span>
        </div>

        <div class="campo campo--ultimo">
          <label for="cMensagem">Mensagem</label>
          <textarea id="cMensagem" name="mensagem" maxlength="3000" placeholder="Escreva sua mensagem"></textarea>
          <span class="erro" id="erroMensagem"></span>
        </div>

        <!-- Campo-armadilha contra robôs: deve ficar vazio -->
        <div class="armadilha" aria-hidden="true">
          <label for="cSite">Não preencha este campo</label>
          <input id="cSite" name="site" type="text" tabindex="-1" autocomplete="off">
        </div>

        <p class="contato__status" id="contatoStatus" role="status" aria-live="polite"></p>

        <button type="submit" class="contato__btn" id="contatoBtn">Enviar mensagem</button>
      </form>
    </section>

    <div class="contato__img">
      <img src="img/contato-pets.png" alt="Um gato e um cachorro lado a lado">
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
  <script src="contato.js"></script>
</body>
</html>
