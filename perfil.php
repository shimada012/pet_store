<?php
require_once __DIR__ . '/config.php';
sessao_iniciar();
if (!usuario_atual()) { header('Location: login.php?next=perfil.php'); exit; }

$h = fn($t) => htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8');
$u = null; $pedidos = []; $erroBanco = '';
try {
    $st = db()->prepare('SELECT * FROM usuarios WHERE id = ? AND ativo = 1');
    $st->execute([usuario_atual()['id']]);
    $u = $st->fetch();
    if (!$u) { header('Location: logout.php'); exit; }
    if (!array_key_exists('foto', $u)) {
        $erroBanco = 'O banco ainda não tem os campos do perfil. Execute o arquivo database/atualizacao_v17.sql no phpMyAdmin e recarregue esta página.';
    }
    $st = db()->prepare('SELECT numero, total, pagamento_status, criado_em FROM pedidos WHERE usuario_id = ? ORDER BY id DESC LIMIT 5');
    $st->execute([$u['id']]);
    $pedidos = $st->fetchAll();
} catch (Throwable $e) {
    error_log('[PetStore perfil] ' . $e->getMessage());
    if (!$u) $erroBanco = 'Não foi possível conectar ao banco de dados. Confira se o MySQL está ligado.';
}

function fmt_tel(string $d): string {
    if (strlen($d) === 11) return sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 5), substr($d, 7));
    if (strlen($d) === 10) return sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 4), substr($d, 6));
    return $d;
}
$nome   = $u['nome'] ?? '';
$foto   = $u['foto'] ?? '';
$inicial = mb_strtoupper(mb_substr($nome, 0, 1));
$desde  = !empty($u['criado_em']) ? date('d/m/Y', strtotime($u['criado_em'])) : '';
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <meta name="csrf-token" content="<?= $h(csrf_token()) ?>">
  <title>PetStore - Meu perfil</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="perfil.css?v=1">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px" alt="PetStore"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <main class="perfil">
    <div class="perfil__topo">
      <h1>Meu perfil</h1>
      <p>Atualize seus dados, sua foto e a senha da conta.</p>
    </div>

<?php if ($erroBanco): ?>
    <div class="aviso aviso--erro"><?= $h($erroBanco) ?></div>
<?php endif; ?>
<?php if ($u): ?>
    <div class="perfil__grid">

      <!-- Cartão do avatar -->
      <aside class="card card--avatar">
        <div class="avatar" id="avatar">
          <img id="avatarImg" src="<?= $h($foto) ?>" alt="Sua foto" <?= $foto ? '' : 'hidden' ?>>
          <span id="avatarIni" <?= $foto ? 'hidden' : '' ?>><?= $h($inicial) ?></span>
        </div>
        <h2 id="avNome"><?= $h($nome) ?></h2>
        <p class="av__email" id="avEmail"><?= $h($u['email']) ?></p>
        <span class="selo"><?= ($u['tipo'] ?? '') === 'admin' ? 'Administrador' : 'Cliente PetStore' ?></span>
<?php if ($desde): ?>
        <p class="av__desde">Conta criada em <?= $h($desde) ?></p>
<?php endif; ?>

        <div class="arquivo">
          <input type="file" id="fFoto" name="foto" form="formDados" class="arquivo__input" accept="image/png,image/jpeg,image/webp">
          <label for="fFoto" class="arquivo__btn">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
            <span id="fFotoRotulo">Alterar foto</span>
          </label>
          <button type="button" class="link-remover" id="btnRemoverFoto" <?= $foto ? '' : 'hidden' ?>>Remover foto</button>
        </div>
        <small class="dica">PNG, JPG ou WEBP, até 4 MB. Clique em <strong>Salvar alterações</strong> para confirmar.</small>
      </aside>

      <div class="perfil__col">

        <!-- Dados pessoais -->
        <section class="card">
          <h2 class="card__titulo"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.400 3.600-7 8-7s8 2.600 8 7"/></svg>Dados pessoais</h2>
          <form id="formDados" novalidate>
            <input type="hidden" id="removerFoto" name="remover_foto" value="">
            <div class="grid">
              <div class="campo campo--full">
                <label for="pNome">Nome completo</label>
                <input id="pNome" name="nome" maxlength="100" value="<?= $h($nome) ?>" autocomplete="name">
                <span class="erro"></span>
              </div>
              <div class="campo">
                <label for="pTel">Telefone / WhatsApp</label>
                <input id="pTel" name="telefone" inputmode="tel" maxlength="16" placeholder="(12) 99999-9999" value="<?= $h(fmt_tel((string)($u['telefone'] ?? ''))) ?>" autocomplete="tel">
                <span class="erro"></span>
              </div>
              <div class="campo">
                <label for="pPetEsp">Meu pet é</label>
                <select id="pPetEsp" name="pet_especie">
                  <option value="">Prefiro não informar</option>
                  <option value="cao" <?= ($u['pet_especie'] ?? '') === 'cao' ? 'selected' : '' ?>>Cachorro</option>
                  <option value="gato" <?= ($u['pet_especie'] ?? '') === 'gato' ? 'selected' : '' ?>>Gato</option>
                  <option value="outro" <?= ($u['pet_especie'] ?? '') === 'outro' ? 'selected' : '' ?>>Outro</option>
                </select>
              </div>
              <div class="campo campo--full">
                <label for="pPetNome">Nome do seu pet</label>
                <input id="pPetNome" name="pet_nome" maxlength="60" placeholder="Ex.: Thor" value="<?= $h($u['pet_nome'] ?? '') ?>" autocomplete="off">
                <span class="erro"></span>
              </div>
            </div>
            <p class="status" id="statusDados" role="status" aria-live="polite"></p>
            <div class="acoes"><button type="submit" class="btn" id="btnDados">Salvar alterações</button></div>
          </form>
        </section>

        <!-- E-mail e senha -->
        <section class="card">
          <h2 class="card__titulo"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></svg>E-mail e senha</h2>
          <form id="formCred" novalidate>
            <div class="grid">
              <div class="campo campo--full">
                <label for="cEmail">E-mail</label>
                <input id="cEmail" name="email" type="email" maxlength="150" value="<?= $h($u['email']) ?>" autocomplete="email">
                <span class="erro"></span>
              </div>
              <div class="campo">
                <label for="cNova">Nova senha <em>(opcional)</em></label>
                <input id="cNova" name="nova_senha" type="password" maxlength="72" placeholder="Mínimo de 6 caracteres" autocomplete="new-password">
                <span class="erro"></span>
              </div>
              <div class="campo">
                <label for="cNova2">Repita a nova senha</label>
                <input id="cNova2" type="password" maxlength="72" placeholder="Repita a nova senha" autocomplete="new-password">
                <span class="erro"></span>
              </div>
              <div class="campo campo--full">
                <label for="cAtual">Senha atual <em>(obrigatória para alterar e-mail ou senha)</em></label>
                <input id="cAtual" name="senha_atual" type="password" maxlength="200" placeholder="Digite sua senha atual" autocomplete="current-password">
                <span class="erro"></span>
              </div>
            </div>
            <p class="status" id="statusCred" role="status" aria-live="polite"></p>
            <div class="acoes"><button type="submit" class="btn" id="btnCred">Atualizar acesso</button></div>
          </form>
        </section>

        <!-- Pedidos -->
        <section class="card">
          <h2 class="card__titulo"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 7h14l-1 14H6z"/><path d="M9 7a3 3 0 016 0"/></svg>Últimos pedidos</h2>
<?php if ($pedidos): ?>
          <ul class="pedidos">
<?php foreach ($pedidos as $p): ?>
            <li>
              <div><strong>Pedido <?= $h($p['numero']) ?></strong><span><?= $h(date('d/m/Y \à\s H:i', strtotime($p['criado_em']))) ?></span></div>
              <div class="pedidos__dir"><strong>R$ <?= number_format((float)$p['total'], 2, ',', '.') ?></strong>
                <span class="pill pill--<?= $p['pagamento_status'] === 'pago' ? 'ok' : 'aguarda' ?>"><?= $p['pagamento_status'] === 'pago' ? 'Pago' : 'Aguardando pagamento' ?></span></div>
            </li>
<?php endforeach; ?>
          </ul>
<?php else: ?>
          <p class="vazio">Você ainda não fez nenhum pedido. <a href="inicio.php#produtos">Ver produtos</a></p>
<?php endif; ?>
        </section>

      </div>
    </div>
<?php endif; ?>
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
  <script src="perfil.js?v=1"></script>
</body>
</html>
