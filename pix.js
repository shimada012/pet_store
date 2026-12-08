document.addEventListener("DOMContentLoaded", () => {
    const pedido = Loja.exigirPedido();
    if (!pedido) return;

    const $ = (id) => document.getElementById(id);

    Loja.renderEtapas(3);
    Loja.renderResumo();

    const valor = Loja.total();
    $("pixValor").textContent = Loja.moeda(valor);

    /* ---------- Código Pix (copia e cola) ---------- */
    function crc16(texto) {
        let crc = 0xFFFF;
        for (let i = 0; i < texto.length; i++) {
            crc ^= texto.charCodeAt(i) << 8;
            for (let b = 0; b < 8; b++) {
                crc = (crc & 0x8000) ? ((crc << 1) ^ 0x1021) & 0xFFFF : (crc << 1) & 0xFFFF;
            }
        }
        return crc.toString(16).toUpperCase().padStart(4, "0");
    }

    const campo = (id, conteudo) => id + String(conteudo.length).padStart(2, "0") + conteudo;

    function montarPix(chave, txid, valorPix) {
        const conta = campo("00", "br.gov.bcb.pix") + campo("01", chave);
        const base =
            campo("00", "01") +
            campo("26", conta) +
            campo("52", "0000") +
            campo("53", "986") +
            campo("54", valorPix.toFixed(2)) +
            campo("58", "BR") +
            campo("59", "PETSTORE") +
            campo("60", "SAO PAULO") +
            campo("62", campo("05", txid)) +
            "6304";
        return base + crc16(base);
    }

    // Chave fictícia (demonstração): nenhum pagamento real é gerado
    const pedidoSalvo = Loja.ler(Loja.K.pedido, {});
    if (!pedidoSalvo.pix || pedidoSalvo.pix.valor !== valor) {
        const aleatorio = Array.from({ length: 12 }, () => Math.floor(Math.random() * 16).toString(16)).join("");
        const chave = "00000000-0000-4000-8000-" + aleatorio;
        const txid = (pedidoSalvo.numero || "PS") + Date.now().toString().slice(-8);
        pedidoSalvo.pix = {
            valor: valor,
            codigo: montarPix(chave, txid, valor),
            expira: Date.now() + 30 * 60 * 1000
        };
        Loja.salvar(Loja.K.pedido, pedidoSalvo);
    }
    const pix = pedidoSalvo.pix;

    $("pixCodigo").value = pix.codigo;

    /* ---------- QR Code ---------- */
    function desenharQr(texto) {
        const alvo = $("pixQr");
        if (typeof qrcode !== "function") {
            alvo.innerHTML = '<p class="qr__falha">Não foi possível carregar o QR Code. Use o código “copia e cola” abaixo.</p>';
            return;
        }

        const qr = qrcode(0, "M");
        qr.addData(texto);
        qr.make();

        const n = qr.getModuleCount();
        const margem = 2;
        const tamanho = n + margem * 2;
        let retangulos = "";

        for (let l = 0; l < n; l++) {
            for (let c = 0; c < n; c++) {
                if (qr.isDark(l, c)) {
                    retangulos += '<rect x="' + (c + margem) + '" y="' + (l + margem) + '" width="1" height="1"/>';
                }
            }
        }

        alvo.innerHTML =
            '<svg viewBox="0 0 ' + tamanho + " " + tamanho + '" shape-rendering="crispEdges" role="img" aria-label="QR Code Pix">' +
            '<rect width="100%" height="100%" fill="#fff"/><g fill="#1b1b1b">' + retangulos + "</g></svg>";
    }
    desenharQr(pix.codigo);

    /* ---------- Copiar ---------- */
    $("btnCopiarPix").addEventListener("click", (e) => {
        Loja.copiarTexto(pix.codigo, e.currentTarget, "Copiar código");
    });

    /* ---------- Contagem regressiva ---------- */
    const tempo = $("pixTempo");
    const caixaTempo = $("pixTimer");
    const btnPaguei = $("btnPaguei");
    let intervalo;

    function atualizarTempo() {
        const restante = pix.expira - Date.now();

        if (restante <= 0) {
            clearInterval(intervalo);
            tempo.textContent = "00:00";
            caixaTempo.classList.add("is-expirado");
            $("pixExpirado").hidden = false;
            btnPaguei.disabled = true;
            return;
        }

        const min = String(Math.floor(restante / 60000)).padStart(2, "0");
        const seg = String(Math.floor((restante % 60000) / 1000)).padStart(2, "0");
        tempo.textContent = min + ":" + seg;
    }

    atualizarTempo();
    intervalo = setInterval(atualizarTempo, 1000);

    $("btnNovoPix").addEventListener("click", () => {
        const atual = Loja.ler(Loja.K.pedido, {});
        delete atual.pix;
        Loja.salvar(Loja.K.pedido, atual);
        window.location.reload();
    });

    /* ---------- Confirmar pagamento (simulação) ---------- */
    btnPaguei.addEventListener("click", () => {
        btnPaguei.disabled = true;
        btnPaguei.textContent = "Verificando pagamento…";

        setTimeout(() => {
            Loja.finalizarPedido({
                metodo: "pix",
                status: "pago",
                rotulo: "Pix"
            }, valor);
        }, 1600);
    });
});
