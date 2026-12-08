/* Meu perfil */
(function () {
  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var $ = function (id) { return document.getElementById(id); };

  var formDados = $('formDados'), formCred = $('formCred');
  if (!formDados) return;

  function aviso(el, msg, tipo) { el.textContent = msg; el.className = 'status' + (tipo ? ' is-' + tipo : ''); }
  function marcar(input, msg) {
    var campo = input.closest('.campo'), erro = campo.querySelector('.erro');
    if (erro) erro.textContent = msg;
    campo.classList.toggle('is-invalido', !!msg);
  }
  function limpar(form) {
    form.querySelectorAll('.campo').forEach(function (c) { c.classList.remove('is-invalido'); var e = c.querySelector('.erro'); if (e) e.textContent = ''; });
  }
  function enviar(fd, botao, status, ok) {
    var rotulo = botao.textContent;
    botao.disabled = true; botao.textContent = 'Salvando…';
    fetch('api/perfil.php', { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-Token': csrf }, body: fd })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok && d.ok, d: d }; }); })
      .then(function (res) {
        if (res.ok) { aviso(status, res.d.mensagem || 'Salvo!', 'ok'); ok(res.d); }
        else aviso(status, res.d.erro || 'Não foi possível salvar. Tente novamente.', 'erro');
      })
      .catch(function () { aviso(status, 'Não foi possível falar com o servidor.', 'erro'); })
      .then(function () { botao.disabled = false; botao.textContent = rotulo; });
  }

  /* ---- Foto: pré-visualização imediata ---- */
  var img = $('avatarImg'), ini = $('avatarIni'), arq = $('fFoto'), remover = $('removerFoto'), btnRem = $('btnRemoverFoto');
  var urlPrev = null, fotoSalva = img.getAttribute('src') || '';

  function mostrarFoto(src) {
    if (src) { img.src = src; img.hidden = false; ini.hidden = true; }
    else { img.removeAttribute('src'); img.hidden = true; ini.hidden = false; }
    btnRem.hidden = !src;
    $('fFotoRotulo').textContent = src ? 'Trocar foto' : 'Alterar foto';
  }
  arq.addEventListener('change', function () {
    var f = arq.files[0];
    if (urlPrev) { URL.revokeObjectURL(urlPrev); urlPrev = null; }
    if (!f) { mostrarFoto(remover.value ? '' : fotoSalva); return; }
    if (!/^image\/(png|jpeg|webp)$/.test(f.type)) { aviso($('statusDados'), 'Envie uma imagem PNG, JPG ou WEBP.', 'erro'); arq.value = ''; return; }
    if (f.size > 4 * 1024 * 1024) { aviso($('statusDados'), 'A foto deve ter no máximo 4 MB.', 'erro'); arq.value = ''; return; }
    aviso($('statusDados'), '', '');
    remover.value = '';
    urlPrev = URL.createObjectURL(f);
    mostrarFoto(urlPrev);
  });
  btnRem.addEventListener('click', function () {
    arq.value = ''; remover.value = '1'; mostrarFoto('');
  });

  /* ---- Telefone com máscara ---- */
  var tel = $('pTel');
  tel.addEventListener('input', function () {
    var d = tel.value.replace(/\D/g, '').slice(0, 11), s = d;
    if (d.length > 10) s = '(' + d.slice(0, 2) + ') ' + d.slice(2, 7) + '-' + d.slice(7);
    else if (d.length > 6) s = '(' + d.slice(0, 2) + ') ' + d.slice(2, 6) + '-' + d.slice(6);
    else if (d.length > 2) s = '(' + d.slice(0, 2) + ') ' + d.slice(2);
    else if (d.length) s = '(' + d;
    tel.value = s;
  });

  /* ---- Salvar dados pessoais ---- */
  formDados.addEventListener('submit', function (e) {
    e.preventDefault();
    limpar(formDados); aviso($('statusDados'), '', '');
    var okForm = true, d = tel.value.replace(/\D/g, '');
    if ($('pNome').value.trim().length < 2) { marcar($('pNome'), 'Informe seu nome.'); okForm = false; }
    if (d && (d.length < 10 || d.length > 11)) { marcar(tel, 'Telefone inválido.'); okForm = false; }
    if (!okForm) return;

    var fd = new FormData(formDados);
    fd.append('acao', 'dados');
    enviar(fd, $('btnDados'), $('statusDados'), function (r) {
      var u = r.usuario || {};
      $('avNome').textContent = u.nome || $('pNome').value;
      ini.textContent = (u.nome || '?').charAt(0).toUpperCase();
      fotoSalva = u.foto || ''; remover.value = ''; arq.value = '';
      if (urlPrev) { URL.revokeObjectURL(urlPrev); urlPrev = null; }
      mostrarFoto(fotoSalva ? fotoSalva + '?t=' + Date.now() : '');
      /* Atualiza o atalho da barra de navegação sem recarregar */
      var nav = document.querySelector('.nav-perfil');
      if (nav) {
        var primeiro = (u.nome || '').trim().split(' ')[0].slice(0, 12);
        var n = nav.querySelector('.nav-perfil__nome'); if (n) n.textContent = primeiro;
        var antigo = nav.querySelector('img, .nav-perfil__ini');
        var novo;
        if (fotoSalva) { novo = document.createElement('img'); novo.src = fotoSalva + '?t=' + Date.now(); novo.alt = ''; }
        else { novo = document.createElement('span'); novo.className = 'nav-perfil__ini'; novo.textContent = (u.nome || '?').charAt(0).toUpperCase(); }
        if (antigo) antigo.replaceWith(novo);
      }
    });
  });

  /* ---- Salvar e-mail / senha ---- */
  formCred.addEventListener('submit', function (e) {
    e.preventDefault();
    limpar(formCred); aviso($('statusCred'), '', '');
    var email = $('cEmail'), nova = $('cNova'), nova2 = $('cNova2'), atual = $('cAtual');
    var okForm = true;
    if (!reEmail.test(email.value.trim())) { marcar(email, 'Digite um e-mail válido.'); okForm = false; }
    if (nova.value && nova.value.length < 6) { marcar(nova, 'Use pelo menos 6 caracteres.'); okForm = false; }
    if (nova.value !== nova2.value) { marcar(nova2, 'As senhas não são iguais.'); okForm = false; }
    if (!atual.value) { marcar(atual, 'Digite sua senha atual para confirmar.'); okForm = false; }
    if (!okForm) return;

    var fd = new FormData(formCred);
    fd.append('acao', 'credenciais');
    enviar(fd, $('btnCred'), $('statusCred'), function (r) {
      if (r.email) { email.value = r.email; $('avEmail').textContent = r.email; }
      nova.value = ''; nova2.value = ''; atual.value = '';
    });
  });
})();
