document.addEventListener("DOMContentLoaded", () => {
    const pedido = Loja.ler(Loja.K.ultimo, null);

    if (!pedido) {
        window.location.replace("produtoscao.php");
        return;
    }

    const $ = (id) => document.getElementById(id);
    const esc = Loja.esc;

    Loja.renderEtapas(5); // todas as etapas concluídas
    Loja.atualizarBadge();

    const pag = pedido.pagamento;
    const aguardando = pag.status === "aguardando";

    /* ---------- Cabeçalho ---------- */
    $("confTitulo").textContent = aguardando
        ? "Pedido realizado! Falta pagar o boleto"
        : "Pagamento confirmado! Obrigado pela compra";

    $("confSub").textContent = aguardando
        ? "Assim que o pagamento do boleto for identificado, vamos separar o seu pedido."
        : "Seu pedido já está sendo preparado com todo o carinho para o seu pet.";

    $("confNumero").textContent = "#" + pedido.numero;
    $("confEmail").textContent = pedido.cliente.email;

    const status = $("confStatus");
    status.textContent = aguardando ? "Aguardando pagamento" : "Pagamento aprovado";
    status.classList.toggle("is-aguardando", aguardando);

    /* ---------- Entrega ---------- */
    const base = aguardando ? new Date(pag.vencimento) : new Date(pedido.criadoEm);
    const min = Loja.dataBR(Loja.somarDiasUteis(base, 3));
    const max = Loja.dataBR(Loja.somarDiasUteis(base, 5));
    $("confPrevisao").textContent = aguardando
        ? "Entrega entre " + min + " e " + max + ", se o boleto for pago até o vencimento."
        : "Entrega prevista entre " + min + " e " + max + ".";

    /* ---------- Pagamento ---------- */
    let detalhe = "<strong>" + esc(pag.rotulo) + "</strong>";
    if (pag.metodo === "credito") {
        detalhe += "<span>" + esc(pag.bandeira) + " final " + esc(pag.final) + "</span>" +
                   "<span>" + pag.parcelas + "x de " + Loja.moeda(pag.valorParcela) +
                   (pag.parcelas > 3 ? " (com juros)" : " sem juros") + "</span>";
    } else if (pag.metodo === "pix") {
        detalhe += "<span>Pagamento aprovado na hora</span>";
    } else {
        detalhe += "<span>Vencimento em " + Loja.dataBR(pag.vencimento) + "</span>";
    }
    $("confPagamento").innerHTML = detalhe;

    /* ---------- Cliente e endereço ---------- */
    const c = pedido.cliente;
    const e = pedido.endereco;

    $("confCliente").innerHTML =
        "<strong>" + esc(c.nome) + "</strong>" +
        "<span>" + esc(c.email) + "</span>" +
        "<span>" + esc(c.tel) + "</span>";

    $("confEndereco").innerHTML =
        "<strong>" + esc(e.rua) + ", " + esc(e.numero) + (e.comp ? " — " + esc(e.comp) : "") + "</strong>" +
        "<span>" + esc(e.bairro) + " — " + esc(e.cidade) + "/" + esc(e.uf) + "</span>" +
        "<span>CEP " + esc(e.cep) + "</span>";

    /* ---------- Itens e totais ---------- */
    $("confItens").innerHTML = pedido.itens.map((i) =>
        '<div class="rev-item">' +
          '<div class="resumo__img"><img src="' + esc(i.imagem) + '" alt=""></div>' +
          '<div class="resumo__nome"><strong>' + esc(i.nome) + "</strong><span>" + esc(i.peso) + "</span></div>" +
          '<span class="rev-item__qtd">Qtd: ' + i.qtd + "</span>" +
          '<strong class="resumo__preco">' + Loja.moeda(i.preco * i.qtd) + "</strong>" +
        "</div>"
    ).join("");

    $("confSubtotal").textContent = Loja.moeda(pedido.subtotal);
    const juros = pedido.total - pedido.subtotal - pedido.frete;
    if (juros > 0.005) {
        $("confJurosLinha").hidden = false;
        $("confJuros").textContent = Loja.moeda(juros);
    }
    $("confTotal").textContent = Loja.moeda(pedido.total);

    $("btnImprimirPedido").addEventListener("click", () => window.print());
});
