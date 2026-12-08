/* Painel Administrador — lista, filtros, cadastro, edição e exclusão de produtos. */
(function () {
  'use strict';

  const CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  const API = 'api/produtos.php';
  const POR_PAGINA = 7;
  const $ = (id) => document.getElementById(id);

  const estado = { q: '', categoria: 0, status: '', ordem: '', pagina: 1, itens: [], total: 0, paginas: 1, categorias: [], sel: new Set() };

  const esc = (t) => String(t == null ? '' : t).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const moeda = (v) => 'R$ ' + Number(v).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');

  const ICONE_EDITAR = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>';
  const ICONE_LIXO = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>';

  /* ---------- Requisições ---------- */
  async function api(url, opcoes) {
    let r, d;
    try {
      r = await fetch(url, Object.assign({ credentials: 'same-origin', headers: { 'X-CSRF-Token': CSRF } }, opcoes));
      d = await r.json();
    } catch (e) {
      throw new Error('Não foi possível falar com o servidor. Verifique sua conexão.');
    }
    if (r.status === 401) { window.location.href = 'login.php?next=admin.php'; throw new Error('Sessão expirada.'); }
    if (!r.ok || !d.ok) throw new Error(d.erro || 'Algo deu errado. Tente novamente.');
    return d;
  }

  function corpoPost(campos) {
    const fd = new FormData();
    Object.keys(campos).forEach((k) => {
      const v = campos[k];
      if (Array.isArray(v)) v.forEach((x) => fd.append(k + '[]', x));
      else fd.append(k, v);
    });
    return fd;
  }

  /* ---------- Toast ---------- */
  let toastT;
  function aviso(msg, erro) {
    const t = $('toast');
    t.textContent = msg;
    t.classList.toggle('is-erro', !!erro);
    t.hidden = false;
    clearTimeout(toastT);
    toastT = setTimeout(() => { t.hidden = true; }, erro ? 5000 : 2600);
  }

  /* ---------- Listagem ---------- */
  let reqId = 0;
  async function carregar() {
    const minha = ++reqId;
    const params = new URLSearchParams({ q: estado.q, categoria: estado.categoria, status: estado.status, ordem: estado.ordem, pagina: estado.pagina, por_pagina: POR_PAGINA });
    try {
      const d = await api(API + '?' + params);
      if (minha !== reqId) return;
      estado.itens = d.itens; estado.total = d.total; estado.pagina = d.pagina; estado.paginas = d.paginas;
      if (!estado.categorias.length) { estado.categorias = d.categorias; preencherCategorias(); }
      $('statTotal').textContent = d.stats.total;
      $('statAtivos').textContent = d.stats.ativos;
      $('statInativos').textContent = d.stats.inativos;
      $('statCategorias').textContent = d.stats.categorias;
      $('statVendidos').textContent = d.stats.vendidos;
      const ag = $('statAguardando');
      ag.hidden = !d.stats.aguardando;
      ag.textContent = '+ ' + d.stats.aguardando + ' aguardando pagamento';
      renderTabela();
      renderPaginas();
    } catch (e) {
      if (minha !== reqId) return;
      $('tbody').innerHTML = '<tr><td colspan="8" class="adm-vazio">' + esc(e.message) + '</td></tr>';
    }
  }

  function preencherCategorias() {
    const opts = estado.categorias.map((c) => '<option value="' + c.id + '">' + esc(c.nome) + '</option>').join('');
    $('fCategoria').innerHTML = '<option value="0">Todas as categorias</option>' + opts;
    $('fCategoria').value = String(estado.categoria);
    $('pCategoria').innerHTML = '<option value="">Selecione…</option>' + opts;
  }

  function classeCategoria(id) {
    const i = estado.categorias.findIndex((c) => c.id === id);
    return 'adm-pill--c' + (i < 0 ? 0 : i % 4);
  }

  function renderTabela() {
    const tb = $('tbody');
    if (!estado.itens.length) {
      const filtrando = estado.q || estado.categoria || estado.status;
      tb.innerHTML = '<tr><td colspan="8" class="adm-vazio">' + (filtrando ? 'Nenhum produto encontrado com esses filtros.' : 'Nenhum produto cadastrado ainda. Clique em “Adicionar produto”.') + '</td></tr>';
      $('infoPagina').textContent = 'Mostrando 0 produtos';
      atualizarMassa();
      return;
    }
    tb.innerHTML = estado.itens.map((p) => {
      const sel = estado.sel.has(p.id);
      return '<tr data-id="' + p.id + '"' + (sel ? ' class="is-sel"' : '') + '>' +
        '<td class="c-check"><input type="checkbox" class="chk-linha" data-id="' + p.id + '"' + (sel ? ' checked' : '') + ' aria-label="Selecionar ' + esc(p.nome) + '"></td>' +
        '<td><div class="adm-prod"><span class="adm-prod__img"><img src="' + esc(p.imagem) + '" alt=""></span>' +
          '<span><span class="adm-prod__nome">' + esc(p.nome) + '</span><span class="adm-prod__cod">Código: ' + esc(p.codigo) + '</span></span></div></td>' +
        '<td><span class="adm-pill ' + classeCategoria(p.categoria_id) + '">' + esc(p.categoria) + '</span></td>' +
        '<td>' + moeda(p.preco) + '</td>' +
        '<td>' + (p.estoque === 0 ? '<span class="adm-sem-estoque">0 un.</span>' : p.estoque + ' un.') + '</td>' +
        '<td><span class="adm-vendidos' + (p.vendidos ? ' tem' : '') + '">' + p.vendidos + ' un.</span>' + (p.aguardando ? '<small class="adm-aguardando">+ ' + p.aguardando + ' aguardando</small>' : '') + '</td>' +
        '<td><span class="adm-pill adm-pill--' + p.status + '">' + (p.status === 'ativo' ? 'Ativo' : 'Inativo') + '</span></td>' +
        '<td><div class="adm-acoes">' +
          '<button type="button" class="adm-icone" data-editar="' + p.id + '" aria-label="Editar ' + esc(p.nome) + '" title="Editar">' + ICONE_EDITAR + '</button>' +
          '<button type="button" class="adm-icone adm-icone--del" data-excluir="' + p.id + '" aria-label="Excluir ' + esc(p.nome) + '" title="Excluir">' + ICONE_LIXO + '</button>' +
        '</div></td></tr>';
    }).join('');

    const ini = (estado.pagina - 1) * POR_PAGINA + 1;
    const fim = ini + estado.itens.length - 1;
    $('infoPagina').textContent = 'Mostrando ' + ini + ' a ' + fim + ' de ' + estado.total + ' produto' + (estado.total === 1 ? '' : 's');
    atualizarMassa();
  }

  function renderPaginas() {
    const box = $('paginas');
    const { pagina, paginas } = estado;
    if (paginas <= 1) { box.innerHTML = ''; return; }
    const nums = new Set([1, paginas, pagina - 1, pagina, pagina + 1]);
    if (pagina <= 3) { nums.add(2); nums.add(3); nums.add(4); }
    if (pagina >= paginas - 2) { nums.add(paginas - 1); nums.add(paginas - 2); nums.add(paginas - 3); }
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

  function atualizarMassa() {
    const n = estado.sel.size;
    $('barraMassa').hidden = n === 0;
    $('massaQtd').textContent = n + (n === 1 ? ' selecionado' : ' selecionados');
    const ids = estado.itens.map((p) => p.id);
    $('chkTodos').checked = ids.length > 0 && ids.every((i) => estado.sel.has(i));
  }

  /* ---------- Filtros ---------- */
  let buscaT;
  $('fBusca').addEventListener('input', (e) => {
    clearTimeout(buscaT);
    buscaT = setTimeout(() => { estado.q = e.target.value.trim(); estado.pagina = 1; carregar(); }, 300);
  });
  $('fCategoria').addEventListener('change', (e) => { estado.categoria = parseInt(e.target.value, 10) || 0; estado.pagina = 1; carregar(); });
  $('fStatus').addEventListener('change', (e) => { estado.status = e.target.value; estado.pagina = 1; carregar(); });
  $('fOrdem').addEventListener('change', (e) => { estado.ordem = e.target.value; estado.pagina = 1; carregar(); });
  $('btnLimpar').addEventListener('click', () => {
    estado.q = ''; estado.categoria = 0; estado.status = ''; estado.ordem = ''; estado.pagina = 1;
    $('fBusca').value = ''; $('fCategoria').value = '0'; $('fStatus').value = ''; $('fOrdem').value = '';
    carregar();
  });

  $('paginas').addEventListener('click', (e) => {
    const b = e.target.closest('[data-pag]');
    if (!b || b.disabled) return;
    estado.pagina = parseInt(b.dataset.pag, 10);
    carregar();
  });

  /* ---------- Seleção ---------- */
  $('chkTodos').addEventListener('change', (e) => {
    estado.itens.forEach((p) => { if (e.target.checked) estado.sel.add(p.id); else estado.sel.delete(p.id); });
    renderTabela();
  });
  $('tbody').addEventListener('change', (e) => {
    const c = e.target.closest('.chk-linha');
    if (!c) return;
    const id = parseInt(c.dataset.id, 10);
    if (c.checked) estado.sel.add(id); else estado.sel.delete(id);
    c.closest('tr').classList.toggle('is-sel', c.checked);
    atualizarMassa();
  });

  /* ---------- Modais ---------- */
  let focoAnterior = null;
  function abrir(ov) { focoAnterior = document.activeElement; ov.hidden = false; document.body.style.overflow = 'hidden'; }
  function fechar(ov) {
    ov.hidden = true;
    if ($('ovForm').hidden && $('ovConfirma').hidden) document.body.style.overflow = '';
    if (focoAnterior && focoAnterior.focus) focoAnterior.focus();
  }
  document.addEventListener('click', (e) => {
    if (e.target.closest('[data-fechar]')) { const ov = e.target.closest('.adm-overlay'); if (ov) fechar(ov); }
    else if (e.target.classList && e.target.classList.contains('adm-overlay')) fechar(e.target);
  });
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    [$('ovConfirma'), $('ovForm')].some((ov) => { if (!ov.hidden) { fechar(ov); return true; } return false; });
  });

  /* ---------- Formulário ---------- */
  const campos = {
    nome: $('pNome'), info: $('pInfo'), cat: $('pCategoria'), esp: $('pEspecie'), preco: $('pPreco'),
    est: $('pEstoque'), peso: $('pPeso'), cod: $('pCodigo'), status: $('pStatus'), arq: $('pArquivo')
  };
  let urlPreview = null;

  /* Texto ao lado do botão "Escolher imagem" */
  function mostrarNomeArquivo() {
    const f = campos.arq.files[0];
    const nome = $('pArquivoNome');
    if (f) { nome.textContent = f.name; nome.classList.add('is-escolhido'); $('pArquivoBtn').textContent = 'Trocar imagem'; return; }
    const atual = $('pImgAtual').value;
    nome.textContent = atual ? 'Imagem atual: ' + atual.split('/').pop() : 'Nenhum arquivo selecionado';
    nome.classList.remove('is-escolhido');
    $('pArquivoBtn').textContent = atual ? 'Trocar imagem' : 'Escolher imagem';
  }

  function mostrarPreview(src) {
    const img = $('pPrev');
    if (src) { img.src = src; img.hidden = false; $('pPrevVazio').hidden = true; }
    else { img.removeAttribute('src'); img.hidden = true; $('pPrevVazio').hidden = false; }
  }

  function abrirForm(p) {
    $('formErro').textContent = '';
    document.querySelectorAll('.adm-campo.is-invalido').forEach((c) => c.classList.remove('is-invalido'));
    $('formTitulo').textContent = p ? 'Editar produto' : 'Adicionar produto';
    $('pId').value = p ? p.id : '';
    $('pImgAtual').value = p ? p.imagem : '';
    campos.nome.value = p ? p.nome : '';
    campos.info.value = p ? p.informacao : '';
    campos.cat.value = p ? String(p.categoria_id) : '';
    campos.esp.value = p ? p.especie : 'cao';
    campos.preco.value = p ? p.preco.toFixed(2).replace('.', ',') : '';
    campos.est.value = p ? p.estoque : '';
    campos.peso.value = p ? p.peso : '';
    campos.cod.value = p ? p.codigo : '';
    campos.status.value = p ? p.status : 'ativo';
    campos.arq.value = '';
    mostrarNomeArquivo();
    if (urlPreview) { URL.revokeObjectURL(urlPreview); urlPreview = null; }
    mostrarPreview(p ? p.imagem : '');
    abrir($('ovForm'));
    campos.nome.focus();
  }

  $('btnNovo').addEventListener('click', () => abrirForm(null));

  campos.arq.addEventListener('change', () => {
    const f = campos.arq.files[0];
    if (urlPreview) { URL.revokeObjectURL(urlPreview); urlPreview = null; }
    if (!f) { mostrarPreview($('pImgAtual').value); mostrarNomeArquivo(); return; }
    if (!/^image\/(png|jpeg|webp)$/.test(f.type)) { $('formErro').textContent = 'Envie uma imagem PNG, JPG ou WEBP.'; campos.arq.value = ''; mostrarNomeArquivo(); mostrarPreview($('pImgAtual').value); return; }
    if (f.size > 3 * 1024 * 1024) { $('formErro').textContent = 'A imagem deve ter no máximo 3 MB.'; campos.arq.value = ''; mostrarNomeArquivo(); mostrarPreview($('pImgAtual').value); return; }
    $('formErro').textContent = '';
    urlPreview = URL.createObjectURL(f);
    mostrarPreview(urlPreview);
    mostrarNomeArquivo();
  });

  function marcar(el, invalido) { el.closest('.adm-campo').classList.toggle('is-invalido', invalido); }

  function validar() {
    let msg = '';
    const preco = campos.preco.value.replace(/[R$\s]/g, '');
    const precoNum = parseFloat(preco.indexOf(',') >= 0 ? preco.replace(/\./g, '').replace(',', '.') : preco);
    const regras = [
      [campos.nome, campos.nome.value.trim().length < 2, 'Informe o nome do produto.'],
      [campos.cat, !campos.cat.value, 'Escolha uma categoria.'],
      [campos.preco, !(precoNum > 0), 'Informe um preço válido, por exemplo 24,90.'],
      [campos.est, !/^\d+$/.test(campos.est.value.trim()), 'Informe o estoque com um número inteiro (0 ou mais).'],
      [campos.arq, !$('pImgAtual').value && !campos.arq.files[0], 'Envie uma imagem do produto.']
    ];
    regras.forEach(([el, bad, m]) => { marcar(el, bad); if (bad && !msg) msg = m; });
    return msg;
  }

  $('form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const erro = validar();
    $('formErro').textContent = erro;
    if (erro) return;

    const btn = $('btnSalvar');
    btn.disabled = true; btn.textContent = 'Salvando…';
    const dados = {
      acao: 'salvar', id: $('pId').value, nome: campos.nome.value, informacao: campos.info.value,
      categoria_id: campos.cat.value, especie: campos.esp.value, preco: campos.preco.value,
      estoque: campos.est.value, peso: campos.peso.value, codigo: campos.cod.value,
      status: campos.status.value, imagem_atual: $('pImgAtual').value
    };
    const fd = corpoPost(dados);
    if (campos.arq.files[0]) fd.append('imagem_arquivo', campos.arq.files[0]);
    try {
      await api(API, { method: 'POST', body: fd });
      fechar($('ovForm'));
      aviso(dados.id ? 'Produto atualizado.' : 'Produto adicionado.');
      carregar();
    } catch (err) {
      $('formErro').textContent = err.message;
    } finally {
      btn.disabled = false; btn.textContent = 'Salvar produto';
    }
  });

  /* ---------- Editar / excluir ---------- */
  let acaoConfirmada = null;
  function confirmar(titulo, texto, rotulo, fn) {
    $('confTitulo').textContent = titulo;
    $('confTexto').textContent = texto;
    $('btnConfirmar').textContent = rotulo;
    acaoConfirmada = fn;
    abrir($('ovConfirma'));
    $('btnConfirmar').focus();
  }

  $('btnConfirmar').addEventListener('click', async () => {
    const fn = acaoConfirmada;
    const btn = $('btnConfirmar');
    if (!fn) return;
    btn.disabled = true;
    try { await fn(); fechar($('ovConfirma')); }
    catch (err) { fechar($('ovConfirma')); aviso(err.message, true); }
    finally { btn.disabled = false; acaoConfirmada = null; }
  });

  $('tbody').addEventListener('click', (e) => {
    const ed = e.target.closest('[data-editar]');
    const ex = e.target.closest('[data-excluir]');
    if (ed) {
      const p = estado.itens.find((x) => x.id === parseInt(ed.dataset.editar, 10));
      if (p) abrirForm(p);
    } else if (ex) {
      const p = estado.itens.find((x) => x.id === parseInt(ex.dataset.excluir, 10));
      if (!p) return;
      confirmar('Excluir produto?', '“' + p.nome + '” será removido do catálogo. Essa ação não pode ser desfeita.', 'Excluir', async () => {
        await api(API, { method: 'POST', body: corpoPost({ acao: 'excluir', id: p.id }) });
        estado.sel.delete(p.id);
        aviso('Produto excluído.');
        carregar();
      });
    }
  });

  $('barraMassa').addEventListener('click', (e) => {
    const b = e.target.closest('[data-massa]');
    if (!b) return;
    const op = b.dataset.massa;
    const ids = [...estado.sel];
    const n = ids.length;
    const executar = async () => {
      const d = await api(API, { method: 'POST', body: corpoPost({ acao: 'massa', operacao: op, ids: ids }) });
      estado.sel.clear();
      aviso(op === 'excluir' ? d.afetados + ' produto(s) excluído(s).' : d.afetados + ' produto(s) atualizado(s).');
      carregar();
    };
    if (op === 'excluir') confirmar('Excluir ' + n + (n === 1 ? ' produto?' : ' produtos?'), 'Eles serão removidos do catálogo. Essa ação não pode ser desfeita.', 'Excluir', executar);
    else executar().catch((err) => aviso(err.message, true));
  });

  carregar();
})();
