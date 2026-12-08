document.addEventListener("DOMContentLoaded", () => {
    if (!Loja.exigirCarrinho()) return;

    Loja.renderEtapas(1);
    Loja.renderResumo();

    const $ = (id) => document.getElementById(id);
    const form = $("formCheckout");

    const campos = {
        nome: { el: $("nome"), validar: (v) => v.trim().split(/\s+/).length >= 2 && v.trim().length >= 5 ? "" : "Informe seu nome completo." },
        cpf: { el: $("cpf"), mascara: Loja.mascaras.cpf, validar: (v) => Loja.cpfValido(v) ? "" : "Informe um CPF válido." },
        email: { el: $("email"), validar: (v) => Loja.emailValido(v) ? "" : "Informe um e-mail válido." },
        tel: { el: $("tel"), mascara: Loja.mascaras.telefone, validar: (v) => { const n = Loja.soDigitos(v); return n.length === 10 || n.length === 11 ? "" : "Informe um telefone com DDD."; } },
        cep: { el: $("cep"), mascara: Loja.mascaras.cep, validar: (v) => Loja.soDigitos(v).length === 8 ? "" : "Informe um CEP com 8 dígitos." },
        rua: { el: $("rua"), validar: (v) => v.trim().length >= 3 ? "" : "Informe a rua ou avenida." },
        numero: { el: $("numero"), validar: (v) => $("semNumero").checked || v.trim() ? "" : "Informe o número ou marque “Sem número”." },
        bairro: { el: $("bairro"), validar: (v) => v.trim().length >= 2 ? "" : "Informe o bairro." },
        cidade: { el: $("cidade"), validar: (v) => v.trim().length >= 2 ? "" : "Informe a cidade." },
        uf: { el: $("uf"), validar: (v) => v ? "" : "Selecione o estado." }
    };

    function mostrarErro(campo, mensagem) {
        const caixa = campo.el.closest(".campo");
        const aviso = caixa.querySelector(".campo__erro");
        caixa.classList.toggle("is-erro", Boolean(mensagem));
        aviso.textContent = mensagem;
        campo.el.setAttribute("aria-invalid", mensagem ? "true" : "false");
    }

    function validarCampo(campo) {
        const mensagem = campo.validar(campo.el.value);
        mostrarErro(campo, mensagem);
        return !mensagem;
    }

    Object.values(campos).forEach((campo) => {
        if (campo.mascara) {
            campo.el.addEventListener("input", () => {
                campo.el.value = campo.mascara(campo.el.value);
            });
        }
        campo.el.addEventListener("blur", () => {
            if (campo.el.value !== "" || campo.el.closest(".campo").classList.contains("is-erro")) {
                validarCampo(campo);
            }
        });
        campo.el.addEventListener("input", () => {
            if (campo.el.closest(".campo").classList.contains("is-erro")) validarCampo(campo);
        });
    });

    /* ---------- Sem número ---------- */
    $("semNumero").addEventListener("change", (e) => {
        campos.numero.el.disabled = e.target.checked;
        if (e.target.checked) campos.numero.el.value = "";
        validarCampo(campos.numero);
    });

    /* ---------- Busca de CEP (ViaCEP) ---------- */
    const statusCep = $("statusCep");
    let ultimoCep = "";

    async function buscarCep() {
        const cep = Loja.soDigitos(campos.cep.el.value);
        if (cep.length !== 8 || cep === ultimoCep) return;
        ultimoCep = cep;

        statusCep.textContent = "Buscando endereço…";
        statusCep.className = "campo__dica";

        try {
            const resposta = await fetch("https://viacep.com.br/ws/" + cep + "/json/");
            const dados = await resposta.json();

            if (dados.erro) {
                statusCep.textContent = "CEP não encontrado. Preencha o endereço manualmente.";
                statusCep.className = "campo__dica is-aviso";
                return;
            }

            if (dados.logradouro) campos.rua.el.value = dados.logradouro;
            if (dados.bairro) campos.bairro.el.value = dados.bairro;
            if (dados.localidade) campos.cidade.el.value = dados.localidade;
            if (dados.uf) campos.uf.el.value = dados.uf;

            ["rua", "bairro", "cidade", "uf"].forEach((k) => {
                if (campos[k].el.value) mostrarErro(campos[k], "");
            });

            statusCep.textContent = "Endereço encontrado. Confira e informe o número.";
            statusCep.className = "campo__dica is-ok";
            (campos.rua.el.value ? campos.numero.el : campos.rua.el).focus();
        } catch (e) {
            statusCep.textContent = "Não foi possível buscar o CEP agora. Preencha o endereço manualmente.";
            statusCep.className = "campo__dica is-aviso";
        }
    }

    campos.cep.el.addEventListener("input", buscarCep);

    /* ---------- Cliente logado: nome, e-mail e telefone já vêm preenchidos (CPF fica vazio) ---------- */
    const logado = window.PS_CLIENTE;
    if (logado) {
        campos.nome.el.value = logado.nome || "";
        campos.email.el.value = logado.email || "";
        campos.tel.el.value = logado.tel ? Loja.mascaras.telefone(logado.tel) : "";
    }

    /* ---------- Preenche se o cliente voltou para editar ---------- */
    const anterior = Loja.ler(Loja.K.pedido, null);
    if (anterior && anterior.cliente && anterior.endereco) {
        const c = anterior.cliente;
        const e = anterior.endereco;
        campos.nome.el.value = c.nome || campos.nome.el.value;
        campos.cpf.el.value = c.cpf || "";
        campos.email.el.value = c.email || campos.email.el.value;
        campos.tel.el.value = c.tel || campos.tel.el.value;
        campos.cep.el.value = e.cep || "";
        campos.rua.el.value = e.rua || "";
        campos.bairro.el.value = e.bairro || "";
        campos.cidade.el.value = e.cidade || "";
        campos.uf.el.value = e.uf || "";
        $("comp").value = e.comp || "";
        if (e.semNumero) {
            $("semNumero").checked = true;
            campos.numero.el.disabled = true;
        } else {
            campos.numero.el.value = e.numero || "";
        }
        ultimoCep = Loja.soDigitos(e.cep);
    }

    /* Logado: nome e e-mail sempre são os da conta (CPF fica para o cliente preencher) */
    if (logado) {
        if (logado.nome) campos.nome.el.value = logado.nome;
        if (logado.email) campos.email.el.value = logado.email;
        if (!campos.tel.el.value && logado.tel) campos.tel.el.value = Loja.mascaras.telefone(logado.tel);
    }

    /* ---------- Envio ---------- */
    form.addEventListener("submit", (ev) => {
        ev.preventDefault();

        let primeiroInvalido = null;
        Object.values(campos).forEach((campo) => {
            if (!validarCampo(campo) && !primeiroInvalido) primeiroInvalido = campo.el;
        });

        if (primeiroInvalido) {
            primeiroInvalido.focus();
            return;
        }

        const pedidoAnterior = Loja.ler(Loja.K.pedido, {}) || {};

        Loja.salvar(Loja.K.pedido, {
            numero: pedidoAnterior.numero || "",
            cliente: {
                nome: campos.nome.el.value.trim(),
                cpf: campos.cpf.el.value,
                email: campos.email.el.value.trim(),
                tel: campos.tel.el.value
            },
            endereco: {
                cep: campos.cep.el.value,
                rua: campos.rua.el.value.trim(),
                numero: $("semNumero").checked ? "S/N" : campos.numero.el.value.trim(),
                semNumero: $("semNumero").checked,
                comp: $("comp").value.trim(),
                bairro: campos.bairro.el.value.trim(),
                cidade: campos.cidade.el.value.trim(),
                uf: campos.uf.el.value
            }
        });

        window.location.href = "revisao.php";
    });
});
