document.addEventListener("DOMContentLoaded", () => {
    const CHAVE_CARRINHO = "petstore_carrinho";
    const QTD_MAX = 10;

    const PRODUTO = {
        id: "racao-frango-arroz-vegetais-filhotes-pequeno",
        nome: "Ração PetStore Frango, Arroz e Vegetais",
        imagem: "img/produtos/peqcard1.png"
    };

    const $ = (id) => document.getElementById(id);

    const moeda = (valor) =>
        "R$ " + valor.toFixed(2).replace(".", ",");

    /* ---------- Carrinho (localStorage) ---------- */
    function lerCarrinho() {
        try {
            const dados = JSON.parse(localStorage.getItem(CHAVE_CARRINHO));
            return Array.isArray(dados) ? dados : [];
        } catch (e) {
            return [];
        }
    }

    function salvarCarrinho(itens) {
        try {
            localStorage.setItem(CHAVE_CARRINHO, JSON.stringify(itens));
        } catch (e) { /* sem armazenamento disponível */ }
    }

    function atualizarBadge() {
        const badge = $("cartCount");
        if (!badge) return;

        const total = lerCarrinho().reduce((soma, item) => soma + item.qtd, 0);
        badge.textContent = total;
        badge.classList.toggle("is-on", total > 0);
    }

    /* ---------- Galeria ---------- */
    const miniaturas = Array.from(document.querySelectorAll(".thumb"));
    const fotoPrincipal = $("fotoPrincipal");
    let indiceFoto = 0;

    function aplicarZoom(img, zoom, x, y) {
        img.style.transformOrigin = x + "% " + y + "%";
        img.style.transform = "scale(" + zoom + ")";
    }

    miniaturas.forEach((thumb) => {
        const img = thumb.querySelector("img");
        // Miniaturas já mostram o recorte correspondente
        const zoomMini = 1 + (parseFloat(thumb.dataset.zoom) - 1) * 0.85;
        aplicarZoom(img, zoomMini, thumb.dataset.x, thumb.dataset.y);
    });

    function selecionarFoto(indice) {
        indiceFoto = (indice + miniaturas.length) % miniaturas.length;

        miniaturas.forEach((thumb, i) => {
            thumb.classList.toggle("is-active", i === indiceFoto);
        });

        const alvo = miniaturas[indiceFoto];
        aplicarZoom(
            fotoPrincipal,
            parseFloat(alvo.dataset.zoom),
            alvo.dataset.x,
            alvo.dataset.y
        );
    }

    miniaturas.forEach((thumb, i) => {
        thumb.addEventListener("click", () => selecionarFoto(i));
    });
    $("thumbCima").addEventListener("click", () => selecionarFoto(indiceFoto - 1));
    $("thumbBaixo").addEventListener("click", () => selecionarFoto(indiceFoto + 1));

    /* ---------- Tamanho e quantidade ---------- */
    const opcoes = Array.from(document.querySelectorAll(".tamanho__opcao"));
    const qtdInput = $("qtdInput");

    let selecionado = opcoes.find((o) => o.classList.contains("is-active")) || opcoes[0];
    let quantidade = 1;

    function atualizarValores() {
        const unitario = parseFloat(selecionado.dataset.preco);

        $("precoUnit").textContent = moeda(unitario);
        $("precoParcela").innerHTML =
            "ou em até 3x de <strong>" + moeda(unitario / 3) + "</strong> sem juros";

        qtdInput.value = quantidade;
    }

    opcoes.forEach((opcao) => {
        opcao.addEventListener("click", () => {
            opcoes.forEach((o) => {
                o.classList.remove("is-active");
                o.setAttribute("aria-pressed", "false");
            });
            opcao.classList.add("is-active");
            opcao.setAttribute("aria-pressed", "true");
            selecionado = opcao;
            atualizarValores();
        });
    });

    $("qtdMenos").addEventListener("click", () => {
        if (quantidade > 1) {
            quantidade--;
            atualizarValores();
        }
    });

    $("qtdMais").addEventListener("click", () => {
        if (quantidade < QTD_MAX) {
            quantidade++;
            atualizarValores();
        }
    });

    /* ---------- Adicionar ao carrinho ---------- */
    function adicionarAoCarrinho() {
        const itens = lerCarrinho();
        const peso = selecionado.dataset.peso;
        const existente = itens.find((i) => i.id === PRODUTO.id && i.peso === peso);

        if (existente) {
            existente.qtd += quantidade;
        } else {
            itens.push({
                id: PRODUTO.id,
                nome: PRODUTO.nome,
                imagem: PRODUTO.imagem,
                peso: peso,
                preco: parseFloat(selecionado.dataset.preco),
                qtd: quantidade
            });
        }

        salvarCarrinho(itens);
        atualizarBadge();
    }

    const btnAdicionar = $("btnAdicionar");
    const btnAdicionarTxt = $("btnAdicionarTxt");
    let timerBotao;

    btnAdicionar.addEventListener("click", () => {
        adicionarAoCarrinho();

        btnAdicionarTxt.textContent = "Adicionado ao carrinho ✓";
        clearTimeout(timerBotao);
        timerBotao = setTimeout(() => {
            btnAdicionarTxt.textContent = "Adicionar ao carrinho";
        }, 1800);
    });

    /* ---------- Descrição completa ---------- */
    const descToggle = $("descToggle");
    const descCorpo = $("descCorpo");

    descToggle.addEventListener("click", () => {
        const aberto = descToggle.getAttribute("aria-expanded") === "true";
        descToggle.setAttribute("aria-expanded", String(!aberto));
        descCorpo.hidden = aberto;
    });

    /* ---------- Início ---------- */
    atualizarValores();
    atualizarBadge();
});
