<?php

/*
 * API de movimentações do StockPro.
 * Responsável por registrar e consultar entradas e saídas do estoque.
 */

// Define que a resposta será em JSON.
header('Content-Type: application/json; charset=utf-8');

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

// Inicia a sessão, caso ainda não esteja iniciada.
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Verifica se existe um usuário autenticado.
if (!isset($_SESSION['usuario_id'])) {
  responder([
    'sucesso' => false,
    'mensagem' => 'Você precisa estar conectado.'
  ], 401);
}

// Identifica o método HTTP utilizado.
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

try {

  // =====================================
  // 1. Consultar movimentações
  // =====================================

  if ($metodo === 'GET') {

    $consulta = $pdo->query("
            SELECT
                m.id,
                m.tipo,
                m.quantidade,
                m.motivo,
                m.criado_em,
                COALESCE(p.nome, 'Produto não disponível') AS produto_nome
            FROM movimentacoes_estoque m
            LEFT JOIN produtos p ON p.id = m.produto_id
            ORDER BY m.id DESC
        ");

    responder([
      'sucesso' => true,
      'movimentacoes' => $consulta->fetchAll()
    ]);
  }

  // =====================================
  // 2. Receber dados da movimentação
  // =====================================

  $conteudo = file_get_contents('php://input');

  $dados = json_decode($conteudo, true);

  // Verifica se o JSON recebido é válido.
  if (json_last_error() !== JSON_ERROR_NONE || !is_array($dados)) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Os dados enviados são inválidos.'
    ], 400);
  }

  // =====================================
  // 3. Validar os dados recebidos
  // =====================================

  // Identificador do produto.
  $produtoRecebido = $dados['produto_id'] ?? null;

  if (!is_string($produtoRecebido) && !is_int($produtoRecebido)) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Selecione um produto válido.'
    ], 400);
  }

  $produtoId = filter_var(
    $produtoRecebido,
    FILTER_VALIDATE_INT
  );

  if ($produtoId === false || $produtoId < 1) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Selecione um produto válido.'
    ], 400);
  }

  // Quantidade da movimentação.
  $quantidadeRecebida = $dados['quantidade'] ?? null;

  if (!is_string($quantidadeRecebida) && !is_int($quantidadeRecebida)) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Informe uma quantidade válida.'
    ], 400);
  }

  $quantidade = filter_var(
    $quantidadeRecebida,
    FILTER_VALIDATE_INT
  );

  if ($quantidade === false || $quantidade < 1) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Informe uma quantidade válida.'
    ], 400);
  }

  // Tipo da movimentação.
  $tipo = $dados['tipo'] ?? '';

  if (
    !is_string($tipo) ||
    !in_array($tipo, ['entrada', 'saida'], true)
  ) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Tipo de movimentação inválido.'
    ], 400);
  }

  // Motivo da movimentação.
  $motivoRecebido = $dados['motivo'] ?? '';

  if (!is_string($motivoRecebido)) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Informe um motivo válido.'
    ], 400);
  }

  $motivo = trim($motivoRecebido);

  if ($motivo === '') {
    responder([
      'sucesso' => false,
      'mensagem' => 'Informe o motivo da movimentação.'
    ], 400);
  }

  if (mb_strlen($motivo, 'UTF-8') > 255) {
    responder([
      'sucesso' => false,
      'mensagem' => 'O motivo deve ter no máximo 255 caracteres.'
    ], 400);
  }

  // =====================================
  // 4. Registrar movimentação
  // =====================================

  // Inicia uma transação no banco de dados.
  $pdo->beginTransaction();

  // Busca o produto e bloqueia sua linha durante a operação.
  $consulta = $pdo->prepare("
        SELECT id, nome, quantidade
        FROM produtos
        WHERE id = ?
        FOR UPDATE
    ");

  $consulta->execute([$produtoId]);

  $produto = $consulta->fetch();

  // Verifica se o produto existe.
  if (!$produto) {
    $pdo->rollBack();

    responder([
      'sucesso' => false,
      'mensagem' => 'Produto não encontrado.'
    ], 404);
  }

  // Verifica se existe estoque suficiente para uma saída.
  if (
    $tipo === 'saida' &&
    (int) $produto['quantidade'] < $quantidade
  ) {
    $pdo->rollBack();

    responder([
      'sucesso' => false,
      'mensagem' => 'Estoque insuficiente para o produto ' . $produto['nome'] . '.'
    ], 400);
  }

  // Atualiza a quantidade do estoque.
  if ($tipo === 'entrada') {

    $atualizar = $pdo->prepare("
            UPDATE produtos
            SET quantidade = quantidade + ?
            WHERE id = ?
        ");
  } else {

    $atualizar = $pdo->prepare("
            UPDATE produtos
            SET quantidade = quantidade - ?
            WHERE id = ?
        ");
  }

  $atualizar->execute([
    $quantidade,
    $produtoId
  ]);

  // Registra a movimentação no histórico.
  $registrar = $pdo->prepare("
        INSERT INTO movimentacoes_estoque
            (produto_id, tipo, quantidade, motivo)
        VALUES (?, ?, ?, ?)
    ");

  $registrar->execute([
    $produtoId,
    $tipo,
    $quantidade,
    $motivo
  ]);

  // Confirma as alterações no banco de dados.
  $pdo->commit();

  responder([
    'sucesso' => true,
    'mensagem' => 'Movimentação registrada com sucesso!'
  ]);
} catch (PDOException $erro) {

  // Desfaz as alterações caso ocorra um erro no banco.
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  // Registra o erro técnico no log do servidor.
  error_log($erro->getMessage());

  responder([
    'sucesso' => false,
    'mensagem' => 'Não foi possível realizar a operação no banco de dados.'
  ], 500);
} catch (Throwable $erro) {

  // Desfaz as alterações caso ocorra outro tipo de erro.
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  error_log($erro->getMessage());

  responder([
    'sucesso' => false,
    'mensagem' => 'Ocorreu um erro ao registrar a movimentação.'
  ], 500);
}
