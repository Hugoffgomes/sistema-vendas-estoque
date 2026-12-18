<?php

/*
 * Página de movimentações do StockPro.
 * Responsável pelo registro e histórico de entradas e saídas.
 */

// Verifica se o usuário está conectado.
require_once __DIR__ . '/../config/proteger.php';

require_once __DIR__ . '/../config/conexao.php';

// Busca os produtos cadastrados para preencher o formulário.
$consultaProdutos = $pdo->query("
    SELECT id, nome
    FROM produtos
    ORDER BY nome
");

$produtos = $consultaProdutos->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Movimentações de Estoque | StockPro</title>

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
        <h1 class="h3 mb-1">Movimentações de estoque</h1>

        <p class="text-secondary mb-0">
          Registre entradas e saídas e acompanhe o histórico.
        </p>
      </div>

      <a href="../dashboard.php" class="btn btn-outline-secondary">
        Voltar ao painel
      </a>

    </div>

    <!-- Mensagens -->
    <div
      id="mensagemMovimentacao"
      class="alert d-none"
      role="alert"
      aria-live="polite">
    </div>

    <!-- Formulário -->
    <section class="card border-0 shadow-sm mb-4">

      <div class="card-body p-4">

        <h2 class="h5 mb-3">Registrar movimentação</h2>

        <form id="formMovimentacao" autocomplete="off">

          <div class="row g-3">

            <div class="col-md-6">

              <label for="produtoMovimentacao" class="form-label">
                Produto
              </label>

              <select
                id="produtoMovimentacao"
                name="produto_id"
                class="form-select"
                required>

                <option value="">Selecione um produto</option>

                <?php foreach ($produtos as $produto): ?>

                  <option value="<?= (int) $produto['id'] ?>">
                    <?= htmlspecialchars(
                      $produto['nome'],
                      ENT_QUOTES,
                      'UTF-8'
                    ) ?>
                  </option>

                <?php endforeach; ?>

              </select>

            </div>

            <div class="col-md-6">

              <label for="tipoMovimentacao" class="form-label">
                Tipo de movimentação
              </label>

              <select
                id="tipoMovimentacao"
                name="tipo"
                class="form-select"
                required>

                <option value="">Selecione o tipo</option>
                <option value="entrada">Entrada</option>
                <option value="saida">Saída</option>

              </select>

            </div>

            <div class="col-md-6">

              <label for="quantidadeMovimentacao" class="form-label">
                Quantidade
              </label>

              <input
                type="number"
                id="quantidadeMovimentacao"
                name="quantidade"
                class="form-control"
                min="1"
                step="1"
                placeholder="Digite a quantidade"
                required>

            </div>

            <div class="col-md-6">

              <label for="motivoMovimentacao" class="form-label">
                Motivo
              </label>

              <input
                type="text"
                id="motivoMovimentacao"
                name="motivo"
                class="form-control"
                maxlength="255"
                placeholder="Ex.: Reposição de estoque"
                required>

            </div>

            <div class="col-12">

              <button type="submit" class="btn btn-primary">
                Registrar movimentação
              </button>

            </div>

          </div>

        </form>

      </div>

    </section>

    <!-- Histórico -->
    <section class="card border-0 shadow-sm">

      <div class="card-body p-4">

        <h2 class="h5 mb-3">Histórico de movimentações</h2>

        <div class="table-responsive">

          <table class="table table-hover align-middle">

            <thead class="table-light">

              <tr>
                <th>Produto</th>
                <th>Tipo</th>
                <th>Quantidade</th>
                <th>Motivo</th>
                <th>Data</th>
              </tr>

            </thead>

            <tbody id="listaMovimentacoes">

              <tr>
                <td colspan="5" class="text-center text-secondary py-4">
                  Carregando movimentações...
                </td>
              </tr>

            </tbody>

          </table>

        </div>

      </div>

    </section>

  </main>

 <script src="../public/assets/js/movimentacoes.js" defer></script>

</body>

</html>s