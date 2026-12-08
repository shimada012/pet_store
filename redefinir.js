/* Telas "Redefinir senha" (redefinir.php) e "Criar nova senha" (nova-senha.php) */
(function () {
  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var status = document.getElementById('redefStatus');
  var botao = document.getElementById('redefBtn');

  function aviso(msg, tipo) {
    if (!status) return;
    status.textContent = msg;
    status.className = 'redef__status' + (tipo ? ' is-' + tipo : '');
  }
  function marcar(input, span, msg) {
    span.textContent = msg;
    input.classList.toggle('is-invalid', !!msg);
  }
  function enviar(corpo, aoTerminar) {
    var rotulo = botao.textContent;
    botao.disabled = true;
    botao.textContent = 'Enviando…';
    fetch('api/redefinir.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify(corpo)
    })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok && d.ok, d: d }; }); })
      .then(function (res) { aoTerminar(res.ok, res.d); })
      .catch(function () { aoTerminar(false, { erro: 'Não foi possível falar com o servidor.' }); })
      .then(function () { botao.disabled = false; botao.textContent = rotulo; });
  }

  /* ---- Passo 1: pedir o link por e-mail ---- */
  var f1 = document.getElementById('redefinirForm');
  if (f1) {
    var email = document.getElementById('email');
    var erroEmail = document.getElementById('erroEmail');
    email.addEventListener('input', function () { marcar(email, erroEmail, ''); aviso(''); });

    f1.addEventListener('submit', function (e) {
      e.preventDefault();
      aviso('');
      if (!reEmail.test(email.value.trim())) { marcar(email, erroEmail, 'Digite um e-mail válido.'); return; }
      enviar({ acao: 'solicitar', email: email.value.trim() }, function (ok, d) {
        if (ok) { aviso(d.mensagem || 'Enviamos um link para o seu e-mail.', 'ok'); }
        else { aviso(d.erro || 'Não foi possível enviar. Tente novamente.', 'erro'); }
      });
    });
  }

  /* ---- Passo 2: criar a nova senha (página aberta pelo link do e-mail) ---- */
  var f2 = document.getElementById('novaSenhaForm');
  if (f2) {
    var s1 = document.getElementById('senha'), s2 = document.getElementById('senha2');
    var e1 = document.getElementById('erroSenha'), e2 = document.getElementById('erroSenha2');
    s1.addEventListener('input', function () { marcar(s1, e1, ''); aviso(''); });
    s2.addEventListener('input', function () { marcar(s2, e2, ''); aviso(''); });

    f2.addEventListener('submit', function (e) {
      e.preventDefault();
      aviso('');
      var valido = true;
      if (s1.value.length < 6) { marcar(s1, e1, 'A senha deve ter pelo menos 6 caracteres.'); valido = false; }
      if (s2.value !== s1.value) { marcar(s2, e2, 'As senhas não são iguais.'); valido = false; }
      if (!valido) return;

      enviar({ acao: 'confirmar', token: document.getElementById('token').value, senha: s1.value }, function (ok, d) {
        if (ok) {
          aviso('Senha alterada! Redirecionando para o login…', 'ok');
          botao.disabled = true;
          setTimeout(function () { window.location.href = d.redirect || 'login.php'; }, 1500);
        } else {
          aviso(d.erro || 'Não foi possível salvar. Tente novamente.', 'erro');
        }
      });
    });
  }
})();
