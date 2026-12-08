document.addEventListener("DOMContentLoaded", () => {
    const filtros = document.querySelectorAll(".filtro-checkbox");
    const produtos = document.querySelectorAll(".produto");
    const limparBotao = document.getElementById("limpar-filtros");
    const semResultados = document.getElementById("sem-resultados");

    const normalizar = (texto) => texto
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();

    // Lê os dados dos produtos e identifica os filtros.
    function obterDados(produto) {
        const informacao = normalizar(
            produto.querySelector(".informacao")?.textContent || ""
        );

        const categoria = normalizar(produto.dataset.categoria || "");

        const idade = normalizar(produto.dataset.idade || "") ||
            (informacao.includes("filhote") ? "filhote" :
             informacao.includes("senior") ? "senior" :
             informacao.includes("adult") ? "adulto" : "");

        const porte = normalizar(produto.dataset.porte || "") ||
            (informacao.includes("pequeno") ? "pequeno" :
             informacao.includes("grande") ? "grande" : "");

        const pesoInformacao = informacao.match(
            /(?:^|\s)(1|3|10|15)\s*kg\b/
        );

        const peso = normalizar(produto.dataset.kg || "") ||
            (pesoInformacao ? pesoInformacao[1] + "kg" : "");

        // Filtro "Castrado" (página de gatos)
        const caracteristica = normalizar(produto.dataset.caracteristica || "");

        return { categoria, idade, porte, kg: peso, caracteristica };
    }

    function aplicarFiltros() {
        const selecionados = {
            categoria: [],
            idade: [],
            porte: [],
            kg: [],
            caracteristica: []
        };

        filtros.forEach((filtro) => {
            if (filtro.checked) {
                const grupo = filtro.dataset.filtro;

                if (selecionados[grupo]) {
                    selecionados[grupo].push(normalizar(filtro.value));
                }
            }
        });

        let quantidadeVisivel = 0;

        produtos.forEach((produto) => {
            const dados = obterDados(produto);

            // Dentro do mesmo grupo, basta uma opção corresponder.
            // Entre grupos diferentes, todas as condições devem corresponder.
            const corresponde = Object.keys(selecionados).every((grupo) => {
                const opcoes = selecionados[grupo];

                return opcoes.length === 0 || opcoes.includes(dados[grupo]);
            });

            produto.hidden = !corresponde;

            if (corresponde) {
                quantidadeVisivel++;
            }
        });

        if (semResultados) {
            semResultados.hidden = quantidadeVisivel !== 0;
        }
    }

    filtros.forEach((filtro) => {
        filtro.addEventListener("change", aplicarFiltros);
    });

    if (limparBotao) {
        limparBotao.addEventListener("click", () => {
            filtros.forEach((filtro) => {
                filtro.checked = false;
            });

            aplicarFiltros();
        });
    }

    aplicarFiltros();

    // Botões "Comprar" com tela própria abrem a tela de compra;
    // os demais são tratados pelo carrinho (loja.js).
    document.querySelectorAll(".comprar[data-href]").forEach((botao) => {
        botao.addEventListener("click", () => {
            window.location.href = botao.dataset.href;
        });
    });
});
