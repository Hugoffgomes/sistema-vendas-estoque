<?php

/*
 * Página de relatórios do StockPro.
 * Apresenta indicadores, gráficos e movimentações do estoque.
 */

// Verifica se o usuário está conectado.
require_once __DIR__ . '/../config/proteger.php';

require_once __DIR__ . '/../config/conexao.php';

// Quantidade de vendas finalizadas.
$consultaVendas = $pdo->query("
    SELECT COUNT(*) AS quantidade
    FROM vendas
    WHERE status = 'finalizada'
");

$totalVendas = (int) $consultaVendas->fetch()['quantidade'];

// Faturamento total.
$consultaFaturamento = $pdo->query("
    SELECT COALESCE(SUM(total), 0) AS faturamento
    FROM vendas
    WHERE status = 'finalizada'
");

$faturamento = (float) $consultaFaturamento->fetch()['faturamento'];

// Quantidade de produtos cadastrados.
$consultaProdutos = $pdo->query("
    SELECT COUNT(*) AS quantidade
    FROM produtos
");

$totalProdutos = (int) $consultaProdutos->fetch()['quantidade'];

// Produtos com estoque baixo.
$consultaEstoque = $pdo->query("
    SELECT COUNT(*) AS quantidade
    FROM produtos
    WHERE quantidade <= estoque_minimo
");

$estoqueBaixo = (int) $consultaEstoque->fetch()['quantidade'];

// Produtos mais vendidos.
$consultaMaisVendidos = $pdo->query("
    SELECT
        COALESCE(p.nome, 'Produto não disponível') AS nome,
        SUM(iv.quantidade) AS quantidade_vendida
    FROM itens_venda iv
    INNER JOIN vendas v ON v.id = iv.venda_id
    LEFT JOIN produtos p ON p.id = iv.produto_id
    WHERE v.status = 'finalizada'
    GROUP BY iv.produto_id, p.nome
    ORDER BY quantidade_vendida DESC
    LIMIT 5
");

$produtosMaisVendidos = $consultaMaisVendidos->fetchAll();

// Consulta o faturamento e a quantidade de vendas de cada mês do ano atual.
$consultaMensal = $pdo->query("
    SELECT
        MONTH(criado_em) AS mes,
        SUM(total) AS faturamento,
        COUNT(*) AS quantidade_vendas
    FROM vendas
    WHERE status = 'finalizada'
    AND YEAR(criado_em) = YEAR(CURDATE())
    GROUP BY MONTH(criado_em)
");

$resultadosMensais = $consultaMensal->fetchAll();

// Prepara os dados dos 12 meses.
$faturamentoMensal = array_fill(1, 12, 0);
$vendasMensais = array_fill(1, 12, 0);

foreach ($resultadosMensais as $resultado) {
  $mes = (int) $resultado['mes'];

  if ($mes >= 1 && $mes <= 12) {
    $faturamentoMensal[$mes] = (float) $resultado['faturamento'];
    $vendasMensais[$mes] = (int) $resultado['quantidade_vendas'];
  }
}

// Consulta as últimas movimentações do estoque.
$consultaMovimentacoes = $pdo->query("
    SELECT
        m.tipo,
        m.quantidade,
        m.motivo,
        m.criado_em,
        COALESCE(p.nome, 'Produto não disponível') AS produto_nome
    FROM movimentacoes_estoque m
    LEFT JOIN produtos p ON p.id = m.produto_id
    ORDER BY m.criado_em DESC, m.id DESC
    LIMIT 10
");

$movimentacoes = $consultaMovimentacoes->fetchAll();

// Organiza os dados utilizados pelos gráficos.
$dadosRelatorios = [
  'faturamento' => array_values($faturamentoMensal),
  'vendas' => array_values($vendasMensais)
];

// Converte os dados para JSON com proteção contra caracteres especiais.
$jsonRelatorios = json_encode(
  $dadosRelatorios,
  JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_AMP |
    JSON_HEX_QUOT
);

// Evita problemas caso a conversão para JSON falhe.
if ($jsonRelatorios === false) {
  $jsonRelatorios = json_encode([
    'faturamento' => array_fill(0, 12, 0),
    'vendas' => array_fill(0, 12, 0)
  ]);
}

// Protege os textos apresentados na página.
function escapar($valor)
{
  return htmlspecialchars(
    (string) $valor,
    ENT_QUOTES,
    'UTF-8'
  );
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Relatórios | StockPro</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>

  <main class="container py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

      <div>
        <h1 class="h3 mb-1">Relatórios</h1>

        <p class="text-secondary mb-0">
          Acompanhe os resultados e o desempenho do StockPro.
        </p>
      </div>

      <a href="../dashboard.php" class="btn btn-outline-secondary">
        Voltar ao painel
      </a>

    </div>

    <!-- Indicadores principais -->
    <div class="row g-3 mb-4">

      <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">

            <p class="text-secondary mb-2">
              Faturamento total
            </p>

            <h3 class="mb-0">
              R$ <?= number_format($faturamento, 2, ',', '.') ?>
            </h3>

          </div>
        </div>
      </div>

      <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">

            <p class="text-secondary mb-2">
              Vendas finalizadas
            </p>

            <h3 class="mb-0">
              <?= $totalVendas ?>
            </h3>

          </div>
        </div>
      </div>

      <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">

            <p class="text-secondary mb-2">
              Produtos cadastrados
            </p>

            <h3 class="mb-0">
              <?= $totalProdutos ?>
            </h3>

          </div>
        </div>
      </div>

      <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">

            <p class="text-secondary mb-2">
              Produtos com estoque baixo
            </p>

            <h3 class="mb-0">
              <?= $estoqueBaixo ?>
            </h3>

          </div>
        </div>
      </div>

    </div>

    <!-- Gráficos -->
    <div class="row g-4 mb-4">

      <div class="col-lg-6">
        <section class="card border-0 shadow-sm h-100">

          <div class="card-body p-4">

            <h2 class="h5 mb-3">
              Faturamento mensal
            </h2>

            <div style="height: 300px;">
              <canvas id="graficoFaturamento"></canvas>
            </div>

          </div>

        </section>
      </div>

      <div class="col-lg-6">
        <section class="card border-0 shadow-sm h-100">

          <div class="card-body p-4">

            <h2 class="h5 mb-3">
              Vendas por mês
            </h2>

            <div style="height: 300px;">
              <canvas id="graficoVendas"></canvas>
            </div>

          </div>

        </section>
      </div>

    </div>

    <!-- Produtos mais vendidos -->
    <section class="card border-0 shadow-sm mb-4">

      <div class="card-body p-4">

        <h2 class="h5 mb-3">
          Produtos mais vendidos
        </h2>

        <div class="table-responsive">

          <table class="table table-hover align-middle">

            <thead class="table-light">
              <tr>
                <th>Produto</th>
                <th>Quantidade vendida</th>
              </tr>
            </thead>

            <tbody>

              <?php if (count($produtosMaisVendidos) > 0): ?>

                <?php foreach ($produtosMaisVendidos as $produto): ?>

                  <tr>

                    <td>
                      <?= escapar($produto['nome']) ?>
                    </td>

                    <td>
                      <?= (int) $produto['quantidade_vendida'] ?>
                    </td>

                  </tr>

                <?php endforeach; ?>

              <?php else: ?>

                <tr>
                  <td colspan="2" class="text-center text-secondary py-4">
                    Ainda não existem vendas registradas.
                  </td>
                </tr>

              <?php endif; ?>

            </tbody>

          </table>

        </div>

      </div>

    </section>

    <!-- Movimentações do estoque -->
    <section class="card border-0 shadow-sm">

      <div class="card-body p-4">

        <h2 class="h5 mb-3">
          Últimas movimentações do estoque
        </h2>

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

            <tbody>

              <?php if (count($movimentacoes) > 0): ?>

                <?php foreach ($movimentacoes as $movimentacao): ?>

                  <tr>

                    <td>
                      <?= escapar($movimentacao['produto_nome']) ?>
                    </td>

                    <td>

                      <?php if ($movimentacao['tipo'] === 'entrada'): ?>

                        <span class="badge bg-success">
                          Entrada
                        </span>

                      <?php else: ?>

                        <span class="badge bg-danger">
                          Saída
                        </span>

                      <?php endif; ?>

                    </td>

                    <td>
                      <?= (int) $movimentacao['quantidade'] ?>
                    </td>

                    <td>
                      <?= escapar($movimentacao['motivo'] ?? 'Não informado') ?>
                    </td>

                    <td>
                      <?php
                      $dataMovimentacao = strtotime($movimentacao['criado_em']);

                      echo $dataMovimentacao !== false
                        ? date('d/m/Y H:i', $dataMovimentacao)
                        : 'Data não disponível';
                      ?>
                    </td>

                  </tr>

                <?php endforeach; ?>

              <?php else: ?>

                <tr>
                  <td colspan="5" class="text-center text-secondary py-4">
                    Nenhuma movimentação de estoque encontrada.
                  </td>
                </tr>

              <?php endif; ?>

            </tbody>

          </table>

        </div>

      </div>

    </section>

  </main>

  <!-- Biblioteca dos gráficos -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Dados enviados pelo PHP para o JavaScript -->
  <script>
    window.dadosRelatorios = <?= $jsonRelatorios ?>;
  </script>

  <!-- JavaScript dos relatórios -->
  <script src="../public/assets/js/relatorios.js"></script>

</body>

</html>