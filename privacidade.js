// Política de Privacidade: abre ao clicar no link, fecha no X, fora da caixa ou com Esc
(function () {
  var overlay = document.getElementById('privOverlay');
  var link = document.querySelector('.termos__link');
  if (!overlay || !link) return;
  var fechar = overlay.querySelector('.priv-close');
  var modal = overlay.querySelector('.priv-modal');
  var ultimoFoco = null;

  function abrir(e) {
    e.preventDefault();
    ultimoFoco = document.activeElement;
    overlay.hidden = false;
    modal.scrollTop = 0;
    fechar.focus();
  }
  function fecharModal() {
    overlay.hidden = true;
    if (ultimoFoco && ultimoFoco.focus) ultimoFoco.focus();
  }

  link.addEventListener('click', abrir);
  fechar.addEventListener('click', fecharModal);
  overlay.addEventListener('click', function (e) { if (e.target === overlay) fecharModal(); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !overlay.hidden) fecharModal();
  });
})();
