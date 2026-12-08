<?php require_once __DIR__ . '/config.php'; sessao_iniciar(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PetStore - Produtos para gatos</title>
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
  <section class="poster poster--gato">
        <div class="poster-conteudo">
            <div class="poster-texto">
                <img src="img/produtos/logo2.png" alt="PetStore">
                <p><strong>Máximo cuidado,</strong> nos mínimos detalhes</p>
            </div>
            <div class="poster-produtos">
                <img class="racao" src="img/produtos/poster_racao.png" alt="Ração para gatos">
                <img class="lenco" src="img/produtos/poster_lenco.png" alt="Lenços umedecidos">
                <img class="caixa" src="img/produtos/poster_caixa.png" alt="Caixa de areia">
                <img class="gato" src="img/produtos/poster_gato.png" alt="Gato">
                <img class="brinquedo" src="img/produtos/poster_brinquedo.png" alt="Brinquedos">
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
                    <h3>Itens</h3>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="categoria" value="racao"> Rações</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="categoria" value="higiene"> Higiene</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="categoria" value="acessorios"> Acessórios</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="categoria" value="brinquedos"> Brinquedos</label>
                </div>

                <div class="grupo-filtro">
                    <h3>Idades</h3>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="idade" value="filhote"> Filhote</label>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="idade" value="adulto"> Adulto</label>
                </div>

                <div class="grupo-filtro">
                    <h3>Características</h3>
                    <label><input type="checkbox" class="filtro-checkbox" data-filtro="caracteristica" value="castrado"> Castrado</label>
                </div>
            </aside>

            <div class="area-produtos">
                <div class="barra-produtos">
                    <div>
                        <h2>Nossos produtos</h2>
                        <p>Confira nossa seleção para seu gato.</p>
                    </div>
                </div>

                <!-- PRODUTOS -->
                <div class="produtos">

            <div class="produto" data-categoria="racao" data-idade="adulto">
                <div class="imagem-produto">
                    <img src="img/produtos/racao_adultos_frango.png" alt="Ração PetStore Gatos Adultos Frango">
                </div>
                <h3>Ração PetStore Gatos Adultos Frango</h3>
                <p class="informacao">1kg • Gatos Adultos</p>
                <strong class="preco">R$ 29,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="racao" data-idade="adulto">
                <div class="imagem-produto">
                    <img src="img/produtos/racao_adultos_carne.png" alt="Ração PetStore Gatos Adultos Carne">
                </div>
                <h3>Ração PetStore Gatos Adultos Carne</h3>
                <p class="informacao">1kg • Gatos Adultos</p>
                <strong class="preco">R$ 29,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="racao" data-idade="adulto">
                <div class="imagem-produto">
                    <img src="img/produtos/racao_adultos_salmao.png" alt="Ração PetStore Gatos Adultos Salmão">
                </div>
                <h3>Ração PetStore Gatos Adultos Salmão</h3>
                <p class="informacao">1kg • Gatos Adultos</p>
                <strong class="preco">R$ 29,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="racao" data-idade="adulto">
                <div class="imagem-produto">
                    <img src="img/produtos/racao_adultos_frango_carne.png" alt="Ração PetStore Gatos Adultos Frango e Carne">
                </div>
                <h3>Ração PetStore Gatos Adultos Frango e Carne</h3>
                <p class="informacao">1kg • Gatos Adultos</p>
                <strong class="preco">R$ 29,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="racao" data-idade="filhote">
                <div class="imagem-produto">
                    <img src="img/produtos/racao_filhotes_frango.png" alt="Ração PetStore Gatos Filhotes Frango">
                </div>
                <h3>Ração PetStore Gatos Filhotes Frango</h3>
                <p class="informacao">1kg • Gatos Filhotes</p>
                <strong class="preco">R$ 29,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="racao" data-idade="adulto" data-caracteristica="castrado">
                <div class="imagem-produto">
                    <img src="img/produtos/racao_castrados_frango.png" alt="Ração PetStore Gatos Castrados Frango">
                </div>
                <h3>Ração PetStore Gatos Castrados Frango</h3>
                <p class="informacao">1kg • Gatos Castrados</p>
                <strong class="preco">R$ 32,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="racao" data-idade="adulto" data-caracteristica="castrado">
                <div class="imagem-produto">
                    <img src="img/produtos/racao_castrados_frango2.png" alt="Ração PetStore Gatos Castrados Frango">
                </div>
                <h3>Ração PetStore Gatos Castrados Frango</h3>
                <p class="informacao">1kg • Gatos Castrados</p>
                <strong class="preco">R$ 32,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="racao" data-idade="adulto" data-caracteristica="castrado">
                <div class="imagem-produto">
                    <img src="img/produtos/racao_castrados_salmao.png" alt="Ração PetStore Gatos Castrados Salmão">
                </div>
                <h3>Ração PetStore Gatos Castrados Salmão</h3>
                <p class="informacao">1kg • Gatos Castrados</p>
                <strong class="preco">R$ 32,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/banho_seco_gatos.png" alt="Banho a Seco PetStore Para Gatos 300ml">
                </div>
                <h3>Banho a Seco PetStore Para Gatos 300ml</h3>
                <p class="informacao">Banho a seco para gatos</p>
                <strong class="preco">R$ 27,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/lencos_umedecidos.png" alt="Lenços Umedecidos PetStore 75 unidades">
                </div>
                <h3>Lenços Umedecidos PetStore 75 unidades</h3>
                <p class="informacao">Lenços para higiene dos pets</p>
                <strong class="preco">R$ 19,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/erva_gato.png" alt="Erva de Gato PetStore">
                </div>
                <h3>Erva de Gato PetStore</h3>
                <p class="informacao">Catnip em spray</p>
                <strong class="preco">R$ 18,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/areia_biodegradavel.png" alt="Areia Biodegradável PetStore Para Gatos">
                </div>
                <h3>Areia Biodegradável PetStore Para Gatos</h3>
                <p class="informacao">Areia sanitária biodegradável</p>
                <strong class="preco">R$ 24,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/limpeza_bucal.png" alt="PetStore Limpeza Bucal Para Gatos">
                </div>
                <h3>PetStore Limpeza Bucal Para Gatos</h3>
                <p class="informacao">Spray de limpeza bucal</p>
                <strong class="preco">R$ 29,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="higiene">
                <div class="imagem-produto">
                    <img src="img/produtos/perfume_gato.png" alt="PetStore Perfume de Gato">
                </div>
                <h3>PetStore Perfume de Gato</h3>
                <p class="informacao">Perfume para gatos</p>
                <strong class="preco">R$ 26,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/caixa_areia.png" alt="PetStore Caixa de Areia Para Gatos">
                </div>
                <h3>PetStore Caixa de Areia Para Gatos</h3>
                <p class="informacao">Caixa sanitária para gatos</p>
                <strong class="preco">R$ 59,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/arranhador.png" alt="PetStore Arranhador Para Gatos">
                </div>
                <h3>PetStore Arranhador Para Gatos</h3>
                <p class="informacao">Arranhador com plataformas</p>
                <strong class="preco">R$ 149,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/cama_rosto_gato.png" alt="PetStore Cama Rosto de Gato">
                </div>
                <h3>PetStore Cama Rosto de Gato</h3>
                <p class="informacao">Cama para gatos</p>
                <strong class="preco">R$ 89,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/bebedouro_fonte.png" alt="PetStore Bebedouro Fonte de Água">
                </div>
                <h3>PetStore Bebedouro Fonte de Água</h3>
                <p class="informacao">Bebedouro tipo fonte</p>
                <strong class="preco">R$ 99,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/caixa_transporte.png" alt="PetStore Caixa de Transporte Para Gatos">
                </div>
                <h3>PetStore Caixa de Transporte Para Gatos</h3>
                <p class="informacao">Caixa de transporte</p>
                <strong class="preco">R$ 79,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="acessorios">
                <div class="imagem-produto">
                    <img src="img/produtos/escova_removedora.png" alt="PetStore Escova Removedora de Pelos">
                </div>
                <h3>PetStore Escova Removedora de Pelos</h3>
                <p class="informacao">Escova removedora de pelos mortos</p>
                <strong class="preco">R$ 34,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/corda_mordedora.png" alt="Corda Mordedora PetStore">
                </div>
                <h3>Corda Mordedora PetStore</h3>
                <p class="informacao">Bolinhas coloridas</p>
                <strong class="preco">R$ 18,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/ratinho.png" alt="PetStore Ratinho de Brinquedo Para Gatos">
                </div>
                <h3>PetStore Ratinho de Brinquedo Para Gatos</h3>
                <p class="informacao">Ratinho de pelúcia</p>
                <strong class="preco">R$ 14,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/bola_corda_pendurada.png" alt="PetStore Bola de Corda Pendurada">
                </div>
                <h3>PetStore Bola de Corda Pendurada</h3>
                <p class="informacao">Brinquedo com corda</p>
                <strong class="preco">R$ 16,90</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/pelucia_pintinho.png" alt="PetStore Pelúcia de Pintinho">
                </div>
                <h3>PetStore Pelúcia de Pintinho</h3>
                <p class="informacao">Pelúcia para gatos</p>
                <strong class="preco">R$ 21,50</strong>
                <div class="acoes-produto">
                    <button type="button" class="comprar">Comprar</button>
                    <button type="button" class="add-carrinho">Adicionar ao carrinho</button>
                </div>
            </div>
            <div class="produto" data-categoria="brinquedos">
                <div class="imagem-produto">
                    <img src="img/produtos/bolinha_guizo.png" alt="PetStore Bolinha de Guizo">
                </div>
                <h3>PetStore Bolinha de Guizo</h3>
                <p class="informacao">Bolinhas com guizo</p>
                <strong class="preco">R$ 15,50</strong>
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
