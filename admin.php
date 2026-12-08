<?php
require_once __DIR__ . '/config.php';
sessao_iniciar();

if (!ADMIN_LIVRE && !usuario_atual()) {
    header('Location: login.php?next=admin.php');
    exit;
}

$autorizado = ADMIN_LIVRE; $erroBanco = false;
if (!ADMIN_LIVRE) {
    try { $autorizado = eh_admin_banco(); }
    catch (Throwable $e) { error_log('[PetStore admin] ' . $e->getMessage()); $erroBanco = true; }
}

if (!$autorizado) http_response_code($erroBanco ? 500 : 403);
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
<?php if ($autorizado): ?>
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>
  <title>PetStore - Administrador</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="admin.css?v=6">
  <link rel="stylesheet" href="navbar-shared.css?v=11">
</head>
<body>

  <!-- HEADER -->
  <header>
       <a href="inicio.php"><img src="img/logo.png" height="50px" alt="PetStore"></a>
<?php include __DIR__ . '/nav.php'; ?>
    </header>

<?php if (!$autorizado): ?>
  <main class="adm adm--aviso">
    <div class="adm-aviso">
      <h1><?= $erroBanco ? 'Banco de dados indisponível' : 'Acesso restrito' ?></h1>
      <p><?= $erroBanco
          ? 'Não foi possível conectar ao banco de dados. Confira se o MySQL está ligado e se o <strong>instalar.php</strong> já foi executado.'
          : 'Esta área é exclusiva para administradores da PetStore. Entre com uma conta de administrador para continuar.' ?></p>
      <a class="adm-btn" href="<?= $erroBanco ? 'inicio.php' : 'logout.php' ?>"><?= $erroBanco ? 'Voltar para a loja' : 'Sair e trocar de conta' ?></a>
    </div>
  </main>
<?php else: ?>
  <main class="adm">
    <nav class="adm-abas" role="tablist" aria-label="Seções do painel">
      <button type="button" role="tab" class="adm-aba is-ativa" id="tabProdutos" aria-selected="true" aria-controls="abaProdutos">Produtos</button>
      <button type="button" role="tab" class="adm-aba" id="tabEmails" aria-selected="false" aria-controls="abaEmails">E-mails cadastrados</button>
      <button type="button" role="tab" class="adm-aba" id="tabFinanceiro" aria-selected="false" aria-controls="abaFinanceiro">Financeiro</button>
    </nav>

    <!-- ABA: Produtos -->
    <div id="abaProdutos" role="tabpanel" aria-labelledby="tabProdutos">
    <div class="adm-top">
      <div class="adm-titulo">
        <svg class="adm-ico-titulo" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3.3 7.5L12 12.5l8.7-5M12 22V12.5"/></svg>
        <div>
          <h1>Produtos</h1>
          <p>Gerencie o catálogo de produtos da sua loja.</p>
        </div>
      </div>
      <button type="button" class="adm-btn adm-btn--add" id="btnNovo">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        Adicionar produto
      </button>
    </div>

    <section class="adm-stats" aria-label="Resumo do catálogo">
      <div class="adm-stat">
        <span class="adm-stat__ico adm-stat__ico--laranja"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3.3 7.5L12 12.5l8.7-5M12 22V12.5"/></svg></span>
        <div><span>Total de produtos</span><strong id="statTotal">–</strong></div>
      </div>
      <div class="adm-stat">
        <span class="adm-stat__ico adm-stat__ico--verde"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/></svg></span>
        <div><span>Produtos ativos</span><strong id="statAtivos">–</strong></div>
      </div>
      <div class="adm-stat">
        <span class="adm-stat__ico adm-stat__ico--vermelho"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M10 9v6M14 9v6"/></svg></span>
        <div><span>Produtos inativos</span><strong id="statInativos">–</strong></div>
      </div>
      <div class="adm-stat">
        <span class="adm-stat__ico adm-stat__ico--rosa"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4l-7.2 7.2a2 2 0 01-2.8 0L3 13V3h10l7.6 7.6a2 2 0 010 2.8z"/><circle cx="7.5" cy="7.5" r="1.3" fill="currentColor"/></svg></span>
        <div><span>Categorias</span><strong id="statCategorias">–</strong></div>
      </div>
      <div class="adm-stat">
        <span class="adm-stat__ico adm-stat__ico--azul"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.4 11.2a1 1 0 001 .8h8.9a1 1 0 001-.8L20 8H6"/><circle cx="9.5" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/></svg></span>
        <div><span>Unidades vendidas</span><strong id="statVendidos">–</strong><small id="statAguardando" hidden></small></div>
      </div>
    </section>

    <div class="adm-layout">
      <section class="adm-painel" aria-label="Lista de produtos">
        <div class="adm-filtros">
          <label class="adm-busca">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <input type="search" id="fBusca" placeholder="Buscar por nome, categoria ou código..." autocomplete="off" maxlength="80">
          </label>
          <select id="fCategoria" aria-label="Filtrar por categoria"><option value="0">Todas as categorias</option></select>
          <select id="fStatus" aria-label="Filtrar por status">
            <option value="">Todos os status</option>
            <option value="ativo">Ativo</option>
            <option value="inativo">Inativo</option>
          </select>
          <select id="fOrdem" aria-label="Ordenar produtos">
            <option value="">Ordem de cadastro</option>
            <option value="vendidos">Mais vendidos</option>
          </select>
          <button type="button" class="adm-btn adm-btn--claro" id="btnLimpar">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 109-9 9.7 9.7 0 00-6.7 2.8L3 8"/><path d="M3 3v5h5"/></svg>
            Limpar filtros
          </button>
        </div>

        <div class="adm-massa" id="barraMassa" hidden>
          <strong id="massaQtd">0 selecionados</strong>
          <button type="button" class="adm-btn adm-btn--claro" data-massa="ativar">Ativar</button>
          <button type="button" class="adm-btn adm-btn--claro" data-massa="inativar">Inativar</button>
          <button type="button" class="adm-btn adm-btn--perigo" data-massa="excluir">Excluir</button>
        </div>

        <div class="adm-tabela-wrap">
          <table class="adm-tabela">
            <thead>
              <tr>
                <th class="c-check"><input type="checkbox" id="chkTodos" aria-label="Selecionar todos desta página"></th>
                <th>Produto</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Vendidos</th><th>Status</th><th class="c-acoes">Ações</th>
              </tr>
            </thead>
            <tbody id="tbody"><tr><td colspan="8" class="adm-vazio">Carregando…</td></tr></tbody>
          </table>
        </div>

        <div class="adm-rodape">
          <span id="infoPagina">&nbsp;</span>
          <div class="adm-paginas" id="paginas" role="navigation" aria-label="Paginação"></div>
        </div>
      </section>

    </div>
    </div>

    <!-- ABA: E-mails cadastrados -->
    <div id="abaEmails" role="tabpanel" aria-labelledby="tabEmails" hidden>
      <div class="adm-top">
        <div class="adm-titulo">
          <svg class="adm-ico-titulo" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
          <div>
            <h1>E-mails cadastrados</h1>
            <p>Veja quem entrou no Clube PetStore e quem criou conta na loja.</p>
          </div>
        </div>
      </div>

      <section class="adm-stats adm-stats--2" aria-label="Escolha a lista">
        <button type="button" class="adm-stat adm-stat--btn is-ativa" data-lista="clube" aria-pressed="true">
          <span class="adm-stat__ico adm-stat__ico--laranja"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 10-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 000-7.8z"/></svg></span>
          <div><span>Inscritos no Clube PetStore</span><strong id="emTotClube">–</strong></div>
        </button>
        <button type="button" class="adm-stat adm-stat--btn" data-lista="contas" aria-pressed="false">
          <span class="adm-stat__ico adm-stat__ico--azul"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg></span>
          <div><span>Contas criadas na loja</span><strong id="emTotContas">–</strong></div>
        </button>
      </section>

      <section class="adm-painel" aria-label="Lista de e-mails">
        <div class="adm-filtros">
          <label class="adm-busca">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <input type="search" id="emBusca" placeholder="Buscar por e-mail..." autocomplete="off" maxlength="80">
          </label>
          <button type="button" class="adm-btn adm-btn--claro" id="emCopiar">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 012-2h9"/></svg>
            Copiar e-mails
          </button>
          <a class="adm-btn adm-btn--claro" id="emCsv" href="api/emails.php?lista=clube&amp;formato=csv">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 11l5 5 5-5"/><path d="M4 20h16"/></svg>
            Baixar planilha (CSV)
          </a>
        </div>

        <div class="adm-tabela-wrap">
          <table class="adm-tabela adm-tabela--emails">
            <thead id="emThead"></thead>
            <tbody id="emTbody"><tr><td class="adm-vazio">Carregando…</td></tr></tbody>
          </table>
        </div>

        <div class="adm-rodape">
          <span id="emInfo">&nbsp;</span>
          <div class="adm-paginas" id="emPaginas" role="navigation" aria-label="Paginação"></div>
        </div>
      </section>
    </div>

    <!-- ABA: Financeiro -->
    <div id="abaFinanceiro" role="tabpanel" aria-labelledby="tabFinanceiro" hidden>
      <div class="adm-top">
        <div class="adm-titulo">
          <svg class="adm-ico-titulo" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20h18"/><path d="M6 16v-5M11 16V7M16 16v-8M21 16V4" transform="translate(-1 0)"/></svg>
          <div>
            <h1>Financeiro</h1>
            <p>Acompanhe quanto a loja já ganhou e o que ainda está por receber.</p>
          </div>
        </div>
        <label class="adm-periodo">Período
          <select id="finPeriodo" aria-label="Período do relatório">
            <option value="7">Últimos 7 dias</option>
            <option value="30" selected>Últimos 30 dias</option>
            <option value="90">Últimos 90 dias</option>
            <option value="365">Último ano</option>
            <option value="todos">Todo o período</option>
          </select>
        </label>
      </div>

      <section class="adm-stats adm-stats--fin" aria-label="Resumo financeiro">
        <div class="adm-stat">
          <span class="adm-stat__ico adm-stat__ico--verde"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 6.5C16 5 14.2 4.5 12 4.5c-2.8 0-4.5 1.2-4.5 3s1.7 2.6 4.5 3.2 4.5 1.4 4.5 3.3-1.7 3-4.5 3c-2.4 0-4.2-.7-5.2-2.2"/></svg></span>
          <div><span>Total ganho (pago)</span><strong id="finRecebido">–</strong><small id="finPagos"></small></div>
        </div>
        <div class="adm-stat">
          <span class="adm-stat__ico adm-stat__ico--laranja"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
          <div><span>A receber</span><strong id="finAReceber">–</strong><small id="finAguardando"></small></div>
        </div>
        <div class="adm-stat">
          <span class="adm-stat__ico adm-stat__ico--azul"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.4 11.2a1 1 0 001 .8h8.9a1 1 0 001-.8L20 8H6"/><circle cx="9.5" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/></svg></span>
          <div><span>Ticket médio</span><strong id="finTicket">–</strong><small id="finUnidades"></small></div>
        </div>
        <div class="adm-stat">
          <span class="adm-stat__ico adm-stat__ico--rosa"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 7h13v9H1zM14 10h4l3 3v3h-7z"/><circle cx="6" cy="18" r="1.6"/><circle cx="17" cy="18" r="1.6"/></svg></span>
          <div><span>Frete cobrado</span><strong id="finFrete">–</strong></div>
        </div>
      </section>

      <div class="adm-fin-grid">
        <section class="adm-painel" aria-label="Ganhos por mês">
          <h2 class="adm-sub">Ganhos por mês <small>últimos 6 meses</small></h2>
          <div class="adm-barras" id="finMeses"></div>
        </section>
        <section class="adm-painel" aria-label="Formas de pagamento">
          <h2 class="adm-sub">Formas de pagamento <small>valor recebido</small></h2>
          <div id="finMetodos" class="adm-lista-fin"></div>
        </section>
        <section class="adm-painel" aria-label="Produtos que mais faturaram">
          <h2 class="adm-sub">Produtos que mais faturaram</h2>
          <div id="finTop" class="adm-lista-fin"></div>
        </section>
        <section class="adm-painel" aria-label="Últimos pedidos">
          <h2 class="adm-sub">Últimos pedidos</h2>
          <div class="adm-tabela-wrap">
            <table class="adm-tabela adm-tabela--fin">
              <thead><tr><th>Pedido</th><th>Cliente</th><th>Pagamento</th><th>Status</th><th>Total</th></tr></thead>
              <tbody id="finUltimos"><tr><td colspan="5" class="adm-vazio">Carregando…</td></tr></tbody>
            </table>
          </div>
        </section>
      </div>
    </div>
  </main>

  <!-- Modal: adicionar / editar -->
  <div class="adm-overlay" id="ovForm" hidden>
    <div class="adm-modal" role="dialog" aria-modal="true" aria-labelledby="formTitulo">
      <button type="button" class="adm-fechar" data-fechar aria-label="Fechar">✕</button>
      <h2 id="formTitulo">Adicionar produto</h2>
      <form id="form" novalidate>
        <input type="hidden" id="pId"><input type="hidden" id="pImgAtual">
        <div class="adm-grid">
          <div class="adm-campo adm-campo--full">
            <label for="pNome">Nome do produto *</label>
            <input id="pNome" maxlength="150" autocomplete="off">
          </div>
          <div class="adm-campo adm-campo--full">
            <label for="pInfo">Descrição curta</label>
            <input id="pInfo" maxlength="190" placeholder="Ex.: 1kg • Cães Adultos - Pequeno" autocomplete="off">
          </div>
          <div class="adm-campo">
            <label for="pCategoria">Categoria *</label>
            <select id="pCategoria"></select>
          </div>
          <div class="adm-campo">
            <label for="pEspecie">Para</label>
            <select id="pEspecie"><option value="cao">Cães</option><option value="gato">Gatos</option><option value="ambos">Cães e gatos</option></select>
          </div>
          <div class="adm-campo">
            <label for="pPreco">Preço (R$) *</label>
            <input id="pPreco" inputmode="decimal" placeholder="0,00" autocomplete="off">
          </div>
          <div class="adm-campo">
            <label for="pEstoque">Estoque (un.) *</label>
            <input id="pEstoque" inputmode="numeric" placeholder="0" autocomplete="off">
          </div>
          <div class="adm-campo">
            <label for="pPeso">Peso / volume</label>
            <input id="pPeso" maxlength="30" placeholder="Ex.: 1kg, 500ml, Unidade" autocomplete="off">
          </div>
          <div class="adm-campo">
            <label for="pCodigo">Código</label>
            <input id="pCodigo" maxlength="20" placeholder="Gerado automaticamente" autocomplete="off">
          </div>
          <div class="adm-campo">
            <label for="pStatus">Status</label>
            <select id="pStatus"><option value="ativo">Ativo</option><option value="inativo">Inativo</option></select>
          </div>
          <div class="adm-campo adm-campo--full adm-img">
            <div class="adm-img__prev"><img id="pPrev" alt="" hidden><span id="pPrevVazio">Sem imagem</span></div>
            <div>
              <label for="pArquivo">Imagem do produto *</label>
              <div class="adm-arquivo">
                <input type="file" id="pArquivo" class="adm-arquivo__input" accept="image/png,image/jpeg,image/webp">
                <label for="pArquivo" class="adm-arquivo__btn">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/></svg>
                  <span id="pArquivoBtn">Escolher imagem</span>
                </label>
                <span class="adm-arquivo__nome" id="pArquivoNome">Nenhum arquivo selecionado</span>
              </div>
              <small>PNG, JPG ou WEBP, até 3 MB.</small>
            </div>
          </div>
        </div>
        <p class="adm-erro" id="formErro" role="alert"></p>
        <div class="adm-modal__acoes">
          <button type="button" class="adm-btn adm-btn--claro" data-fechar>Cancelar</button>
          <button type="submit" class="adm-btn" id="btnSalvar">Salvar produto</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal: confirmar exclusão -->
  <div class="adm-overlay" id="ovConfirma" hidden>
    <div class="adm-modal adm-modal--peq" role="alertdialog" aria-modal="true" aria-labelledby="confTitulo">
      <h2 id="confTitulo">Excluir produto?</h2>
      <p id="confTexto"></p>
      <div class="adm-modal__acoes">
        <button type="button" class="adm-btn adm-btn--claro" data-fechar>Cancelar</button>
        <button type="button" class="adm-btn adm-btn--perigo" id="btnConfirmar">Excluir</button>
      </div>
    </div>
  </div>

  <div class="adm-toast" id="toast" role="status" aria-live="polite" hidden></div>

  <script src="navzoom.js"></script>
  <script src="loja.js"></script>
  <script src="admin.js?v=3"></script>
  <script src="admin-emails.js?v=2"></script>
  <script src="admin-financeiro.js?v=1"></script>
<?php endif; ?>
<?php if (!$autorizado): ?>
  <script src="navzoom.js"></script>
<?php endif; ?>
</body>
</html>
