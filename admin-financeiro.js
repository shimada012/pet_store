/* Painel Administrador — aba "Financeiro" (ganhos, a receber, formas de pagamento, produtos e últimos pedidos). */
(function () {
  'use strict';

  const API = 'api/financeiro.php';
  const $ = (id) => document.getElementById(id);
  if (!$('abaFinanceiro')) return;

  const esc = (t) => String(t == null ? '' : t).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const brl = (n) => Number(n || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
  const METODOS = { pix: 'Pix', credito: 'Cartão de crédito', boleto: 'Boleto' };
  const MESES = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
  let carregado = false, reqId = 0;

  function plural(n, um, varios) { return n + ' ' + (n === 1 ? um : varios); }
  function dataBR(s) {
    const m = /^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/.exec(s || '');
    return m ? m[3] + '/' + m[2] + '/' + m[1] : '—';
  }

  function barras(meses) {
    const max = Math.max.apply(null, meses.map((m) => m.valor).concat([1]));
    $('finMeses').innerHTML = meses.map((m) => {
      const h = Math.max(m.valor > 0 ? 4 : 0, Math.round((m.valor / max) * 100));
      const rot = MESES[parseInt(m.mes.slice(5, 7), 10) - 1] + '/' + m.mes.slice(2, 4);
      return '<div class="adm-barra" title="' + esc(rot + ': ' + brl(m.valor)) + '">' +
        '<span class="adm-barra__valor">' + esc(brl(m.valor)) + '</span>' +
        '<div class="adm-barra__col"><i style="height:' + h + '%"></i></div>' +
        '<span class="adm-barra__mes">' + esc(rot) + '</span></div>';
    }).join('');
  }

  function listaComBarra(el, itens, rotulo, vazio) {
    if (!itens.length) { el.innerHTML = '<p class="adm-vazio-fin">' + vazio + '</p>'; return; }
    const max = Math.max.apply(null, itens.map((i) => i.valor).concat([1]));
    el.innerHTML = itens.map((i) => (
      '<div class="adm-linha-fin"><div class="adm-linha-fin__topo"><span>' + esc(rotulo(i)) + '</span><strong>' + esc(brl(i.valor)) + '</strong></div>' +
      '<div class="adm-linha-fin__trilho"><i style="width:' + Math.round((i.valor / max) * 100) + '%"></i></div>' +
      (i.detalhe ? '<small>' + esc(i.detalhe) + '</small>' : '') + '</div>'
    )).join('');
  }

  function desenhar(d) {
    const r = d.resumo;
    $('finRecebido').textContent = brl(r.recebido);
    $('finPagos').textContent = plural(r.pedidos_pagos, 'pedido pago', 'pedidos pagos');
    $('finAReceber').textContent = brl(r.a_receber);
    $('finAguardando').textContent = plural(r.pedidos_aguardando, 'pedido aguardando pagamento', 'pedidos aguardando pagamento');
    $('finTicket').textContent = brl(r.ticket_medio);
    $('finUnidades').textContent = plural(r.unidades, 'unidade vendida', 'unidades vendidas');
    $('finFrete').textContent = brl(r.frete);

    barras(d.meses);
    listaComBarra($('finMetodos'), d.metodos.map((m) => ({ valor: m.valor, metodo: m.metodo, detalhe: plural(m.pedidos, 'pedido', 'pedidos') })),
      (i) => METODOS[i.metodo] || i.metodo, 'Nenhum pagamento recebido neste período.');
    listaComBarra($('finTop'), d.top.map((t) => ({ valor: t.valor, nome: t.nome, detalhe: plural(t.unidades, 'unidade', 'unidades') })),
      (i) => i.nome, 'Nenhuma venda paga neste período.');

    $('finUltimos').innerHTML = d.ultimos.length ? d.ultimos.map((u) => (
      '<tr><td><strong>' + esc(u.numero) + '</strong><br><small class="adm-suave">' + esc(dataBR(u.criado_em)) + '</small></td>' +
      '<td>' + esc(u.cliente_nome) + '</td><td>' + esc(METODOS[u.metodo] || u.metodo) + '</td>' +
      '<td><span class="adm-selo ' + (u.status === 'pago' ? 'adm-selo--pago' : 'adm-selo--aguarda') + '">' + (u.status === 'pago' ? 'Pago' : 'Aguardando') + '</span></td>' +
      '<td>' + esc(brl(u.total)) + '</td></tr>'
    )).join('') : '<tr><td colspan="5" class="adm-vazio">Nenhum pedido neste período.</td></tr>';
  }

  async function carregar() {
    const minha = ++reqId;
    try {
      const r = await fetch(API + '?' + new URLSearchParams({ periodo: $('finPeriodo').value }), { credentials: 'same-origin' });
      if (r.status === 401) { window.location.href = 'login.php?next=admin.php'; return; }
      const d = await r.json();
      if (minha !== reqId) return;
      if (!r.ok || !d.ok) throw new Error(d.erro || 'Algo deu errado.');
      carregado = true;
      desenhar(d);
    } catch (e) {
      if (minha !== reqId) return;
      $('finUltimos').innerHTML = '<tr><td colspan="5" class="adm-vazio">Não foi possível carregar o relatório. Tente novamente.</td></tr>';
    }
  }

  $('finPeriodo').addEventListener('change', carregar);
  document.addEventListener('adm:aba', (e) => { if (e.detail === 'financeiro' && !carregado) carregar(); });
  if (!$('abaFinanceiro').hidden) carregar();
})();
