
<?php

/*
 * Painel de controle do StockPro.
 * Apresenta indicadores, gráfico de vendas e situação do estoque.
 */

// =====================================
// 1. Proteção de acesso e conexão
// =====================================

require_once __DIR__ . '/config/proteger.php';
require_once __DIR__ . '/config/conexao.php';


// =====================================
// 2. Funções auxiliares
// =====================================

// Protege os textos antes de exibi-los no HTML.
function escaparTexto($valor)
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Formata valores monetários no padrão brasileiro.
function formatarMoeda($valor)
{
    return 'R$ ' . number_format(
        (float) $valor,
        2,
        ',',
        '.'
    );
}


// =====================================
// 3. Indicadores do dashboard
// =====================================

// Total de produtos cadastrados.
$consultaProdutos = $pdo->query("
    SELECT COUNT(*)
    FROM produtos
");

$totalProdutos = (int) $consultaProdutos->fetchColumn();


// Total de unidades disponíveis no estoque.
$consultaEstoque = $pdo->query("
    SELECT COALESCE(SUM(quantidade), 0)
    FROM produtos
");

$totalUnidadesEstoque = (int) $consultaEstoque->fetchColumn();


// Total de produtos que atingiram o estoque mínimo.
$consultaEstoqueBaixo = $pdo->query("
    SELECT COUNT(*)
    FROM produtos
    WHERE quantidade <= estoque_minimo
");

$totalProdutosEstoqueBaixo = (int) $consultaEstoqueBaixo->fetchColumn();


// Valor acumulado das vendas finalizadas.
$consultaVendas = $pdo->query("
    SELECT COALESCE(SUM(total), 0)
    FROM vendas
    WHERE status = 'finalizada'
");

$valorTotalVendas = (float) $consultaVendas->fetchColumn();


// =====================================
// 4. Produtos com estoque baixo
// =====================================

// Busca até cinco produtos que precisam de reposição.
$consultaProdutosBaixos = $pdo->query("
    SELECT
        nome,
        quantidade,
        estoque_minimo
    FROM produtos
    WHERE quantidade <= estoque_minimo
    ORDER BY quantidade ASC, nome ASC
    LIMIT 5
");

$produtosEstoqueBaixo = $consultaProdutosBaixos->fetchAll(
    PDO::FETCH_ASSOC
);


// =====================================
// 5. Dados do gráfico de vendas
// =====================================

// Nomes dos meses exibidos no gráfico.
$nomesMeses = [
    'Janeiro',
    'Fevereiro',
    'Março',
    'Abril',
    'Maio',
    'Junho',
    'Julho',
    'Agosto',
    'Setembro',
    'Outubro',
    'Novembro',
    'Dezembro'
];

// Inicializa os valores dos meses com zero.
$valoresVendasPorMes = array_fill(0, 12, 0);


// Busca as vendas finalizadas do ano atual.
$consultaGrafico = $pdo->query("
    SELECT
        MONTH(criado_em) AS numero_mes,
        SUM(total) AS total_mes
    FROM vendas
    WHERE status = 'finalizada'
      AND YEAR(criado_em) = YEAR(CURDATE())
    GROUP BY MONTH(criado_em)
    ORDER BY MONTH(criado_em)
");

$vendasPorMes = $consultaGrafico->fetchAll(PDO::FETCH_ASSOC);


// Distribui os valores nos respectivos meses.
foreach ($vendasPorMes as $venda) {

    $numeroMes = (int) $venda['numero_mes'];

    // O índice zero representa janeiro.
    if ($numeroMes >= 1 && $numeroMes <= 12) {

        $valoresVendasPorMes[$numeroMes - 1] =
            (float) $venda['total_mes'];

    }
}


// =====================================
// 6. Preparação dos dados para JavaScript
// =====================================

$dadosGrafico = json_encode(
    [
        'meses' => $nomesMeses,
        'valores' => $valoresVendasPorMes
    ],
    JSON_UNESCAPED_UNICODE
        | JSON_HEX_TAG
        | JSON_HEX_APOS
        | JSON_HEX_QUOT
        | JSON_HEX_AMP
);

// Utiliza uma estrutura vazia caso a conversão falhe.
if ($dadosGrafico === false) {

    error_log(
        'Erro ao converter os dados do gráfico do StockPro: '
        . json_last_error_msg()
    );

    $dadosGrafico = '{"meses":[],"valores":[]}';

}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="Painel de controle do sistema de vendas e estoque."
    >

    <title>Painel de Controle | StockPro</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Estilos personalizados -->
    <link
        rel="stylesheet"
        href="public/assets/css/style.css"
    >

</head>

<body>

    <div class="app-layout">

        <!-- =====================================
             Menu lateral
        ====================================== -->

        <aside class="sidebar">

            <a href="dashboard.php" class="sidebar-brand">

                <span class="brand-icon">S</span>

                <span>
                    Stock<span class="brand-highlight">Pro</span>
                </span>

            </a>

            <p class="sidebar-label">
                MENU PRINCIPAL
            </p>

            <nav class="sidebar-nav">

                <a
                    href="dashboard.php"
                    class="nav-link active"
                    aria-current="page"
                >
                    <span aria-hidden="true">▦</span>
                    Dashboard
                </a>

                <a
                    href="pages/produtos.php"
                    class="nav-link"
                >
                    <span aria-hidden="true">▤</span>
                    Produtos e estoque
                </a>

                <a
                    href="pages/movimentacoes.php"
                    class="nav-link"
                >
                    <span aria-hidden="true">↕</span>
                    Movimentações de estoque
                </a>

                <a
                    href="pages/vendas.php"
                    class="nav-link"
                >
                    <span aria-hidden="true">🛒</span>
                    Vendas
                </a>

                <a
                    href="pages/clientes.php"
                    class="nav-link"
                >
                    <span aria-hidden="true">♙</span>
                    Clientes
                </a>

                <a
                    href="pages/relatorios.php"
                    class="nav-link"
                >
                    <span aria-hidden="true">▥</span>
                    Relatórios
                </a>

                <?php if (($_SESSION['usuario_perfil'] ?? '') === 'admin'): ?>

                    <a
                        href="pages/usuarios.php"
                        class="nav-link"
                    >
                        <span aria-hidden="true">⚙</span>
                        Usuários
                    </a>

                <?php endif; ?>

            </nav>

            <div class="sidebar-footer">

                <span class="status-dot"></span>
                Sistema operacional

            </div>

        </aside>


        <!-- =====================================
             Conteúdo principal
        ====================================== -->

        <main class="main-content">

            <!-- Cabeçalho -->
            <header class="topbar">

                <div>

                    <h1>Painel de controle</h1>

                    <p>
                        Acompanhe as vendas e o estoque do seu negócio.
                    </p>

                </div>

                <div class="user-info">

                    <div class="user-avatar">
                        <?= escaparTexto(
                            substr($_SESSION['usuario_nome'] ?? 'U', 0, 1)
                        ) ?>
                    </div>

                    <div>

                        <strong>
                            <?= escaparTexto(
                                $_SESSION['usuario_nome'] ?? 'Usuário'
                            ) ?>
                        </strong>

                        <small>
                            <?= escaparTexto(
                                $_SESSION['usuario_perfil'] ?? 'Usuário'
                            ) ?>
                        </small>

                    </div>

                    <a
                        href="logout.php"
                        class="btn btn-outline-danger btn-sm rounded-pill px-3"
                    >
                        Sair
                    </a>

                </div>

            </header>


            <!-- =====================================
                 Cartões de indicadores
            ====================================== -->

            <section class="stats-grid">

                <article class="stat-card">

                    <div class="stat-icon icon-blue">
                        ▤
                    </div>

                    <p>Produtos cadastrados</p>

                    <h2>
                        <?= escaparTexto($totalProdutos) ?>
                    </h2>

                    <small>
                        Produtos registrados no sistema
                    </small>

                </article>


                <article class="stat-card">

                    <div class="stat-icon icon-green">
                        ▣
                    </div>

                    <p>Unidades em estoque</p>

                    <h2>
                        <?= escaparTexto($totalUnidadesEstoque) ?>
                    </h2>

                    <small>
                        Soma das quantidades disponíveis
                    </small>

                </article>


                <article class="stat-card">

                    <div class="stat-icon icon-orange">
                        ⚠
                    </div>

                    <p>Estoque baixo</p>

                    <h2>
                        <?= escaparTexto($totalProdutosEstoqueBaixo) ?>
                    </h2>

                    <small>
                        Produtos que precisam de atenção
                    </small>

                </article>


                <article class="stat-card">

                    <div class="stat-icon icon-purple">
                        R$
                    </div>

                    <p>Vendas acumuladas</p>

                    <h2>
                        <?= escaparTexto(
                            formatarMoeda($valorTotalVendas)
                        ) ?>
                    </h2>

                    <small>
                        Total das vendas finalizadas
                    </small>

                </article>

            </section>


            <!-- =====================================
                 Gráfico e resumo do estoque
            ====================================== -->

            <section class="content-grid">

                <!-- Gráfico de vendas -->
                <article class="panel chart-panel">

                    <div class="panel-heading">

                        <div>

                            <h2>Vendas por mês</h2>

                            <p>
                                Valores registrados no ano atual
                            </p>

                        </div>

                        <span class="panel-tag">
                            <?= date('Y') ?>
                        </span>

                    </div>

                    <div class="chart-container">

                        <canvas
                            id="graficoVendas"
                            aria-label="Gráfico dos valores de vendas por mês"
                            role="img"
                        ></canvas>

                    </div>

                </article>


                <!-- Resumo do estoque -->
                <article class="panel summary-panel">

                    <div class="panel-heading">

                        <div>

                            <h2>Resumo do estoque</h2>

                            <p>
                                Situação atual dos produtos
                            </p>

                        </div>

                    </div>

                    <div class="summary-item">

                        <span>Produtos cadastrados</span>

                        <strong>
                            <?= escaparTexto($totalProdutos) ?>
                        </strong>

                    </div>

                    <div class="summary-item">

                        <span>Unidades disponíveis</span>

                        <strong>
                            <?= escaparTexto($totalUnidadesEstoque) ?>
                        </strong>

                    </div>

                    <div class="summary-item">

                        <span>Produtos com estoque baixo</span>

                        <strong>
                            <?= escaparTexto($totalProdutosEstoqueBaixo) ?>
                        </strong>

                    </div>

                    <div class="summary-item">

                        <span>Valor das vendas</span>

                        <strong>
                            <?= escaparTexto(
                                formatarMoeda($valorTotalVendas)
                            ) ?>
                        </strong>

                    </div>

                </article>

            </section>


            <!-- =====================================
                 Produtos com estoque baixo
            ====================================== -->

            <section class="panel stock-panel">

                <div class="panel-heading">

                    <div>

                        <h2>Produtos que precisam de reposição</h2>

                        <p>
                            Confira os itens que atingiram o estoque mínimo.
                        </p>

                    </div>

                    <a
                        href="pages/produtos.php"
                        class="btn btn-primary"
                    >
                        Ver produtos
                    </a>

                </div>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th scope="col">
                                    Produto
                                </th>

                                <th scope="col">
                                    Quantidade atual
                                </th>

                                <th scope="col">
                                    Estoque mínimo
                                </th>

                                <th scope="col">
                                    Situação
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if (empty($produtosEstoqueBaixo)): ?>

                                <tr>

                                    <td
                                        colspan="4"
                                        class="empty-state"
                                    >
                                        Nenhum produto precisa de reposição no momento.
                                    </td>

                                </tr>

                            <?php else: ?>

                                <?php foreach ($produtosEstoqueBaixo as $produto): ?>

                                    <tr>

                                        <td>

                                            <strong>
                                                <?= escaparTexto($produto['nome']) ?>
                                            </strong>

                                        </td>

                                        <td>
                                            <?= escaparTexto($produto['quantidade']) ?>
                                        </td>

                                        <td>
                                            <?= escaparTexto($produto['estoque_minimo']) ?>
                                        </td>

                                        <td>

                                            <span class="stock-badge">
                                                Repor estoque
                                            </span>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- Rodapé -->
            <footer class="page-footer">

                Sistema de Vendas e Estoque · StockPro

            </footer>

        </main>

    </div>


    <!-- Biblioteca Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Dados enviados pelo PHP para o JavaScript -->
    <script>
        const dadosDoGrafico = <?= $dadosGrafico ?>;
    </script>

    <!-- Configuração do gráfico -->
    <script src="public/assets/js/dashboard.js"></script>

</body>

</html>
