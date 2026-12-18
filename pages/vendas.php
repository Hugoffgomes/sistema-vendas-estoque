<?php

// Verifica se o usuário está conectado.
require_once __DIR__ . '/../config/proteger.php';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Vendas | StockPro</title>

  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <!-- CSS do projeto -->
  <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>

  <main class="container py-4">

    <!-- Cabeçalho -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

      <div>
        <h1 class="h3 mb-1">Vendas</h1>

        <p class="text-secondary mb-0">
          Registre vendas e acompanhe o histórico.
        </p>
      </div>

      <a href="../dashboard.php" class="btn btn-outline-secondary">
        Voltar ao painel
      </a>

    </div>

    <!-- Mensagens -->
    <div
      id="mensagemVendas"
      class="alert d-none"
      role="alert"
      aria-live="polite">
    </div>

    <!-- Cadastro de venda -->
    <section class="card border-0 shadow-sm mb-4">

      <div class="card-body p-4">

        <h2 class="h5 mb-4">Nova venda</h2>

        <form id="formularioVenda">

          <!-- Seleção do cliente -->
          <div class="mb-4">

            <label for="clienteVenda" class="form-label">
              Cliente
            </label>

            <select
              id="clienteVenda"
              class="form-select">

              <option value="">
                Venda sem cliente identificado
              </option>

            </select>

          </div>

          <hr>

          <h3 class="h6 mb-3">Adicionar produtos</h3>

          <div class="row g-3 align-items-end">

            <!-- Produto -->
            <div class="col-md-6">

              <label for="produtoVenda" class="form-label">
                Produto
              </label>

              <select
                id="produtoVenda"
                class="form-select"
                required>

                <option value="">
                  Selecione um produto
                </option>

              </select>

            </div>

            <!-- Quantidade -->
            <div class="col-md-3">

              <label for="quantidadeVenda" class="form-label">
                Quantidade
              </label>

              <input
                type="number"
                id="quantidadeVenda"
                class="form-control"
                min="1"
                step="1"
                value="1"
                required>

            </div>

            <!-- Botão adicionar -->
            <div class="col-md-3">

              <button
                type="button"
                id="botaoAdicionarProduto"
                class="btn btn-primary w-100">

                Adicionar produto

              </button>

            </div>

          </div>

          <hr class="my-4">

          <!-- Produtos selecionados -->
          <h3 class="h6 mb-3">Produtos da venda</h3>

          <div class="table-responsive">

            <table class="table table-hover align-middle">

              <thead class="table-light">

                <tr>
                  <th>Produto</th>
                  <th>Preço unitário</th>
                  <th>Quantidade</th>
                  <th>Subtotal</th>
                  <th class="text-end">Ações</th>
                </tr>

              </thead>

              <tbody id="listaItensVenda">

                <tr>
                  <td colspan="5" class="text-center text-secondary py-4">
                    Nenhum produto adicionado.
                  </td>
                </tr>

              </tbody>

            </table>

          </div>

          <!-- Total -->
          <div class="d-flex justify-content-end mt-4">

            <div class="text-end">

              <p class="text-secondary mb-1">
                Total da venda
              </p>

              <h2 class="h3 fw-bold" id="totalVenda">
                R$ 0,00
              </h2>

            </div>

          </div>

          <!-- Finalizar -->
          <div class="d-flex justify-content-end mt-3">

            <button
              type="submit"
              id="botaoFinalizarVenda"
              class="btn btn-success">

              Finalizar venda

            </button>

          </div>

        </form>

      </div>

    </section>

    <!-- Histórico -->
    <section class="card border-0 shadow-sm">

      <div class="card-body p-4">

        <h2 class="h5 mb-3">
          Histórico de vendas
        </h2>

        <div class="table-responsive">

          <table class="table table-hover align-middle">

            <thead class="table-light">

              <tr>
                <th>Número</th>
                <th>Cliente</th>
                <th>Responsável</th>
                <th>Data</th>
                <th>Total</th>
                <th>Status</th>
                <th>Ações</th>
              </tr>

            </thead>

            <tbody id="listaVendas">

              <tr>
                <td colspan="7" class="text-center py-4">
                  Carregando vendas...
                </td>
              </tr>

            </tbody>

          </table>

        </div>

      </div>

    </section>

  </main>

  <!-- JavaScript das vendas -->
  <script src="../public/assets/js/vendas.js" defer></script>

</body>

</html>