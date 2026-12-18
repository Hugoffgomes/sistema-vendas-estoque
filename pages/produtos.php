<?php

/*
 * Página de gerenciamento de produtos do StockPro.
 * Responsável pela interface de cadastro, edição e consulta.
 */

// Verifica se o usuário está conectado.
require_once __DIR__ . '/../config/proteger.php';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Produtos | StockPro</title>

  <!-- Bootstrap para organizar o layout. -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <!-- Estilos próprios do projeto. -->
  <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>

  <main class="container py-4">

    <!-- Cabeçalho -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

      <div>
        <h1 class="h3 mb-1">Produtos e estoque</h1>

        <p class="text-secondary mb-0">
          Cadastre produtos e acompanhe as quantidades disponíveis.
        </p>
      </div>

      <a href="../dashboard.php" class="btn btn-outline-secondary">
        Voltar ao painel
      </a>

    </div>

    <!-- Mensagens de sucesso ou erro -->
    <div
      id="mensagemProdutos"
      class="alert d-none"
      role="alert"
      aria-live="polite">
    </div>

    <!-- Formulário de produtos -->
    <section class="card border-0 shadow-sm mb-4">

      <div class="card-body p-4">

        <h2 class="h5 mb-3" id="tituloFormulario">
          Cadastrar produto
        </h2>

        <form id="formularioProduto" autocomplete="off">

          <input
            type="hidden"
            id="produtoId"
            name="id">

          <div class="row g-3">

            <!-- Nome -->
            <div class="col-md-6">

              <label for="nomeProduto" class="form-label">
                Nome do produto *
              </label>

              <input
                type="text"
                class="form-control"
                id="nomeProduto"
                name="nome"
                maxlength="150"
                required>

            </div>

            <!-- Categoria -->
            <div class="col-md-6">

              <label for="categoriaProduto" class="form-label">
                Categoria
              </label>

              <select
                class="form-select"
                id="categoriaProduto"
                name="categoria_id">

                <option value="">Sem categoria</option>

              </select>

            </div>

            <!-- Descrição -->
            <div class="col-12">

              <label for="descricaoProduto" class="form-label">
                Descrição
              </label>

              <textarea
                class="form-control"
                id="descricaoProduto"
                name="descricao"
                rows="2"></textarea>

            </div>

            <!-- Preço -->
            <div class="col-md-4">

              <label for="precoProduto" class="form-label">
                Preço (R$) *
              </label>

              <input
                type="text"
                class="form-control"
                id="precoProduto"
                name="preco"
                placeholder="Ex.: 12.999,99"
                inputmode="decimal"
                value="0,00"
                required>

            </div>

            <!-- Quantidade -->
            <div class="col-md-4">

              <label for="quantidadeProduto" class="form-label">
                Quantidade em estoque *
              </label>

              <input
                type="number"
                class="form-control"
                id="quantidadeProduto"
                name="quantidade"
                min="0"
                step="1"
                value="0"
                required>

            </div>

            <!-- Estoque mínimo -->
            <div class="col-md-4">

              <label for="estoqueMinimo" class="form-label">
                Estoque mínimo *
              </label>

              <input
                type="number"
                class="form-control"
                id="estoqueMinimo"
                name="estoque_minimo"
                min="0"
                step="1"
                value="5"
                required>

            </div>

          </div>

          <!-- Botões -->
          <div class="d-flex flex-wrap gap-2 mt-4">

            <button
              type="submit"
              class="btn btn-primary"
              id="botaoSalvarProduto">

              Salvar produto

            </button>

            <button
              type="button"
              class="btn btn-outline-secondary d-none"
              id="botaoCancelarEdicao">

              Cancelar edição

            </button>

          </div>

        </form>

      </div>

    </section>

    <!-- Listagem de produtos -->
    <section class="card border-0 shadow-sm">

      <div class="card-body p-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

          <h2 class="h5 mb-0">Produtos cadastrados</h2>

          <input
            type="search"
            class="form-control"
            id="pesquisaProdutos"
            placeholder="Pesquisar produto..."
            aria-label="Pesquisar produtos"
            style="max-width: 300px;">

        </div>

        <div class="table-responsive">

          <table class="table table-hover align-middle">

            <thead class="table-light">

              <tr>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Estoque</th>
                <th class="text-end">Ações</th>
              </tr>

            </thead>

            <tbody id="listaProdutos">

              <tr>
                <td colspan="6" class="text-center py-4">
                  Carregando produtos...
                </td>
              </tr>

            </tbody>

          </table>

        </div>

        <p class="text-secondary small mb-0 mt-2">
          Os produtos abaixo do estoque mínimo serão identificados
          na coluna de estoque.
        </p>

      </div>

    </section>

  </main>

  <!-- JavaScript dos produtos -->
  <script src="../public/assets/js/produtos.js" defer></script>

</body>

</html>