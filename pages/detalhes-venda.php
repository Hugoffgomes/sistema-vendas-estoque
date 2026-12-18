<?php

/*
 * Página de detalhes de uma venda do StockPro.
 * Responsável por exibir as informações da venda e seus produtos.
 */

// Verifica se o usuário está conectado.
require_once __DIR__ . '/../config/proteger.php';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Detalhes da Venda | StockPro</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>

  <main class="container py-4">

    <!-- Cabeçalho -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

      <div>
        <h1 class="h3 mb-1">Detalhes da venda</h1>

        <p class="text-secondary mb-0">
          Consulte as informações completas da venda.
        </p>
      </div>

      <a href="vendas.php" class="btn btn-outline-secondary">
        Voltar para vendas
      </a>

    </div>

    <!-- Mensagem -->
    <div
      id="mensagemDetalhes"
      class="alert d-none"
      role="alert"
      aria-live="polite">
    </div>

    <!-- Informações gerais -->
    <section class="card border-0 shadow-sm mb-4">

      <div class="card-body p-4">

        <h2 class="h5 mb-3">Informações gerais</h2>

        <div class="row g-3">

          <div class="col-md-4">
            <p class="text-secondary mb-1">Número da venda</p>
            <strong id="numeroVenda">Carregando...</strong>
          </div>

          <div class="col-md-4">
            <p class="text-secondary mb-1">Cliente</p>
            <strong id="nomeCliente">Carregando...</strong>
          </div>

          <div class="col-md-4">
            <p class="text-secondary mb-1">Responsável</p>
            <strong id="nomeResponsavel">Carregando...</strong>
          </div>

          <div class="col-md-4">
            <p class="text-secondary mb-1">Data</p>
            <strong id="dataVenda">Carregando...</strong>
          </div>

          <div class="col-md-4">
            <p class="text-secondary mb-1">Status</p>
            <strong id="statusVenda">Carregando...</strong>
          </div>

          <div class="col-md-4">
            <p class="text-secondary mb-1">Total</p>
            <strong id="totalVenda" class="fs-5">Carregando...</strong>
          </div>

        </div>

      </div>

    </section>

    <!-- Produtos vendidos -->
    <section class="card border-0 shadow-sm">

      <div class="card-body p-4">

        <h2 class="h5 mb-3">Produtos vendidos</h2>

        <div class="table-responsive">

          <table class="table table-hover align-middle">

            <thead class="table-light">

              <tr>
                <th>Produto</th>
                <th>Preço unitário</th>
                <th>Quantidade</th>
                <th>Subtotal</th>
              </tr>

            </thead>

            <tbody id="listaProdutosVenda">

              <tr>
                <td colspan="4" class="text-center py-4">
                  Carregando produtos...
                </td>
              </tr>

            </tbody>

          </table>

        </div>

      </div>

    </section>

  </main>

  <script src="../public/assets/js/detalhes-venda.js" defer></script>

</body>

</html>