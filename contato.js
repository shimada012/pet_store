/* Formulário da página Contato */
(function () {
  var form = document.getElementById('contatoForm');
  if (!form) return;

  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var status = document.getElementById('contatoStatus');
  var botao = document.getElementById('contatoBtn');

  var campos = {
    nome:     { el: document.getElementById('cNome'),     erro: document.getElementById('erroNome') },
    email:    { el: document.getElementById('cEmail'),    erro: document.getElementById('erroEmail') },
    assunto:  { el: document.getElementById('cAssunto'),  erro: document.getElementById('erroAssunto') },
    mensagem: { el: document.getElementById('cMensagem'), erro: document.getElementById('erroMensagem') }
  };

  function marcar(c, msg) {
    c.erro.textContent = msg;
    c.el.closest('.campo').classList.toggle('is-invalido', !!msg);
  }
  function aviso(msg, tipo) {
    status.textContent = msg;
    status.className = 'contato__status' + (tipo ? ' is-' + tipo : '');
  }

  Object.keys(campos).forEach(function (k) {
    campos[k].el.addEventListener('input', function () { marcar(campos[k], ''); aviso(''); });
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    aviso('');
    var v = {
      nome: campos.nome.el.value.trim(),
      email: campos.email.el.value.trim(),
      assunto: campos.assunto.el.value.trim(),
      mensagem: campos.mensagem.el.value.trim()
    };
    var valido = true;
    if (v.nome.length < 2)           { marcar(campos.nome, 'Informe seu nome.'); valido = false; }
    if (!reEmail.test(v.email))      { marcar(campos.email, 'Digite um e-mail válido.'); valido = false; }
    if (v.assunto.length < 3)        { marcar(campos.assunto, 'Descreva o assunto.'); valido = false; }
    if (v.mensagem.length < 10)      { marcar(campos.mensagem, 'Escreva pelo menos 10 caracteres.'); valido = false; }
    if (!valido) return;

    var rotulo = botao.textContent;
    botao.disabled = true;
    botao.textContent = 'Enviando…';

    fetch('api/contato.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify({
        nome: v.nome, email: v.email, assunto: v.assunto, mensagem: v.mensagem,
        site: document.getElementById('cSite').value
      })
    })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok && d.ok, d: d }; }); })
      .then(function (res) {
        if (res.ok) {
          form.reset();
          aviso('Mensagem enviada! Responderemos em breve.', 'ok');
        } else {
          aviso(res.d.erro || 'Não foi possível enviar. Tente novamente.', 'erro');
        }
      })
      .catch(function () { aviso('Não foi possível falar com o servidor.', 'erro'); })
      .then(function () { botao.disabled = false; botao.textContent = rotulo; });
  });
})();
