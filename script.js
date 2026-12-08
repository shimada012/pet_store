// Ajusta o site (desenhado em 1440px) à largura da janela, sem ampliar acima de 1x
(function () {
  function ajustar() {
    var w = document.documentElement.clientWidth;
    var escala = Math.min(w / 1440, 1);
    document.body.style.zoom = escala;
  }
  ajustar();
  window.addEventListener('resize', ajustar);
})();

// Clube PetStore: validação do e-mail
(function () {
  var form = document.getElementById('clubeForm');
  var input = document.getElementById('clubeEmail');
  var msg = document.getElementById('clubeMsg');
  var ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var valor = input.value.trim();
    if (!ok.test(valor)) {
      msg.textContent = 'Digite um e-mail válido.';
      msg.classList.add('is-error');
      input.focus();
      return;
    }
    fetch('api/clube.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email: valor })
    })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return r.ok && d.ok; }); })
      .then(function (ok) {
        if (ok) {
          msg.textContent = 'Cadastro realizado! Você receberá nossas novidades.';
          msg.classList.remove('is-error');
          form.reset();
        } else {
          msg.textContent = 'Não foi possível cadastrar agora. Tente novamente.';
          msg.classList.add('is-error');
        }
      })
      .catch(function () {
        msg.textContent = 'Não foi possível cadastrar agora. Tente novamente.';
        msg.classList.add('is-error');
      });
  });
})();
