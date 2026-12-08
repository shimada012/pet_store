/* Tela do carrinho: lista os itens, permite alterar quantidades e segue para o checkout. */
document.addEventListener("DOMContentLoaded", () => {
    const QTD_MAX = 99;
    const $ = (id) => document.getElementById(id);

    function render() {
        const lista = Loja.itens();
        const tem = lista.length > 0;
        $("cartVazio").hidden = tem;
        $("cartLayout").hidden = !tem;
        $("cartSub").hidden = !tem;
        Loja.atualizarBadge();
        if (!tem) return;

        $("cartItens").innerHTML = lista.map((i, n) =>
            '<div class="cart-item" data-n="' + n + '">' +
              '<div class="resumo__img"><img src="' + Loja.esc(i.imagem) + '" alt=""></div>' +
              '<div class="resumo__nome"><strong>' + Loja.esc(i.nome) + '</strong>' +
                '<span>' + Loja.esc(i.peso) + ' • ' + Loja.moeda(i.preco) + ' un.</span></div>' +
              '<div class="qtd">' +
                '<button type="button" data-acao="menos" aria-label="Diminuir quantidade">−</button>' +
                '<span>' + i.qtd + '</span>' +
                '<button type="button" data-acao="mais" aria-label="Aumentar quantidade">+</button>' +
              '</div>' +
              '<strong class="resumo__preco">' + Loja.moeda(i.preco * i.qtd) + '</strong>' +
              '<button type="button" class="cart-remover" data-acao="remover" aria-label="Remover ' + Loja.esc(i.nome) + '">✕</button>' +
            '</div>'
        ).join("");

        Loja.renderResumo('<a class="btn-primario cart-finalizar" href="checkout.php">Finalizar compra</a>');
    }

    $("cartItens").addEventListener("click", (e) => {
        const b = e.target.closest("button[data-acao]");
        if (!b) return;
        const lista = Loja.itens();
        const n = Number(b.closest(".cart-item").dataset.n);
        const item = lista[n];
        if (!item) return;
        if (b.dataset.acao === "mais") item.qtd = Math.min(QTD_MAX, item.qtd + 1);
        else if (b.dataset.acao === "menos" && item.qtd > 1) item.qtd -= 1;
        else lista.splice(n, 1); // "−" com 1 unidade ou ✕ remove o item
        Loja.salvarItens(lista);
        render();
    });

    $("btnLimpar").addEventListener("click", () => {
        Loja.salvarItens([]);
        render();
    });

    render();
});
