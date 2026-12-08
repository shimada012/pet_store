document.addEventListener("DOMContentLoaded", () => {
    const pedido = Loja.exigirPedido();
    if (!pedido) return;

    const $ = (id) => document.getElementById(id);
    const esc = Loja.esc;

    Loja.renderEtapas(3);
    Loja.renderResumo();

    const valor = Loja.total();
    const vencimento = Loja.somarDiasUteis(new Date(), 3);

    /* ---------- Cálculos do boleto (dados de demonstração) ---------- */
    function mod10(numero) {
        let soma = 0;
        let peso = 2;
        for (let i = numero.length - 1; i >= 0; i--) {
            let p = Number(numero[i]) * peso;
            if (p > 9) p = Math.floor(p / 10) + (p % 10);
            soma += p;
            peso = peso === 2 ? 1 : 2;
        }
        return (10 - (soma % 10)) % 10;
    }

    function mod11(numero) {
        let soma = 0;
        let peso = 2;
        for (let i = numero.length - 1; i >= 0; i--) {
            soma += Number(numero[i]) * peso;
            peso = peso === 9 ? 2 : peso + 1;
        }
        const dv = 11 - (soma % 11);
        return dv === 0 || dv === 10 || dv === 11 ? 1 : dv;
    }

    function fatorVencimento(data) {
        const base = new Date(1997, 9, 7);
        const d = new Date(data.getFullYear(), data.getMonth(), data.getDate());
        const dias = Math.round((d - base) / 86400000);
        // O fator reinicia em 1000 após 9999
        return String(((dias - 1000) % 9000) + 1000).padStart(4, "0");
    }

    function montarBoleto(numeroPedido) {
        const banco = "999";                      // banco fictício
        const moeda = "9";
        const fator = fatorVencimento(vencimento);
        const valorCentavos = String(Math.round(valor * 100)).padStart(10, "0");
        const digitosPedido = Loja.soDigitos(numeroPedido) || "0";
        const campoLivre = digitosPedido.padStart(25, "0").slice(-25);

        const semDv = banco + moeda + fator + valorCentavos + campoLivre;
        const dv = String(mod11(semDv));
        const codigoBarras = banco + moeda + dv + fator + valorCentavos + campoLivre;

        const c1 = banco + moeda + campoLivre.slice(0, 5);
        const c2 = campoLivre.slice(5, 15);
        const c3 = campoLivre.slice(15, 25);

        const linha =
            c1.slice(0, 5) + "." + c1.slice(5) + mod10(c1) + " " +
            c2.slice(0, 5) + "." + c2.slice(5) + mod10(c2) + " " +
            c3.slice(0, 5) + "." + c3.slice(5) + mod10(c3) + " " +
            dv + " " + fator + valorCentavos;

        return { codigoBarras, linha };
    }

    /* ---------- Código de barras (Intercalado 2 de 5) ---------- */
    const PADROES = ["nnwwn", "wnnnw", "nwnnw", "wwnnn", "nnwnw", "wnwnn", "nwwnn", "nnnww", "wnnwn", "nwnwn"];

    function desenharBarras(digitos) {
        const largura = (c) => (c === "w" ? 3 : 1);
        let x = 0;
        let barras = "";

        // Início: barra, espaço, barra, espaço (todos estreitos)
        [1, 1, 1, 1].forEach((l, i) => {
            if (i % 2 === 0) barras += '<rect x="' + x + '" y="0" width="' + l + '" height="60"/>';
            x += l;
        });

        for (let i = 0; i < digitos.length; i += 2) {
            const barra = PADROES[Number(digitos[i])];
            const espaco = PADROES[Number(digitos[i + 1])];
            for (let j = 0; j < 5; j++) {
                const lb = largura(barra[j]);
                barras += '<rect x="' + x + '" y="0" width="' + lb + '" height="60"/>';
                x += lb;
                x += largura(espaco[j]);
            }
        }

        // Fim: barra larga, espaço estreito, barra estreita
        barras += '<rect x="' + x + '" y="0" width="3" height="60"/>';
        x += 3 + 1;
        barras += '<rect x="' + x + '" y="0" width="1" height="60"/>';
        x += 1;

        return '<svg viewBox="0 0 ' + x + ' 60" preserveAspectRatio="none" role="img" aria-label="Código de barras do boleto"><g fill="#111">' + barras + "</g></svg>";
    }

    /* ---------- Preenche a tela ---------- */
    const boleto = montarBoleto(pedido.numero || "0");
    const c = pedido.cliente;
    const e = pedido.endereco;

    $("bolValor").textContent = Loja.moeda(valor);
    $("bolVenc").textContent = Loja.dataBR(vencimento);
    $("bolVencDestaque").textContent = Loja.dataBR(vencimento);
    $("bolNumero").textContent = pedido.numero || "—";
    $("bolLinha").textContent = boleto.linha;
    $("bolLinha2").textContent = boleto.linha;
    $("bolValor2").textContent = Loja.moeda(valor);
    $("bolBarras").innerHTML = desenharBarras(boleto.codigoBarras);
    $("bolPagador").innerHTML =
        "<strong>" + esc(c.nome) + "</strong> — CPF " + esc(c.cpf) + "<br>" +
        esc(e.rua) + ", " + esc(e.numero) + (e.comp ? " — " + esc(e.comp) : "") +
        " — " + esc(e.bairro) + " — " + esc(e.cidade) + "/" + esc(e.uf) + " — CEP " + esc(e.cep);
    $("bolEmissao").textContent = Loja.dataBR(new Date());

    /* ---------- Ações ---------- */
    $("btnCopiarBoleto").addEventListener("click", (ev) => {
        Loja.copiarTexto(boleto.linha.replace(/\D/g, ""), ev.currentTarget, "Copiar código");
    });

    $("btnImprimirBoleto").addEventListener("click", () => window.print());

    $("btnConcluirBoleto").addEventListener("click", (ev) => {
        const btn = ev.currentTarget;
        btn.disabled = true;
        btn.textContent = "Gerando pedido…";

        setTimeout(() => {
            Loja.finalizarPedido({
                metodo: "boleto",
                status: "aguardando",
                rotulo: "Boleto bancário",
                vencimento: vencimento.toISOString(),
                linha: boleto.linha
            }, valor);
        }, 900);
    });
});
