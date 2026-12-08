(function () {
  const form = document.getElementById('cadastroForm');
  const nome = document.getElementById('nome');
  const email = document.getElementById('email');
  const senha = document.getElementById('senha');
  const termos = document.getElementById('termos');
  const aviso = document.getElementById('cadastroAviso');
  const csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  const reEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  function erro(input, id, texto) {
    document.getElementById(id).textContent = texto;
    if (input) input.classList.toggle('is-invalid', !!texto);
  }
  [['nome','erroNome'],['email','erroEmail'],['senha','erroSenha']].forEach(([id,span])=>{
    document.getElementById(id).addEventListener('input',()=>erro(document.getElementById(id),span,''));
  });
  termos.addEventListener('change',()=>erro(null,'erroTermos',''));

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    aviso.textContent = '';
    let valido = true;
    if (nome.value.trim().length < 2) { erro(nome,'erroNome','Informe seu nome.'); valido=false; }
    if (!reEmail.test(email.value.trim())) { erro(email,'erroEmail','Digite um e-mail válido.'); valido=false; }
    if (senha.value.length < 6) { erro(senha,'erroSenha','Use pelo menos 6 caracteres.'); valido=false; }
    if (!termos.checked) { erro(null,'erroTermos','Aceite os termos para continuar.'); valido=false; }
    if (!valido) return;

    const botao = form.querySelector('.btn-login');
    const rotulo = botao.textContent;
    botao.disabled = true;
    botao.textContent = 'Cadastrando…';

    fetch('api/cadastro.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify({ nome: nome.value.trim(), email: email.value.trim(), senha: senha.value, termos: termos.checked })
    })
      .then(r => r.json().catch(() => ({})).then(d => ({ ok: r.ok && d.ok, status: r.status, d })))
      .then(res => {
        if (res.ok) { window.location.href = res.d.redirect || 'inicio.php'; return; }
        const msg = res.d.erro || 'Não foi possível cadastrar. Tente novamente.';
        if (res.status === 409) erro(email, 'erroEmail', msg);
        else aviso.textContent = msg;
        botao.disabled = false;
        botao.textContent = rotulo;
      })
      .catch(() => {
        aviso.textContent = 'Não foi possível falar com o servidor.';
        botao.disabled = false;
        botao.textContent = rotulo;
      });
  });

  document.querySelectorAll('.btn-social').forEach(botao => botao.addEventListener('click',()=>{
    alert('Cadastro com '+botao.dataset.provedor+' ainda não está disponível.');
  }));
})();
