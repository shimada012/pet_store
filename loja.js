/* Funções compartilhadas do fluxo de compra (checkout, revisão, pagamento e confirmação) */
(function () {
    const K = {
        carrinho: "petstore_carrinho",
        pedido: "petstore_pedido",
        metodo: "petstore_pagamento",
        ultimo: "petstore_ultimo_pedido"
    };

    const PAGINAS_PAGAMENTO = {
        pix: "pagamento-pix.php",
        credito: "pagamento-cartao.php",
        boleto: "pagamento-boleto.php"
    };

    const NOMES_PAGAMENTO = {
        pix: "Pix",
        credito: "Cartão de crédito",
        boleto: "Boleto bancário"
    };

    /* ---------- Armazenamento ---------- */
    function ler(chave, padrao) {
        try {
            const v = JSON.parse(localStorage.getItem(chave));
            return v === null || v === undefined ? padrao : v;
        } catch (e) {
            return padrao;
        }
    }
    function salvar(chave, valor) {
        try { localStorage.setItem(chave, JSON.stringify(valor)); } catch (e) { /* ignora */ }
    }
    function remover(chave) {
        try { localStorage.removeItem(chave); } catch (e) { /* ignora */ }
    }

    /* ---------- Formatação ---------- */
    function moeda(valor) {
        const [inteiro, dec] = Number(valor).toFixed(2).split(".");
        return "R$ " + inteiro.replace(/\B(?=(\d{3})+(?!\d))/g, ".") + "," + dec;
    }

    function esc(texto) {
        return String(texto == null ? "" : texto).replace(/[&<>"']/g, (c) => ({
            "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
        }[c]));
    }

    const soDigitos = (v) => String(v || "").replace(/\D/g, "");

    const mascaras = {
        cpf(v) {
            v = soDigitos(v).slice(0, 11);
            return v.replace(/(\d{3})(\d)/, "$1.$2")
                    .replace(/(\d{3})(\d)/, "$1.$2")
                    .replace(/(\d{3})(\d{1,2})$/, "$1-$2");
        },
        telefone(v) {
            v = soDigitos(v).slice(0, 11);
            if (v.length <= 10) {
                return v.replace(/(\d{2})(\d)/, "($1) $2").replace(/(\d{4})(\d)/, "$1-$2");
            }
            return v.replace(/(\d{2})(\d)/, "($1) $2").replace(/(\d{5})(\d)/, "$1-$2");
        },
        cep(v) {
            v = soDigitos(v).slice(0, 8);
            return v.replace(/(\d{5})(\d)/, "$1-$2");
        },
        cartao(v) {
            return soDigitos(v).slice(0, 19).replace(/(\d{4})(?=\d)/g, "$1 ");
        },
        validade(v) {
            v = soDigitos(v).slice(0, 4);
            return v.replace(/(\d{2})(\d)/, "$1/$2");
        }
    };

    /* ---------- Validações ---------- */
    function cpfValido(valor) {
        const cpf = soDigitos(valor);
        if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;

        const calc = (base) => {
            let soma = 0;
            for (let i = 0; i < base; i++) soma += Number(cpf[i]) * (base + 1 - i);
            const resto = (soma * 10) % 11;
            return resto === 10 ? 0 : resto;
        };
        return calc(9) === Number(cpf[9]) && calc(10) === Number(cpf[10]);
    }

    function emailValido(valor) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(String(valor).trim());
    }

    function luhn(numero) {
        const n = soDigitos(numero);
        if (n.length < 13) return false;
        let soma = 0;
        let dobrar = false;
        for (let i = n.length - 1; i >= 0; i--) {
            let d = Number(n[i]);
            if (dobrar) {
                d *= 2;
                if (d > 9) d -= 9;
            }
            soma += d;
            dobrar = !dobrar;
        }
        return soma % 10 === 0;
    }

    /* ---------- Carrinho e pedido ---------- */
    const itens = () => ler(K.carrinho, []);
    const subtotal = () => itens().reduce((s, i) => s + i.preco * i.qtd, 0);
    const frete = () => 0;
    const total = () => subtotal() + frete();

    function salvarItens(lista) {
        salvar(K.carrinho, lista);
        atualizarBadge();
    }

    function adicionarItem(item) {
        const lista = itens();
        const existente = lista.find((i) => i.id === item.id && i.peso === item.peso);
        if (existente) existente.qtd += item.qtd || 1;
        else lista.push(Object.assign({ qtd: 1 }, item));
        salvarItens(lista);
    }

    function slug(t) {
        return String(t).normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase()
            .replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");
    }

    /* Lê o produto do card clicado (páginas de produtos e Home) */
    function produtoDoCard(botao) {
        const card = botao.closest(".produto");
        if (!card) return null;
        const nomeEl = card.querySelector("h3, .produto__nome");
        const nome = card.dataset.nome || (nomeEl ? nomeEl.textContent.replace(/\s+/g, " ").trim() : "");
        const infoEl = card.querySelector(".informacao");
        const info = infoEl ? infoEl.textContent.trim() : "";
        let preco = parseFloat(card.dataset.preco);
        if (isNaN(preco)) {
            const m = ((card.querySelector(".preco") || {}).textContent || "").replace(/\./g, "").match(/(\d+),(\d{2})/);
            preco = m ? parseFloat(m[1] + "." + m[2]) : 0;
        }
        const imgEl = card.querySelector("img");
        const pesoM = info.match(/(\d+(?:,\d+)?\s?kg)/i);
        if (!nome || !preco) return null;
        return {
            id: card.dataset.id || slug(nome + " " + info),
            nome: nome,
            imagem: card.dataset.img || (imgEl ? imgEl.getAttribute("src") : ""),
            peso: card.dataset.peso || (pesoM ? pesoM[1].replace(/\s/g, "") : "Unidade"),
            preco: preco,
            qtd: 1
        };
    }

    document.addEventListener("click", (e) => {
        const botao = e.target.closest(".add-carrinho, .comprar, .btn-comprar");
        if (!botao) return;
        // Produto com tela de compra própria: "Comprar" abre essa tela (produtos.js)
        if (botao.dataset.href) return;
        const item = produtoDoCard(botao);
        if (!item) return;
        adicionarItem(item);

        // "Comprar": vai direto para a compra (dados da entrega)
        if (!botao.classList.contains("add-carrinho")) {
            window.location.href = "checkout.php";
            return;
        }

        // "Adicionar ao carrinho": só adiciona e avisa
        if (!botao.dataset.original) botao.dataset.original = botao.innerHTML;
        botao.textContent = "Adicionado ✓";
        clearTimeout(botao._t);
        botao._t = setTimeout(() => { botao.innerHTML = botao.dataset.original; }, 1200);
    });

    function atualizarBadge() {
        const badge = document.getElementById("cartCount");
        if (!badge) return;
        const qtd = itens().reduce((s, i) => s + i.qtd, 0);
        badge.textContent = qtd;
        badge.classList.toggle("is-on", qtd > 0);
    }

    /* ---------- Datas ---------- */
    function somarDiasUteis(data, dias) {
        const d = new Date(data);
        let restantes = dias;
        while (restantes > 0) {
            d.setDate(d.getDate() + 1);
            const dia = d.getDay();
            if (dia !== 0 && dia !== 6) restantes--;
        }
        return d;
    }
    const dataBR = (d) => new Date(d).toLocaleDateString("pt-BR");

    /* ---------- Etapas ---------- */
    function renderEtapas(atual) {
        const alvo = document.getElementById("etapas");
        if (!alvo) return;
        const nomes = ["Dados", "Revisão", "Pagamento", "Concluído"];
        alvo.className = "etapas";
        alvo.setAttribute("aria-label", "Etapas da compra");
        alvo.innerHTML = nomes.map((nome, i) => {
            const n = i + 1;
            const estado = n < atual ? "is-feita" : (n === atual ? "is-atual" : "");
            const marca = n < atual
                ? '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.500 4.500L19 7.500"/></svg>'
                : n;
            return '<li class="etapas__item ' + estado + '"' + (n === atual ? ' aria-current="step"' : "") + '>' +
                   '<span class="etapas__bolinha">' + marca + '</span>' +
                   '<span class="etapas__nome">' + nome + '</span></li>';
        }).join("");
    }

    /* ---------- Resumo lateral ---------- */
    function renderResumo(botaoHTML) {
        const alvo = document.getElementById("resumoPedido");
        if (!alvo) return;

        const lista = itens().map((i) =>
            '<div class="resumo__item">' +
              '<div class="resumo__img"><img src="' + esc(i.imagem) + '" alt=""></div>' +
              '<div class="resumo__nome"><strong>' + esc(i.nome) + '</strong>' +
              '<span>' + esc(i.peso) + ' × ' + i.qtd + '</span></div>' +
              '<strong class="resumo__preco">' + moeda(i.preco * i.qtd) + '</strong>' +
            '</div>'
        ).join("");

        alvo.innerHTML =
            '<section class="painel resumo" aria-label="Resumo do pedido">' +
              '<h2 class="painel__titulo">' +
                '<svg viewBox="0 0 36 30" width="30" height="26" fill="none" stroke="#ff6a00" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1.5 2h5l3 15h18l4-11H9"/><path d="M8 10h24M9 17l1 5h17"/><path d="M14 7v10M20 7v10M26 7v10" stroke-width="2"/><circle cx="12" cy="26" r="2" fill="#ff6a00"/><circle cx="26" cy="26" r="2" fill="#ff6a00"/></svg>' +
                'Resumo do pedido</h2>' +
              '<div class="resumo__caixa">' + lista +
                '<div class="resumo__linhas">' +
                  '<div class="resumo__linha"><span>Subtotal</span><strong>' + moeda(subtotal()) + '</strong></div>' +
                  '<div class="resumo__linha"><span>Frete</span><strong class="verde">Grátis</strong></div>' +
                  '<div class="resumo__linha" id="linhaJuros" hidden><span>Juros</span><strong id="valorJuros"></strong></div>' +
                '</div>' +
                '<div class="resumo__total"><span>Total</span><strong id="resumoTotal">' + moeda(total()) + '</strong></div>' +
              '</div>' + (botaoHTML || "") +
            '</section>';
    }

    /* ---------- Proteção de páginas ---------- */
    function exigirCarrinho() {
        if (itens().length === 0) {
            window.location.replace("produtoscao.php");
            return false;
        }
        return true;
    }

    function exigirPedido() {
        if (!exigirCarrinho()) return null;
        const pedido = ler(K.pedido, null);
        if (!pedido || !pedido.cliente || !pedido.endereco) {
            window.location.replace("checkout.php");
            return null;
        }
        return pedido;
    }

    function gerarNumeroPedido() {
        const t = String(Date.now()).slice(-6);
        const r = String(Math.floor(Math.random() * 100)).padStart(2, "0");
        return "PS" + t + r;
    }

    /* ---------- Conclusão do pedido ---------- */
    function finalizarPedido(pagamento, totalPago) {
        const base = ler(K.pedido, null);
        if (!base) return;

        const pedido = {
            numero: base.numero || gerarNumeroPedido(),
            criadoEm: new Date().toISOString(),
            cliente: base.cliente,
            endereco: base.endereco,
            itens: itens(),
            subtotal: subtotal(),
            frete: frete(),
            total: typeof totalPago === "number" ? totalPago : total(),
            pagamento: pagamento
        };

        salvar(K.ultimo, pedido);
        remover(K.carrinho);
        remover(K.pedido);

        // Registra o pedido no banco (se falhar, a compra segue normalmente para a confirmação)
        let redirecionou = false;
        const ir = () => { if (!redirecionou) { redirecionou = true; window.location.href = "pedido-confirmado.php"; } };
        try {
            fetch("api/pedido.php", {
                method: "POST",
                credentials: "same-origin",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(pedido)
            }).then(ir, ir);
            setTimeout(ir, 2500);
        } catch (e) {
            ir();
        }
    }

    function copiarTexto(texto, botao, rotuloOriginal) {
        const concluir = () => {
            if (!botao) return;
            botao.textContent = "Copiado ✓";
            setTimeout(() => { botao.textContent = rotuloOriginal; }, 1800);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(texto).then(concluir, () => fallback());
        } else {
            fallback();
        }
        function fallback() {
            const area = document.createElement("textarea");
            area.value = texto;
            area.style.position = "fixed";
            area.style.opacity = "0";
            document.body.appendChild(area);
            area.select();
            try { document.execCommand("copy"); concluir(); } catch (e) { /* ignora */ }
            document.body.removeChild(area);
        }
    }

    window.Loja = {
        K, PAGINAS_PAGAMENTO, NOMES_PAGAMENTO,
        ler, salvar, remover,
        moeda, esc, soDigitos, mascaras,
        cpfValido, emailValido, luhn,
        itens, subtotal, frete, total, salvarItens, adicionarItem,
        atualizarBadge, somarDiasUteis, dataBR,
        renderEtapas, renderResumo,
        exigirCarrinho, exigirPedido, gerarNumeroPedido,
        finalizarPedido, copiarTexto
    };

    document.addEventListener("DOMContentLoaded", atualizarBadge);
    window.addEventListener("pageshow", atualizarBadge);
    window.addEventListener("storage", atualizarBadge);
})();
