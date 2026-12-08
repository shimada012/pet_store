document.addEventListener("DOMContentLoaded", () => {
    const pedido = Loja.exigirPedido();
    if (!pedido) return;

    const $ = (id) => document.getElementById(id);

    Loja.renderEtapas(3);
    Loja.renderResumo();

    const totalBase = Loja.total();
    const JUROS_MENSAL = 0.0199; // 1,99% ao mês a partir da 4ª parcela
    const SEM_JUROS_ATE = 3;
    const MAX_PARCELAS = 12;

    /* ---------- Parcelamento ---------- */
    function calcularParcela(n) {
        if (n <= SEM_JUROS_ATE) return { parcela: totalBase / n, total: totalBase, juros: false };
        const parcela = totalBase * JUROS_MENSAL / (1 - Math.pow(1 + JUROS_MENSAL, -n));
        return { parcela: parcela, total: parcela * n, juros: true };
    }

    const selectParcelas = $("parcelas");
    for (let n = 1; n <= MAX_PARCELAS; n++) {
        const r = calcularParcela(n);
        const opcao = document.createElement("option");
        opcao.value = n;
        opcao.textContent = n + "x de " + Loja.moeda(r.parcela) + (r.juros ? " (com juros)" : " sem juros");
        selectParcelas.appendChild(opcao);
    }

    function atualizarTotais() {
        const n = Number(selectParcelas.value);
        const r = calcularParcela(n);
        const linha = $("linhaJuros");

        $("resumoTotal").textContent = Loja.moeda(r.total);
        $("btnPagarValor").textContent = Loja.moeda(r.total);

        if (r.juros) {
            $("valorJuros").textContent = Loja.moeda(r.total - totalBase);
            linha.hidden = false;
        } else {
            linha.hidden = true;
        }
    }
    selectParcelas.addEventListener("change", atualizarTotais);
    atualizarTotais();

    /* ---------- Bandeira ---------- */
    function bandeira(numero) {
        const n = Loja.soDigitos(numero);
        if (/^4/.test(n)) return "Visa";
        if (/^(5[1-5]|2[2-7])/.test(n)) return "Mastercard";
        if (/^3[47]/.test(n)) return "American Express";
        if (/^(4011|4312|4389|4514|4576|5041|5066|5067|509|6277|6362|6363|650|6516|6550)/.test(n)) return "Elo";
        if (/^(606282|3841)/.test(n)) return "Hipercard";
        return "";
    }

    /* ---------- Prévia do cartão ---------- */
    const numero = $("cartaoNumero");
    const nome = $("cartaoNome");
    const validade = $("cartaoValidade");
    const cvv = $("cartaoCvv");
    const cartaoVisual = $("cartaoVisual");

    function atualizarPrevia() {
        const n = Loja.soDigitos(numero.value);
        const grupos = (n + "################").slice(0, 16).replace(/(.{4})/g, "$1 ").trim();
        $("prevNumero").textContent = grupos.replace(/#/g, "•");
        $("prevNome").textContent = nome.value.trim() || "NOME DO TITULAR";
        $("prevValidade").textContent = validade.value || "MM/AA";
        $("prevBandeira").textContent = bandeira(numero.value);
    }

    cvv.addEventListener("focus", () => cartaoVisual.classList.add("is-verso"));
    cvv.addEventListener("blur", () => cartaoVisual.classList.remove("is-verso"));
    cvv.addEventListener("input", () => {
        $("prevCvv").textContent = cvv.value || "•••";
    });

    /* ---------- Máscaras e validações ---------- */
    function mostrarErro(el, mensagem) {
        const caixa = el.closest(".campo");
        caixa.classList.toggle("is-erro", Boolean(mensagem));
        caixa.querySelector(".campo__erro").textContent = mensagem;
        el.setAttribute("aria-invalid", mensagem ? "true" : "false");
    }

    function validadeOk(v) {
        const m = /^(\d{2})\/(\d{2})$/.exec(v);
        if (!m) return false;
        const mes = Number(m[1]);
        const ano = 2000 + Number(m[2]);
        if (mes < 1 || mes > 12) return false;
        const hoje = new Date();
        return ano > hoje.getFullYear() || (ano === hoje.getFullYear() && mes >= hoje.getMonth() + 1);
    }

    const validacoes = [
        { el: numero, validar: (v) => Loja.luhn(v) ? "" : "Número de cartão inválido." },
        { el: nome, validar: (v) => /^[A-Za-zÀ-ÿ' ]{5,}$/.test(v.trim()) && v.trim().includes(" ") ? "" : "Informe o nome como está no cartão." },
        { el: validade, validar: (v) => validadeOk(v) ? "" : "Informe uma validade válida (MM/AA)." },
        { el: cvv, validar: (v) => {
            const tam = bandeira(numero.value) === "American Express" ? 4 : 3;
            return Loja.soDigitos(v).length === tam ? "" : "CVV deve ter " + tam + " dígitos.";
        } },
        { el: $("cartaoCpf"), validar: (v) => Loja.cpfValido(v) ? "" : "Informe um CPF válido." }
    ];

    numero.addEventListener("input", () => { numero.value = Loja.mascaras.cartao(numero.value); atualizarPrevia(); });
    nome.addEventListener("input", () => { nome.value = nome.value.toUpperCase(); atualizarPrevia(); });
    validade.addEventListener("input", () => { validade.value = Loja.mascaras.validade(validade.value); atualizarPrevia(); });
    cvv.addEventListener("input", () => { cvv.value = Loja.soDigitos(cvv.value).slice(0, 4); $("prevCvv").textContent = cvv.value || "•••"; });
    $("cartaoCpf").addEventListener("input", (e) => { e.target.value = Loja.mascaras.cpf(e.target.value); });

    // CPF do titular começa com o CPF do comprador (pode ser alterado)
    $("cartaoCpf").value = pedido.cliente.cpf || "";

    validacoes.forEach((item) => {
        item.el.addEventListener("blur", () => {
            if (item.el.value !== "") mostrarErro(item.el, item.validar(item.el.value));
        });
        item.el.addEventListener("input", () => {
            if (item.el.closest(".campo").classList.contains("is-erro")) {
                mostrarErro(item.el, item.validar(item.el.value));
            }
        });
    });

    atualizarPrevia();

    /* ---------- Pagar (simulação) ---------- */
    $("formCartao").addEventListener("submit", (ev) => {
        ev.preventDefault();

        let primeiro = null;
        validacoes.forEach((item) => {
            const msg = item.validar(item.el.value);
            mostrarErro(item.el, msg);
            if (msg && !primeiro) primeiro = item.el;
        });
        if (primeiro) { primeiro.focus(); return; }

        const n = Number(selectParcelas.value);
        const r = calcularParcela(n);
        const btn = $("btnPagar");
        btn.disabled = true;
        btn.classList.add("is-carregando");
        $("btnPagarTxt").textContent = "Processando pagamento…";

        // Por segurança, só os 4 últimos dígitos e a bandeira são mantidos
        const final4 = Loja.soDigitos(numero.value).slice(-4);
        const marca = bandeira(numero.value) || "Cartão";

        setTimeout(() => {
            Loja.finalizarPedido({
                metodo: "credito",
                status: "pago",
                rotulo: "Cartão de crédito",
                bandeira: marca,
                final: final4,
                parcelas: n,
                valorParcela: r.parcela
            }, r.total);
        }, 2000);
    });
});
