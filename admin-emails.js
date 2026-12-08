/* Painel Administrador — aba "E-mails cadastrados" (Clube PetStore e contas criadas). */
(function () {
  'use strict';

  const API = 'api/emails.php';
  const POR_PAGINA = 10;
  const $ = (id) => document.getElementById(id);
  const esc = (t) => String(t == null ? '' : t).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  const estado = { lista: 'clube', q: '', pagina: 1, paginas: 1, total: 0, carregado: false };

  /* ---------- Abas Produtos / E-mails / Financeiro ---------- */
  const ABAS = { produtos: ['tabProdutos', 'abaProdutos'], emails: ['tabEmails', 'abaEmails'], financeiro: ['tabFinanceiro', 'abaFinanceiro'] };
  function abrirAba(qual) {
    if (!ABAS[qual]) qual = 'produtos';
    Object.keys(ABAS).forEach((k) => {
      const ativa = k === qual;
      $(ABAS[k][1]).hidden = !ativa;
      $(ABAS[k][0]).classList.toggle('is-ativa', ativa);
      $(ABAS[k][0]).setAttribute('aria-selected', String(ativa));
    });
    try { history.replaceState(null, '', qual !== 'produtos' ? '#' + qual : location.pathname + location.search); } catch (e) { /* sem histórico */ }
    if (qual === 'emails' && !estado.carregado) carregar();
    document.dispatchEvent(new CustomEvent('adm:aba', { detail: qual }));
  }
  Object.keys(ABAS).forEach((k) => $(ABAS[k][0]).addEventListener('click', () => abrirAba(k)));

  /* ---------- Utilidades ---------- */
  function dataBR(s) {
    const m = /^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/.exec(s || '');
    return m ? m[3] + '/' + m[2] + '/' + m[1] + ' às ' + m[4] + ':' + m[5] : '—';
  }
  function aviso(msg, erro) {
    const t = $('toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.toggle('is-erro', !!erro);
    t.hidden = false;
    clearTimeout(aviso.t);
    aviso.t = setTimeout(() => { t.hidden = true; }, erro ? 5000 : 2600);
  }
  async function buscar(params) {
    let r, d;
    try {
      r = await fetch(API + '?' + new URLSearchParams(params), { credentials: 'same-origin' });
      d = await r.json();
    } catch (e) { throw new Error('Não foi possível falar com o servidor. Verifique sua conexão.'); }
    if (r.status === 401) { window.location.href = 'login.php?next=admin.php'; throw new Error('Sessão expirada.'); }
    if (!r.ok || !d.ok) throw new Error(d.erro || 'Algo deu errado. Tente novamente.');
    return d;
  }

  /* ---------- Lista ---------- */
  let reqId = 0;
  async function carregar() {
    const minha = ++reqId;
    $('emCsv').href = API + '?' + new URLSearchParams({ lista: estado.lista, q: estado.q, formato: 'csv' });
    try {
      const d = await buscar({ lista: estado.lista, q: estado.q, pagina: estado.pagina, por_pagina: POR_PAGINA });
      if (minha !== reqId) return;
      estado.carregado = true;
      estado.pagina = d.pagina; estado.paginas = d.paginas; estado.total = d.total;
      $('emTotClube').textContent = d.totais.clube;
      $('emTotContas').textContent = d.totais.contas;
      render(d.itens);
      renderPaginas();
    } catch (e) {
      if (minha !== reqId) return;
      $('emTbody').innerHTML = '<tr><td class="adm-vazio" colspan="5">' + esc(e.message) + '</td></tr>';
    }
  }

  function render(itens) {
    const clube = estado.lista === 'clube';
    $('emThead').innerHTML = clube
      ? '<tr><th>E-mail</th><th>Inscrito em</th></tr>'
      : '<tr><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Tipo</th><th>Cadastro</th></tr>';
    const colunas = clube ? 2 : 5;

    if (!itens.length) {
      const vazio = estado.q ? 'Nenhum e-mail encontrado para essa busca.'
        : clube ? 'Ninguém se inscreveu no Clube PetStore ainda.' : 'Nenhuma conta criada ainda.';
      $('emTbody').innerHTML = '<tr><td class="adm-vazio" colspan="' + colunas + '">' + vazio + '</td></tr>';
      $('emInfo').textContent = 'Mostrando 0 e-mails';
      return;
    }

    $('emTbody').innerHTML = itens.map((u) => clube
      ? '<tr><td class="adm-email">' + esc(u.email) + '</td><td class="adm-mudo">' + dataBR(u.criado_em) + '</td></tr>'
      : '<tr><td>' + esc(u.nome) + (u.ativo ? '' : ' <span class="adm-mudo">(inativa)</span>') + '</td>' +
        '<td class="adm-email">' + esc(u.email) + '</td>' +
        '<td class="adm-mudo">' + (u.telefone ? esc(u.telefone) : '—') + '</td>' +
        '<td><span class="adm-pill adm-pill--' + (u.tipo === 'admin' ? 'admin' : 'cliente') + '">' + (u.tipo === 'admin' ? 'Administrador' : 'Cliente') + '</span></td>' +
        '<td class="adm-mudo">' + dataBR(u.criado_em) + '</td></tr>'
    ).join('');

    const ini = (estado.pagina - 1) * POR_PAGINA + 1;
    const fim = ini + itens.length - 1;
    $('emInfo').textContent = 'Mostrando ' + ini + ' a ' + fim + ' de ' + estado.total + ' e-mail' + (estado.total === 1 ? '' : 's');
  }

  function renderPaginas() {
    const box = $('emPaginas');
    const { pagina, paginas } = estado;
    if (paginas <= 1) { box.innerHTML = ''; return; }
    const nums = new Set([1, paginas, pagina - 1, pagina, pagina + 1]);
    const lista = [...nums].filter((n) => n >= 1 && n <= paginas).sort((a, b) => a - b);
    let html = '<button type="button" class="adm-pag" data-pag="' + (pagina - 1) + '" aria-label="Página anterior"' + (pagina === 1 ? ' disabled' : '') + '>‹</button>';
    let anterior = 0;
    lista.forEach((n) => {
      if (n - anterior > 1) html += '<span class="adm-pag-gap">…</span>';
      html += '<button type="button" class="adm-pag' + (n === pagina ? ' is-atual' : '') + '" data-pag="' + n + '"' + (n === pagina ? ' aria-current="page"' : '') + '>' + n + '</button>';
      anterior = n;
    });
    html += '<button type="button" class="adm-pag" data-pag="' + (pagina + 1) + '" aria-label="Próxima página"' + (pagina === paginas ? ' disabled' : '') + '>›</button>';
    box.innerHTML = html;
  }

  /* ---------- Eventos ---------- */
  document.querySelectorAll('[data-lista]').forEach((b) => b.addEventListener('click', () => {
    if (estado.lista === b.dataset.lista) return;
    estado.lista = b.dataset.lista; estado.pagina = 1; estado.q = ''; $('emBusca').value = '';
    document.querySelectorAll('[data-lista]').forEach((x) => {
      const ativo = x === b;
      x.classList.toggle('is-ativa', ativo);
      x.setAttribute('aria-pressed', String(ativo));
    });
    carregar();
  }));

  let buscaT;
  $('emBusca').addEventListener('input', (e) => {
    clearTimeout(buscaT);
    buscaT = setTimeout(() => { estado.q = e.target.value.trim(); estado.pagina = 1; carregar(); }, 300);
  });

  $('emPaginas').addEventListener('click', (e) => {
    const b = e.target.closest('[data-pag]');
    if (!b || b.disabled) return;
    estado.pagina = parseInt(b.dataset.pag, 10);
    carregar();
  });

  $('emCopiar').addEventListener('click', async () => {
    try {
      const d = await buscar({ lista: estado.lista, q: estado.q, formato: 'emails' });
      if (!d.emails.length) { aviso('Não há e-mails para copiar.', true); return; }
      const texto = d.emails.join(', ');
      try {
        await navigator.clipboard.writeText(texto);
      } catch (e) {
        const ta = document.createElement('textarea');
        ta.value = texto; ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove();
      }
      aviso(d.emails.length + ' e-mail' + (d.emails.length === 1 ? ' copiado' : 's copiados') + '.');
    } catch (e) { aviso(e.message, true); }
  });

  if (location.hash === '#emails') abrirAba('emails');
  else if (location.hash === '#financeiro') abrirAba('financeiro');
})();
