<?php /* Barra de navegação compartilhada por todas as páginas. */
$__u = function_exists('usuario_atual') ? usuario_atual() : null;
/* Foto do perfil na barra: busca uma vez por sessão (se o banco ainda não tem a coluna, segue sem foto) */
if ($__u && !array_key_exists('foto', $__u) && function_exists('db')) {
    $__foto = '';
    try {
        $__st = db()->prepare('SELECT foto FROM usuarios WHERE id = ?');
        $__st->execute([$__u['id']]);
        $__foto = (string)$__st->fetchColumn();
    } catch (Throwable $__e) { /* sem foto */ }
    $_SESSION['usuario']['foto'] = $__foto;
    $__u['foto'] = $__foto;
}
?>
<?php $__admin = $__u && ($__u['tipo'] ?? '') === 'admin'; ?>
       <nav>
<?php if ($__admin): /* conta administradora: só o atalho do Painel e o perfil */ ?>
         <a href="admin.php">Painel</a>
<?php else: ?>
         <a href="inicio.php">Ínicio</a>
         <a href="sobrenos.php">Sobre Nós</a>
         <a href="contato.php">Contato</a>
         <a href="carrinho.php" class="header__cart" aria-label="Carrinho"><svg viewBox="0 0 36 30" width="30" height="26" fill="none" stroke="#111" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M1.5 2h5l3 15h18l4-11H9"/><path d="M8 10h24M9 17l1 5h17"/><path d="M14 7v10M20 7v10M26 7v10" stroke-width="2"/><circle cx="12" cy="26" r="2" fill="#111"/><circle cx="26" cy="26" r="2" fill="#111"/></svg><span class="header__badge" id="cartCount">0</span></a>
<?php endif; ?>
<?php if ($__u): $__ini = mb_strtoupper(mb_substr($__u['nome'], 0, 1)); $__prim = explode(' ', trim($__u['nome']))[0]; ?>
         <a href="perfil.php" class="nav-perfil" title="Meu perfil">
<?php if (!empty($__u['foto'])): ?>
           <img src="<?= htmlspecialchars($__u['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="">
<?php else: ?>
           <span class="nav-perfil__ini"><?= htmlspecialchars($__ini, ENT_QUOTES, 'UTF-8') ?></span>
<?php endif; ?>
           <span class="nav-perfil__nome"><?= htmlspecialchars(mb_substr($__prim, 0, 12), ENT_QUOTES, 'UTF-8') ?></span>
         </a>
         <button class="login" type="button" title="<?= htmlspecialchars($__u['nome'], ENT_QUOTES, 'UTF-8') ?>" onclick="window.location.href='logout.php'">
            Sair
        </button>
<?php else: ?>
         <button class="login" type="button" onclick="window.location.href='login.php'">
            Entrar
        </button>
<?php endif; ?>
       </nav>
