<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Produtos para cães</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="produtos.css">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px"></a>
       <?php include __DIR__ . '/nav.php'; ?>
    </header>

  <!-- PÔSTER -->
  <section class="poster poster--cao">
        <div class="poster-conteudo">
            <div class="poster-texto">
                <img src="img/produtos/logo2.png" alt="PetStore">
                <p><strong>Máximo cuidado,</strong> nos mínimos detalhes</p>
            </div>
            <div class="poster-produtos">
                <img class="racao" src="img/produtos/10kgfrangoearroz.png" alt="Ração">
                <img class="banho" src="img/produtos/banhoseco.png" alt="Banho seco">
                <img class="cama" src="img/produtos/cama.png" alt="Cama">
                <img class="cachorro" src="img/produtos/cachorro.png" alt="Cachorro">
                <img class="brinquedo" src="img/produtos/brinq_pelucia_verde.png" alt="Brinquedo">
            </div>
        </div>
    </section>

  <main class="conteudo">
    <div class="secao-catalogo">
        <div class="catalogo-layout">
            <aside class="filtros">
                <div class="filtros-topo">
                    <h2><span>☰</span> Filtrar produtos</h2>
                    <button type="button" id="limpar-filtros">Limpar</button>
                </div>

                <div class="grupo-filtro">
                    <h3>Categoria</h3>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="categoria" value="racao"> Rações</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="categoria" value="higiene"> Higiene</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="categoria" value="acessorios"> Acessórios</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="categoria" value="brinquedos"> Brinquedos</label>
                </div>

                <div class="grupo-filtro">
                    <h3>Idade do pet</h3>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="idade" value="filhote"> Filhote</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="idade" value="adulto"> Adulto</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="idade" value="senior"> Sênior</label>
                </div>

                <div class="grupo-filtro">
                    <h3>Porte</h3>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="porte" value="pequeno"> Pequeno porte</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="porte" value="grande"> Grande porte</label>
                </div>

                <div class="grupo-filtro">
                    <h3>Peso da embalagem</h3>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="kg" value="1kg"> 1 kg</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="kg" value="3kg"> 3 kg</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="kg" value="10kg"> 10 kg</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="kg" value="15kg"> 15 kg</label>
                </div>
            </aside>

            <div class="area-produtos">
                <div class="barra-produtos">
                    <div>
                        <h2>Nossos produtos</h2>
                        <p>Confira nossa seleção para seu pet.</p>
                    </div>
                </div>

                <!-- PRODUTOS -->
        <div class="produtos">

            <div class="produto" data-categoria="racao" data-id="racao-frango-arroz-vegetais-filhotes-pequeno" data-peso="1 kg" data-img="img/produtos/peqcard1.png">
                <div class="imagem-produto">
                    <img src="img/produtos/peqcard1.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Frango, Arroz e Vegetais</h3>
                <p class="informacao">1kg • Cães Filhotes - Pequeno</p>
                <strong class="preco">R$ 24,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar" data-href="compra.php">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/peqcard2.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Carne e Frango</h3>
                <p class="informacao">1kg • Cães Filhotes - Pequeno</p>
                <strong class="preco">R$ 24,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/adulto1kg.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Salmão e <br> Arroz</h3>
                <p class="informacao">1kg • Cães Adultos - Pequeno</p>
                <strong class="preco">R$ 24,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/adulto1kg2.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Cordeiro e Vegetais</h3>
                <p class="informacao">1kg • Cães Adultos - Pequeno</p>
                <strong class="preco">R$ 24,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/seniorpeq1.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Cordeiro e Vegetais</h3>
                <p class="informacao">1kg • Cães Senior - Pequeno</p>
                <strong class="preco">R$ 24,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/seniorpeq2.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Carne e Vegetais</h3>
                <p class="informacao">1kg • Cães Senior - Pequeno</p>
                <strong class="preco">R$ 24,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card7peq.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Carne e Frango</h3>
                <p class="informacao">3kg • Cães Filhotes - Pequenos</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card8peq.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Batata Doce e Vegetais</h3>
                <p class="informacao">3kg • Cães Filhotes - Pequenos</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/cavalier3kg.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Carne e Frango</h3>
                <p class="informacao">3kg • Cães Adultos - Pequeno</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card11peq.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Cordeiro e Vegetais</h3>
                <p class="informacao">3kg • Cães Adultos - Pequenos</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/senior023kg.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Carne e Frango</h3>
                <p class="informacao">3kg • Cães Senior - Pequeno</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/seniorcava.png"
                        alt="Ração Premium Porte Pequeno">
                </div>

                <h3>Ração PetStore Carne e Frango</h3>
                <p class="informacao">3kg • Cães Senior - Pequeno</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
                        <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card14peq.png"
                         alt="Ração Premium Porte Pequeno">
                </div>

                <h3>
                    Ração PetStore Cordeiro e Vegetais
                </h3>

                <p class="informacao">
                    10kg • Cães Filhotes - Pequeno
                </p>

                <strong class="preco">
                    R$ 109,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card15peq.png"
                         alt="Ração Premium Porte Pequeno">
                </div>

                <h3>
                    Ração PetStore Salmão e <br> Arroz
                </h3>

                <p class="informacao">
                    10kg • Cães Adulto - Pequeno
                </p>

                <strong class="preco">
                    R$ 109,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card16peq.png"
                         alt="Ração Premium Porte Pequeno">
                </div>

                <h3>
                    Ração PetStore Carne e Frango
                </h3>

                <p class="informacao">
                    10kg • Cães Adulto - Pequeno
                </p>

                <strong class="preco">
                    R$ 109,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card17peq.png"
                         alt="Ração Premium Porte Pequeno">
                </div>

                <h3>
                    Ração PetStore Cordeiro e Vegetais
                </h3>

                <p class="informacao">
                    10kg • Cães Adultos - Pequeno
                </p>

                <strong class="preco">
                    R$ 109,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card18peq.png"
                         alt="Ração Premium Porte Pequeno">
                </div>

                <h3>
                    Ração PetStore Carne e Vegetais
                </h3>

                <p class="informacao">
                    10kg • Cães Senior - Pequeno
                </p>

                <strong class="preco">
                    R$ 109,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card19peq.png"
                         alt="Ração Premium Porte Pequeno">
                </div>

                <h3>
                    Ração PetStore Salmão, Arroz e Vegetais
                </h3>

                <p class="informacao">
                    15kg • Cães Filhotes - Pequeno
                </p>

                <strong class="preco">
                    R$ 159,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card20peq.png"
                         alt="Ração Premium Porte Pequeno">
                </div>

                <h3>
                    Ração PetStore Salmão e <br> Arroz
                </h3>

                <p class="informacao">
                    15kg • Cães Adultos - Pequeno
                </p>

                <strong class="preco">
                    R$ 159,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card21peq.png"
                         alt="Ração Premium Porte Pequeno">
                </div>

                <h3>
                    Ração PetStore Carne e Frango
                </h3>

                <p class="informacao">
                    15kg • Cães Senior - Pequeno
                </p>

                <strong class="preco">
                    R$ 159,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>


            <!-- PRODUTOS DE PORTE GRANDE -->

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card1_filhote.png"
                         alt="Ração Premium Porte Grande">
                </div>

                <h3>
                    Ração PetStore Cordeiro e Vegetais
                </h3>

                <p class="informacao">
                    1kg • Cães Filhotes - Grande
                </p>

                <strong class="preco">
                    R$ 24,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/filhot2.png"
                         alt="Ração Premium Porte Grande">
                </div>

                <h3>
                    Ração PetStore Carne e Frango
                </h3>

                <p class="informacao">
                    1kg • Cães Filhotes - Grande
                </p>

                <strong class="preco">
                    R$ 24,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/filhot3.png"
                         alt="Ração Premium Porte Grande">
                </div>

                <h3>
                    Ração PetStore Salmão e <br> Arroz
                </h3>

                <p class="informacao">
                    1kg • Cães Filhotes - Grande
                </p>

                <strong class="preco">
                    R$ 24,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>
                        <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/senior_1.png"
                         alt="Ração Premium Porte Grande">
                </div>

                <h3>
                    Ração PetStore Frango, Arroz e Vegetais
                </h3>

                <p class="informacao">
                    1kg • Cães Senior - Grande
                </p>

                <strong class="preco">
                    R$ 24,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/senior2.png"
                         alt="Ração Premium Porte Grande">
                </div>

                <h3>
                    Ração PetStore Salmão e <br> Arroz
                </h3>

                <p class="informacao">
                    1kg • Cães Senior - Grande
                </p>

                <strong class="preco">
                    R$ 24,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <!-- RAÇÕES ADULTAS DE 1KG -->

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card1.png"
                         alt="Ração PetStore">
                </div>

                <h3>
                    Ração PetStore Cordeiro e Vegetais
                </h3>

                <p class="informacao">
                    1kg • Cães Adultos - Grande
                </p>

                <strong class="preco">
                    R$ 24,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card2.png"
                         alt="Ração PetStore">
                </div>

                <h3>
                    Ração PetStore Carne e Frango
                </h3>

                <p class="informacao">
                    1kg • Cães Adultos - Grande
                </p>

                <strong class="preco">
                    R$ 24,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <div class="produto" data-categoria="racao" data-idade="adulto" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/card3.png"
                         alt="Ração PetStore">
                </div>

                <h3>
                    Ração PetStore Frango e Vegetais
                </h3>

                <p class="informacao">
                    1kg • Cães Adultos - Grande
                </p>

                <strong class="preco">
                    R$ 24,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>

            <!-- RAÇÕES DE 3KG -->

            <div class="produto" data-categoria="racao" data-idade="filhote" data-porte="grande">

                <div class="imagem-produto">
                    <img src="img/produtos/filhot3kg.png"
                         alt="Ração PetStore para filhotes">
                </div>

                <h3>
                    Ração PetStore Carne e Frango
                </h3>

                <p class="informacao">
                    3kg • Cães Filhotes - Grande
                </p>

                <strong class="preco">
                    R$ 50,90
                </strong>

                <button class="comprar">
                    Comprar
                </button>

            </div>
                        <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card6.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Cordeiro e Vegetais</h3>
                <p class="informacao">3kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card4.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Salmão e Arroz</h3>
                <p class="informacao">3kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/peludoracao.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Frango e Carne</h3>
                <p class="informacao">3kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/senior3kg.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Salmão e Arroz</h3>
                <p class="informacao">3kg • Cães Senior - Grande</p>
                <strong class="preco">R$ 50,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/filhot10kg.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Cordeiro e Vegetais</h3>
                <p class="informacao">10kg • Cães Filhotes - Grande</p>
                <strong class="preco">R$ 109,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/filhot10kg2.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Cordeiro e Vegetais</h3>
                <p class="informacao">10kg • Cães Filhotes - Grande</p>
                <strong class="preco">R$ 109,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/filhot10kg3.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Carne e Vegetais</h3>
                <p class="informacao">10kg • Cães Filhotes - Grande</p>
                <strong class="preco">R$ 109,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card7.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Frango e Arroz</h3>
                <p class="informacao">10kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 109,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/goldenraccao.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Carne, Arroz e Vegetais</h3>
                <p class="informacao">10kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 109,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card10.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Carne e Frango</h3>
                <p class="informacao">10kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 109,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/senior10kg1.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Frango e Arroz</h3>
                <p class="informacao">10kg • Cães Senior - Grande</p>
                <strong class="preco">R$ 109,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/senior10kg2.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Carne e Vegetais</h3>
                <p class="informacao">10kg • Cães Senior - Grande</p>
                <strong class="preco">R$ 109,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/filhote15kg.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Carne e Batata Doce</h3>
                <p class="informacao">15kg • Cães Filhotes - Grande</p>
                <strong class="preco">R$ 159,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card14.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Carne e Frango</h3>
                <p class="informacao">15kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 159,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card15.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Salmão e Vegetais</h3>
                <p class="informacao">15kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 159,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/card16.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Frango e Vegetais</h3>
                <p class="informacao">15kg • Cães Adultos - Grande</p>
                <strong class="preco">R$ 159,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="racao">
                <div class="imagem-produto">
                    <img src="img/produtos/senior15kg.png" alt="Ração PetStore">
                </div>
                <h3>Ração PetStore Carne e Vegetais</h3>
                <p class="informacao">15kg • Cães Senior - Grande</p>
                <strong class="preco">R$ 159,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <!-- PRODUTOS DE HIGIENE -->

            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/shampp02.png" alt="Shampoo PetStore">
                </div>
                <h3>Shampoo PetStore 700ml</h3>
                <p class="informacao">Shampoo para cachorro</p>
                <strong class="preco">R$ 36,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/shampp01.png" alt="Shampoo PetStore">
                </div>
                <h3>Shampoo PetStore 700ml</h3>
                <p class="informacao">Shampoo para cachorro</p>
                <strong class="preco">R$ 36,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/banhoseco.png" alt="Banho a seco">
                </div>
                <h3>Banho a seco PetStore 500ml</h3>
                <p class="informacao">Shampoo para cachorro</p>
                <strong class="preco">R$ 27,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/limp_orelha.png" alt="Limpa orelhas">
                </div>
                <h3>Limpa Orelhas PetStore 100ml</h3>
                <p class="informacao">Limpador de orelhas para cachorros</p>
                <strong class="preco">R$ 23,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/limp_patas.png" alt="Limpa patas">
                </div>
                <h3>Limpa patas PetStore 120ml</h3>
                <p class="informacao">Produto para limpeza das patas</p>
                <strong class="preco">R$ 21,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/cortador_unha.png" alt="Cortador de unhas">
                </div>
                <h3>Cortador de unhas PetStore</h3>
                <p class="informacao">Cortador de unhas para cães</p>
                <strong class="preco">R$ 31,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/sanitario.png" alt="Sanitário para cães">
                </div>
                <h3>Sanitário com grama artificial PetStore</h3>
                <p class="informacao">Sanitário para cães</p>
                <strong class="preco">R$ 43,99</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/escova_dente.png" alt="Kit de limpeza bucal">
                </div>
                <h3>Kit limpeza bucal PetStore 90ml</h3>
                <p class="informacao">Escova e pasta Tutti-fruti</p>
                <strong class="preco">R$ 29,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <!-- ACESSÓRIOS -->

            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/guia.png" alt="Guia para cães">
                </div>
                <h3>Guia PetStore</h3>
                <p class="informacao">Guia para cães</p>
                <strong class="preco">R$ 43,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/peitoral_guia.png" alt="Guia peitoral">
                </div>
                <h3>Guia peitoral PetStore</h3>
                <p class="informacao">Guia peitoral para cães</p>
                <strong class="preco">R$ 51,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/comedouro.png" alt="Comedouro duplo">
                </div>
                <h3>Comedouro duplo PetStore</h3>
                <p class="informacao">Comedouro para ração e água</p>
                <strong class="preco">R$ 49,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/cama.png" alt="Cama para cachorro">
                </div>
                <h3>Cama PetStore</h3>
                <p class="informacao">Cama para cachorro</p>
                <strong class="preco">R$ 63,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/escova.png" alt="Escova para cães">
                </div>
                <h3>Escova PetStore</h3>
                <p class="informacao">Removedora de pelos mortos para cães</p>
                <strong class="preco">R$ 19,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/casinha_plas.png" alt="Casinha de plástico">
                </div>
                <h3>Casinha de plástico PetStore</h3>
                <p class="informacao">Casinha para cachorro</p>
                <strong class="preco">R$ 153,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/casinha_grande.png" alt="Casinha de madeira">
                </div>
                <h3>Casinha de madeira PetStore</h3>
                <p class="informacao">Casinha para cães</p>
                <strong class="preco">R$ 230,00</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/comedouro_interativo.png" alt="Comedouro interativo">
                </div>
                <h3>Comedouro interativo PetStore</h3>
                <p class="informacao">Comedouro interativo para cães</p>
                <strong class="preco">R$ 30,00</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <!-- BRINQUEDOS -->

            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/macaco.png" alt="Macaco de pelúcia">
                </div>
                <h3>Macaco de pelúcia PetStore</h3>
                <p class="informacao">Brinquedo para cachorro</p>
                <strong class="preco">R$ 26,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/osso_brinq.png" alt="Osso de borracha">
                </div>
                <h3>Ossinho PetStore</h3>
                <p class="informacao">Osso de borracha para cães</p>
                <strong class="preco">R$ 19,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/bolinha.png" alt="Bolinha mordedora">
                </div>
                <h3>Bolinha espinhosa PetStore</h3>
                <p class="informacao">Bolinha mordedora para cães</p>
                <strong class="preco">R$ 15,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/brinq_pelucia_verde.png" alt="Bolinha interativa">
                </div>
                <h3>Bolinha interativa</h3>
                <p class="informacao">Brinquedo interativo para cães</p>
                <strong class="preco">R$ 23,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/corda.png" alt="Corda mordedora">
                </div>
                <h3>Corda mordedora PetStore</h3>
                <p class="informacao">Brinquedo mordedor</p>
                <strong class="preco">R$ 18,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/galinha.png" alt="Galinha de borracha">
                </div>
                <h3>Galinha de borracha PetStore</h3>
                <p class="informacao">Brinquedo mordedor</p>
                <strong class="preco">R$ 12,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/brinq_pelucia_verde.png" alt="Bicho de pelúcia">
                </div>
                <h3>Bicho de pelúcia PetStore</h3>
                <p class="informacao">Pelúcia para cães</p>
                <strong class="preco">R$ 21,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>

            <p id="sem-resultados" hidden>
                Nenhum produto encontrado com os filtros selecionados.
            </p>

        </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="footer-content">

    <div class="footer-col">
      <a href="inicio.php"><img class="logo-img" src="img/logo.png"></a>
    </div>
    <div class="footer-col">
      <h4>Produtos</h4>
      <a href="#">Rações</a>
      <a href="#">Higiene</a>
      <a href="#">Acessórios</a>
      <a href="#">Brinquedos</a>
    </div>
    <div class="footer-col">
      <h4>Saiba mais</h4>
      <a href="sobrenos.php">Sobre Nós</a>
      <a href="faq.php">Perguntas Frequentes</a>
      </div>
    <div class="footer-col">
      <h4>Contato</h4>
      <a href="#">petstore@gmail.com</a>
      <a href="#">+55 12 99260-5658</a>
    </div>
  </div>
</footer>

  <script src="navzoom.js"></script>
  <script src="loja.js"></script>
  <script src="produtos.js"></script>
</body>
</html>
