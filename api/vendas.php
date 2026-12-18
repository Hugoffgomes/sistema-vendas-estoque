
<?php

/*
 * API de vendas do StockPro.
 * Responsável por consultar e registrar vendas.
 */

// Define o formato das respostas.
header('Content-Type: application/json; charset=utf-8');

// Limite de produtos diferentes por venda.
define('LIMITE_ITENS_VENDA', 50);

// Limite da coluna DECIMAL(10,2), convertido para centavos.
define('LIMITE_TOTAL_CENTAVOS', 9999999999);

// Erro de operação com status HTTP específico.
class ErroOperacao extends RuntimeException
{
  public $statusHttp;

  public function __construct($mensagem, $statusHttp = 400)
  {
    parent::__construct($mensagem);

    $this->statusHttp = $statusHttp;
  }
}

// Envia uma resposta em JSON e encerra a execução.
function responder($dados, $status = 200)
{
  http_response_code($status);

  echo json_encode(
    $dados,
    JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
  );

  exit;
}

// Converte um valor decimal do banco para centavos.
// Exemplo: "12999.99" vira 1299999.
function converterParaCentavos($valor)
{
  $valor = trim((string) $valor);

  if (!preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/', $valor)) {
    throw new RuntimeException('O preço de um produto é inválido.');
  }

  $partes = explode('.', $valor);

  $reais = (int) $partes[0];

  $centavos = isset($partes[1])
    ? (int) str_pad($partes[1], 2, '0')
    : 0;

  return ($reais * 100) + $centavos;
}

// Formata centavos para o padrão decimal do banco.
function formatarValorBanco($centavos)
{
  $reais = intdiv($centavos, 100);

  $restante = $centavos % 100;

  return $reais . '.' . str_pad(
    $restante,
    2,
    '0',
    STR_PAD_LEFT
  );
}

// =====================================
// 1. VERIFICAÇÃO DE SESSÃO
// =====================================

// Inicia a sessão, caso ainda não esteja ativa.
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Valida o usuário conectado.
$usuarioId = filter_var(
  $_SESSION['usuario_id'] ?? null,
  FILTER_VALIDATE_INT
);

if ($usuarioId === false || $usuarioId < 1) {
  responder([
    'sucesso' => false,
    'mensagem' => 'Você precisa estar conectado.'
  ], 401);
}

// Identifica o método HTTP.
$metodo = $_SERVER['REQUEST_METHOD'];

// Verifica se o método é permitido.
if (!in_array($metodo, ['GET', 'POST'], true)) {

  header('Allow: GET, POST');

  responder([
    'sucesso' => false,
    'mensagem' => 'Método não permitido.'
  ], 405);
}

// Conexão com o banco de dados.
require_once __DIR__ . '/../config/conexao.php';

// =====================================
// 2. CONSULTAS
// =====================================

if ($metodo === 'GET') {

  try {

    $acao = $_GET['acao'] ?? 'listar';

    // Busca clientes e produtos disponíveis.
    if ($acao === 'opcoes') {

      $consulta = $pdo->query("
                SELECT id, nome
                FROM clientes
                ORDER BY nome ASC
            ");

      $clientes = $consulta->fetchAll(PDO::FETCH_ASSOC);

      $consulta = $pdo->query("
                SELECT id, nome, preco, quantidade
                FROM produtos
                WHERE quantidade > 0
                ORDER BY nome ASC
            ");

      $produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

      responder([
        'sucesso' => true,
        'clientes' => $clientes,
        'produtos' => $produtos
      ]);
    }

    // Consulta os detalhes de uma venda.
    if ($acao === 'detalhes') {

      $vendaId = filter_var(
        $_GET['id'] ?? null,
        FILTER_VALIDATE_INT
      );

      if ($vendaId === false || $vendaId < 1) {
        responder([
          'sucesso' => false,
          'mensagem' => 'Número da venda inválido.'
        ], 400);
      }

      // Busca as informações gerais da venda.
      $consulta = $pdo->prepare("
                SELECT
                    v.id,
                    v.total,
                    v.status,
                    v.criado_em,
                    c.nome AS cliente_nome,
                    u.nome AS usuario_nome
                FROM vendas v
                LEFT JOIN clientes c ON c.id = v.cliente_id
                LEFT JOIN usuarios u ON u.id = v.usuario_id
                WHERE v.id = ?
            ");

      $consulta->execute([$vendaId]);

      $venda = $consulta->fetch(PDO::FETCH_ASSOC);

      if (!$venda) {
        responder([
          'sucesso' => false,
          'mensagem' => 'Venda não encontrada.'
        ], 404);
      }

      // Busca os produtos da venda.
      $consulta = $pdo->prepare("
                SELECT
                    COALESCE(
                        p.nome,
                        'Produto não disponível'
                    ) AS produto_nome,
                    iv.preco_unitario,
                    iv.quantidade,
                    (
                        iv.preco_unitario * iv.quantidade
                    ) AS subtotal
                FROM itens_venda iv
                LEFT JOIN produtos p ON p.id = iv.produto_id
                WHERE iv.venda_id = ?
                ORDER BY iv.id ASC
            ");

      $consulta->execute([$vendaId]);

      $itens = $consulta->fetchAll(PDO::FETCH_ASSOC);

      responder([
        'sucesso' => true,
        'venda' => $venda,
        'itens' => $itens
      ]);
    }

    // Verifica se a ação é listar.
    if ($acao !== 'listar') {
      responder([
        'sucesso' => false,
        'mensagem' => 'Ação de consulta não reconhecida.'
      ], 400);
    }

    // Lista todas as vendas.
    $consulta = $pdo->query("
            SELECT
                v.id,
                v.total,
                v.status,
                v.criado_em,
                c.nome AS cliente_nome,
                u.nome AS usuario_nome
            FROM vendas v
            LEFT JOIN clientes c ON c.id = v.cliente_id
            LEFT JOIN usuarios u ON u.id = v.usuario_id
            ORDER BY v.id DESC
        ");

    responder([
      'sucesso' => true,
      'vendas' => $consulta->fetchAll(PDO::FETCH_ASSOC)
    ]);
  } catch (PDOException $erro) {

    error_log($erro->getMessage());

    responder([
      'sucesso' => false,
      'mensagem' => 'Não foi possível consultar as vendas.'
    ], 500);
  } catch (Throwable $erro) {

    error_log($erro->getMessage());

    responder([
      'sucesso' => false,
      'mensagem' => 'Ocorreu um erro inesperado ao consultar as vendas.'
    ], 500);
  }
}

// =====================================
// 3. RECEBER DADOS DA VENDA
// =====================================

// Recebe os dados enviados pelo JavaScript.
$conteudo = file_get_contents('php://input');

$dados = json_decode($conteudo, true);

// Verifica se o JSON é válido.
if (json_last_error() !== JSON_ERROR_NONE || !is_array($dados)) {
  responder([
    'sucesso' => false,
    'mensagem' => 'Os dados enviados são inválidos.'
  ], 400);
}

// Verifica a ação recebida.
$acao = $dados['acao'] ?? '';

if (!is_string($acao) || $acao !== 'finalizar') {
  responder([
    'sucesso' => false,
    'mensagem' => 'Ação não reconhecida.'
  ], 400);
}

// Recebe os dados da venda.
$clienteRecebido = $dados['cliente_id'] ?? null;

$itens = $dados['itens'] ?? [];

// =====================================
// 4. VALIDAR CLIENTE
// =====================================

// O cliente é opcional.
if (
  $clienteRecebido === '' ||
  $clienteRecebido === null
) {

  $clienteId = null;
} else {

  if (
    !is_string($clienteRecebido) &&
    !is_int($clienteRecebido)
  ) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Cliente inválido.'
    ], 400);
  }

  $clienteId = filter_var(
    $clienteRecebido,
    FILTER_VALIDATE_INT
  );

  if ($clienteId === false || $clienteId < 1) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Cliente inválido.'
    ], 400);
  }
}

// =====================================
// 5. VALIDAR PRODUTOS
// =====================================

// Verifica se existem produtos na venda.
if (
  !is_array($itens) ||
  count($itens) === 0 ||
  count($itens) > LIMITE_ITENS_VENDA
) {
  responder([
    'sucesso' => false,
    'mensagem' => 'A venda deve possuir entre 1 e 50 produtos diferentes.'
  ], 400);
}

// Agrupa produtos repetidos.
$itensAgrupados = [];

foreach ($itens as $item) {

  if (!is_array($item)) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Um dos produtos informados é inválido.'
    ], 400);
  }

  $produtoRecebido = $item['produto_id'] ?? null;

  $quantidadeRecebida = $item['quantidade'] ?? null;

  // Valida os tipos dos dados.
  if (
    (!is_string($produtoRecebido) && !is_int($produtoRecebido)) ||
    (!is_string($quantidadeRecebida) && !is_int($quantidadeRecebida))
  ) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Verifique os produtos e as quantidades informadas.'
    ], 400);
  }

  $produtoId = filter_var(
    $produtoRecebido,
    FILTER_VALIDATE_INT
  );

  $quantidade = filter_var(
    $quantidadeRecebida,
    FILTER_VALIDATE_INT
  );

  if (
    $produtoId === false ||
    $produtoId < 1 ||
    $quantidade === false ||
    $quantidade < 1 ||
    $quantidade > 1000000
  ) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Verifique os produtos e as quantidades informadas.'
    ], 400);
  }

  if (!isset($itensAgrupados[$produtoId])) {
    $itensAgrupados[$produtoId] = 0;
  }

  // Evita ultrapassar o limite de quantidade.
  if (
    $itensAgrupados[$produtoId] >
    1000000 - $quantidade
  ) {
    responder([
      'sucesso' => false,
      'mensagem' => 'A quantidade informada ultrapassa o limite permitido.'
    ], 400);
  }

  $itensAgrupados[$produtoId] += $quantidade;
}

// Ordena os produtos para reduzir conflitos de bloqueio.
ksort($itensAgrupados, SORT_NUMERIC);

// =====================================
// 6. REGISTRAR VENDA
// =====================================

try {

  // Inicia uma transação.
  $pdo->beginTransaction();

  // Verifica se o usuário ainda existe.
  $consulta = $pdo->prepare("
        SELECT id
        FROM usuarios
        WHERE id = ?
    ");

  $consulta->execute([$usuarioId]);

  if (!$consulta->fetch(PDO::FETCH_ASSOC)) {
    throw new ErroOperacao(
      'O usuário conectado não foi encontrado.',
      401
    );
  }

  // Verifica se o cliente existe.
  if ($clienteId !== null) {

    $consulta = $pdo->prepare("
            SELECT id
            FROM clientes
            WHERE id = ?
        ");

    $consulta->execute([$clienteId]);

    if (!$consulta->fetch(PDO::FETCH_ASSOC)) {
      throw new ErroOperacao(
        'Cliente não encontrado.',
        404
      );
    }
  }

  // Cria a venda inicialmente com total zero.
  $consulta = $pdo->prepare("
        INSERT INTO vendas
            (cliente_id, usuario_id, total, status)
        VALUES (?, ?, 0, ?)
    ");

  $consulta->execute([
    $clienteId,
    $usuarioId,
    'finalizada'
  ]);

  $vendaId = $pdo->lastInsertId();

  $totalCentavos = 0;

  // Prepara as consultas dos produtos.
  $consultaProduto = $pdo->prepare("
        SELECT id, nome, preco, quantidade
        FROM produtos
        WHERE id = ?
        FOR UPDATE
    ");

  $consultaItem = $pdo->prepare("
        INSERT INTO itens_venda
            (venda_id, produto_id, quantidade, preco_unitario)
        VALUES (?, ?, ?, ?)
    ");

  $atualizarEstoque = $pdo->prepare("
        UPDATE produtos
        SET quantidade = quantidade - ?
        WHERE id = ?
        AND quantidade >= ?
    ");

  $registrarMovimentacao = $pdo->prepare("
        INSERT INTO movimentacoes_estoque
            (produto_id, tipo, quantidade, motivo)
        VALUES (?, ?, ?, ?)
    ");

  // Processa cada produto da venda.
  foreach ($itensAgrupados as $produtoId => $quantidade) {

    // Busca o produto e bloqueia seu registro.
    $consultaProduto->execute([$produtoId]);

    $produto = $consultaProduto->fetch(PDO::FETCH_ASSOC);

    if (!$produto) {
      throw new ErroOperacao(
        'Um dos produtos selecionados não existe.',
        404
      );
    }

    $estoqueAtual = (int) $produto['quantidade'];

    // Verifica se existe estoque suficiente.
    if ($estoqueAtual < $quantidade) {
      throw new ErroOperacao(
        'Estoque insuficiente para o produto: ' .
          $produto['nome'],
        409
      );
    }

    // Converte o preço para centavos.
    $precoCentavos = converterParaCentavos(
      $produto['preco']
    );

    $subtotalCentavos = $precoCentavos * $quantidade;

    // Verifica o limite do total permitido.
    if (
      $subtotalCentavos >
      LIMITE_TOTAL_CENTAVOS - $totalCentavos
    ) {
      throw new ErroOperacao(
        'O valor total da venda ultrapassa o limite permitido.',
        400
      );
    }

    $totalCentavos += $subtotalCentavos;

    // Formata o preço para o banco de dados.
    $precoUnitario = formatarValorBanco(
      $precoCentavos
    );

    // Registra o produto na venda.
    $consultaItem->execute([
      $vendaId,
      $produtoId,
      $quantidade,
      $precoUnitario
    ]);

    // Desconta a quantidade do estoque.
    $atualizarEstoque->execute([
      $quantidade,
      $produtoId,
      $quantidade
    ]);

    if ($atualizarEstoque->rowCount() !== 1) {
      throw new ErroOperacao(
        'Não foi possível atualizar o estoque do produto: ' .
          $produto['nome'],
        409
      );
    }

    // Registra a saída no histórico do estoque.
    $registrarMovimentacao->execute([
      $produtoId,
      'saida',
      $quantidade,
      'Venda número ' . $vendaId
    ]);
  }

  // Formata o total para o banco.
  $total = formatarValorBanco($totalCentavos);

  // Atualiza o total da venda.
  $consulta = $pdo->prepare("
        UPDATE vendas
        SET total = ?
        WHERE id = ?
    ");

  $consulta->execute([
    $total,
    $vendaId
  ]);

  // Confirma todas as operações.
  $pdo->commit();

  responder([
    'sucesso' => true,
    'mensagem' => 'Venda realizada com sucesso!',
    'venda_id' => $vendaId,
    'total' => $total
  ]);
} catch (ErroOperacao $erro) {

  // Desfaz as operações caso alguma validação falhe.
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  responder([
    'sucesso' => false,
    'mensagem' => $erro->getMessage()
  ], $erro->statusHttp);
} catch (PDOException $erro) {

  // Desfaz as operações caso ocorra um erro no banco.
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  error_log($erro->getMessage());

  responder([
    'sucesso' => false,
    'mensagem' => 'Não foi possível registrar a venda. Tente novamente.'
  ], 500);
} catch (Throwable $erro) {

  // Desfaz as operações caso ocorra outro erro.
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  error_log($erro->getMessage());

  responder([
    'sucesso' => false,
    'mensagem' => 'Ocorreu um erro inesperado ao registrar a venda.'
  ], 500);
}
