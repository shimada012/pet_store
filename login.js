// Validação do formulário
(function () {
  var form = document.getElementById('loginForm');
  var email = document.getElementById('email');
  var senha = document.getElementById('senha');
  var termos = document.getElementById('termos');
  var erroEmail = document.getElementById('erroEmail');
  var erroSenha = document.getElementById('erroSenha');
  var erroTermos = document.getElementById('erroTermos');
  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var proximo = new URLSearchParams(window.location.search).get('next') || '';
  var reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  function marcar(input, span, msg) {
    span.textContent = msg;
    input.classList.toggle('is-invalid', !!msg);
  }

  email.addEventListener('input', function () { marcar(email, erroEmail, ''); });
  senha.addEventListener('input', function () { marcar(senha, erroSenha, ''); });
  termos.addEventListener('change', function () { erroTermos.textContent = ''; });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var valido = true;

    if (!reEmail.test(email.value.trim())) {
      marcar(email, erroEmail, 'Digite um e-mail válido.'); valido = false;
    }
    if (senha.value.length < 6) {
      marcar(senha, erroSenha, 'A senha deve ter pelo menos 6 caracteres.'); valido = false;
    }
    if (!termos.checked) {
      erroTermos.textContent = 'Você precisa concordar com a Política de Privacidade.'; valido = false;
    }
    if (!valido) return;

    var botao = form.querySelector('.btn-login');
    var rotulo = botao.textContent;
    botao.disabled = true;
    botao.textContent = 'Entrando…';

    fetch('api/login.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify({ email: email.value.trim(), senha: senha.value, next: proximo })
    })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok && d.ok, d: d }; }); })
      .then(function (res) {
        if (res.ok) { window.location.href = res.d.redirect || 'inicio.php'; return; }
        marcar(senha, erroSenha, res.d.erro || 'Não foi possível entrar. Tente novamente.');
        botao.disabled = false;
        botao.textContent = rotulo;
      })
      .catch(function () {
        marcar(senha, erroSenha, 'Não foi possível falar com o servidor.');
        botao.disabled = false;
        botao.textContent = rotulo;
      });
  });

  document.querySelectorAll('.btn-social').forEach(function (b) {
    b.addEventListener('click', function () {
      alert('Login com ' + b.dataset.provedor + ' ainda não está disponível.');
    });
  });
})();
