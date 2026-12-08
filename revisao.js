document.addEventListener("DOMContentLoaded", () => {
    const pedido = Loja.exigirPedido();
    if (!pedido) return;

    const $ = (id) => document.getElementById(id);
    const esc = Loja.esc;

    Loja.renderEtapas(2);
    Loja.renderResumo();

    /* ---------- Dados do cliente ---------- */
    const c = pedido.cliente;
    $("revCliente").innerHTML =
        "<strong>" + esc(c.nome) + "</strong>" +
        "<span>CPF: " + esc(c.cpf) + "</span>" +
        "<span>" + esc(c.email) + "</span>" +
        "<span>" + esc(c.tel) + "</span>";

    /* ---------- Endereço ---------- */
    const e = pedido.endereco;
    $("revEndereco").innerHTML =
        "<strong>" + esc(e.rua) + ", " + esc(e.numero) + (e.comp ? " — " + esc(e.comp) : "") + "</strong>" +
        "<span>" + esc(e.bairro) + "</span>" +
        "<span>" + esc(e.cidade) + " / " + esc(e.uf) + "</span>" +
        "<span>CEP " + esc(e.cep) + "</span>";

    /* ---------- Entrega ---------- */
    const previsaoMin = Loja.dataBR(Loja.somarDiasUteis(new Date(), 3));
    const previsaoMax = Loja.dataBR(Loja.somarDiasUteis(new Date(), 5));
    $("revEntrega").innerHTML =
        "<strong>Entrega rápida — Frete grátis</strong>" +
        "<span>Previsão: de " + previsaoMin + " a " + previsaoMax + " (após a confirmação do pagamento)</span>";

    /* ---------- Itens ---------- */
    $("revItens").innerHTML = Loja.itens().map((i) =>
        '<div class="rev-item">' +
          '<div class="resumo__img"><img src="' + esc(i.imagem) + '" alt=""></div>' +
          '<div class="resumo__nome"><strong>' + esc(i.nome) + "</strong>" +
          "<span>" + esc(i.peso) + "</span></div>" +
          '<span class="rev-item__qtd">Qtd: ' + i.qtd + "</span>" +
          '<strong class="resumo__preco">' + Loja.moeda(i.preco * i.qtd) + "</strong>" +
        "</div>"
    ).join("");

    /* ---------- Forma de pagamento ---------- */
    const formas = Array.from(document.querySelectorAll(".pag"));
    const metodoSalvo = Loja.ler(Loja.K.metodo, "pix");

    formas.forEach((forma) => {
        const radio = forma.querySelector("input");
        radio.checked = radio.value === metodoSalvo;
        forma.classList.toggle("is-active", radio.checked);

        radio.addEventListener("change", () => {
            formas.forEach((f) => f.classList.toggle("is-active", f.querySelector("input").checked));
            Loja.salvar(Loja.K.metodo, radio.value);
        });
    });

    /* ---------- Confirmação ---------- */
    const confirmar = $("confirmaDados");
    const erro = $("erroConfirma");

    confirmar.addEventListener("change", () => {
        if (confirmar.checked) erro.textContent = "";
    });

    $("btnConfirmar").addEventListener("click", () => {
        if (!confirmar.checked) {
            erro.textContent = "Confirme que os dados estão corretos para continuar.";
            confirmar.focus();
            return;
        }

        const escolhida = document.querySelector('.pag input:checked');
        const metodo = escolhida ? escolhida.value : "pix";

        const atual = Loja.ler(Loja.K.pedido, {});
        atual.numero = atual.numero || Loja.gerarNumeroPedido();
        atual.metodo = metodo;
        Loja.salvar(Loja.K.pedido, atual);
        Loja.salvar(Loja.K.metodo, metodo);

        window.location.href = Loja.PAGINAS_PAGAMENTO[metodo];
    });
});
