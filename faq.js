// Mesma escala da Página Inicial (site desenhado em 1440px, ampliação máx. 1.2x)
(function () {
  function ajustar() {
    var w = document.documentElement.clientWidth;
    document.body.style.zoom = Math.min(w / 1440, 1.2);
  }
  ajustar();
  window.addEventListener('resize', ajustar);
})();

// Acordeão: abre uma pergunta por vez
(function () {
  var itens = document.querySelectorAll('.faq__item');

  function alternar(item, abrir) {
    var btn = item.querySelector('.faq__pergunta');
    item.classList.toggle('is-open', abrir);
    btn.setAttribute('aria-expanded', abrir ? 'true' : 'false');
  }

  itens.forEach(function (item) {
    item.querySelector('.faq__pergunta').addEventListener('click', function () {
      var abrir = !item.classList.contains('is-open');
      itens.forEach(function (outro) { if (outro !== item) alternar(outro, false); });
      alternar(item, abrir);
    });
  });
})();
