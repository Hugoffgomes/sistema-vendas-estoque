<?php

/*
 * API de clientes do StockPro.
 * Responsável pelo cadastro, consulta, edição e exclusão.
 */

// Define que a resposta será em JSON.
header('Content-Type: application/json; charset=utf-8');

// Envia uma resposta em JSON e encerra a execução.
function responder($dados, $codigo = 200)
{
  http_response_code($codigo);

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
    'erro' => 'Você precisa estar autenticado para realizar esta operação.'
  ], 401);
}

// Conexão com o banco de dados.
require_once __DIR__ . '/../config/conexao.php';

try {

  // Identifica o método HTTP utilizado.
  $metodo = $_SERVER['REQUEST_METHOD'];

  // =====================================
  // 1. Listar clientes
  // =====================================

  if ($metodo === 'GET') {

    $consulta = $pdo->query("
            SELECT
                id,
                nome,
                email,
                telefone,
                criado_em
            FROM clientes
            ORDER BY id DESC
        ");

    responder($consulta->fetchAll());
  }

  // =====================================
  // 2. Verificar método permitido
  // =====================================

  if ($metodo !== 'POST') {

    header('Allow: GET, POST');

    responder([
      'erro' => 'Método não permitido.'
    ], 405);
  }

  // =====================================
  // 3. Receber dados do JavaScript
  // =====================================

  $conteudo = file_get_contents('php://input');

  $dados = json_decode($conteudo, true);

  // Verifica se o JSON recebido é válido.
  if (json_last_error() !== JSON_ERROR_NONE || !is_array($dados)) {
    responder([
      'erro' => 'Os dados enviados são inválidos.'
    ], 400);
  }

  // Identifica a ação solicitada.
  $acao = $dados['acao'] ?? '';

  if (!is_string($acao)) {
    responder([
      'erro' => 'Ação inválida.'
    ], 400);
  }

  // =====================================
  // 4. Cadastrar ou editar cliente
  // =====================================

  if ($acao === 'salvar') {

    // Identificador do cliente.
    $id = null;

    if (
      isset($dados['id']) &&
      $dados['id'] !== '' &&
      $dados['id'] !== null
    ) {

      if (!is_string($dados['id']) && !is_int($dados['id'])) {
        responder([
          'erro' => 'Identificador do cliente inválido.'
        ], 400);
      }

      $id = filter_var(
        $dados['id'],
        FILTER_VALIDATE_INT
      );

      if ($id === false || $id < 1) {
        responder([
          'erro' => 'Identificador do cliente inválido.'
        ], 400);
      }
    }

    // Nome do cliente.
    $nomeRecebido = $dados['nome'] ?? '';

    if (!is_string($nomeRecebido)) {
      responder([
        'erro' => 'Informe um nome válido.'
      ], 400);
    }

    $nome = trim($nomeRecebido);

    if (
      $nome === '' ||
      mb_strlen($nome, 'UTF-8') > 150
    ) {
      responder([
        'erro' => 'O nome deve possuir entre 1 e 150 caracteres.'
      ], 400);
    }

    // E-mail do cliente.
    $emailRecebido = $dados['email'] ?? '';

    if (!is_string($emailRecebido)) {
      responder([
        'erro' => 'Informe um e-mail válido.'
      ], 400);
    }

    $email = trim($emailRecebido);

    if ($email !== '') {

      if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        mb_strlen($email, 'UTF-8') > 150
      ) {
        responder([
          'erro' => 'Informe um e-mail válido com até 150 caracteres.'
        ], 400);
      }
    }

    // Telefone do cliente.
    $telefoneRecebido = $dados['telefone'] ?? '';

    if (!is_string($telefoneRecebido)) {
      responder([
        'erro' => 'Informe um telefone válido.'
      ], 400);
    }

    $telefone = trim($telefoneRecebido);

    if (mb_strlen($telefone, 'UTF-8') > 20) {
      responder([
        'erro' => 'O telefone deve possuir no máximo 20 caracteres.'
      ], 400);
    }

    // =====================================
    // 4.1. Atualizar cliente
    // =====================================

    if ($id !== null) {

      // Verifica se o cliente existe.
      $verifica = $pdo->prepare("
                SELECT id
                FROM clientes
                WHERE id = ?
            ");

      $verifica->execute([$id]);

      if (!$verifica->fetch()) {
        responder([
          'erro' => 'Cliente não encontrado.'
        ], 404);
      }

      // Atualiza os dados do cliente.
      $consulta = $pdo->prepare("
                UPDATE clientes
                SET
                    nome = ?,
                    email = ?,
                    telefone = ?
                WHERE id = ?
            ");

      $consulta->execute([
        $nome,
        $email !== '' ? $email : null,
        $telefone !== '' ? $telefone : null,
        $id
      ]);

      responder([
        'mensagem' => 'Cliente atualizado com sucesso!'
      ]);
    }

    // =====================================
    // 4.2. Cadastrar cliente
    // =====================================

    $consulta = $pdo->prepare("
            INSERT INTO clientes
                (nome, email, telefone)
            VALUES (?, ?, ?)
        ");

    $consulta->execute([
      $nome,
      $email !== '' ? $email : null,
      $telefone !== '' ? $telefone : null
    ]);

    responder([
      'mensagem' => 'Cliente cadastrado com sucesso!',
      'id' => $pdo->lastInsertId()
    ]);
  }

  // =====================================
  // 5. Excluir cliente
  // =====================================

  if ($acao === 'excluir') {

    $idRecebido = $dados['id'] ?? null;

    if (!is_string($idRecebido) && !is_int($idRecebido)) {
      responder([
        'erro' => 'Cliente inválido.'
      ], 400);
    }

    $id = filter_var(
      $idRecebido,
      FILTER_VALIDATE_INT
    );

    if ($id === false || $id < 1) {
      responder([
        'erro' => 'Cliente inválido.'
      ], 400);
    }

    // Exclui o cliente.
    $consulta = $pdo->prepare("
            DELETE FROM clientes
            WHERE id = ?
        ");

    $consulta->execute([$id]);

    if ($consulta->rowCount() === 0) {
      responder([
        'erro' => 'Cliente não encontrado.'
      ], 404);
    }

    responder([
      'mensagem' => 'Cliente excluído com sucesso!'
    ]);
  }

  // =====================================
  // 6. Ação não reconhecida
  // =====================================

  responder([
    'erro' => 'Ação não reconhecida.'
  ], 400);
} catch (PDOException $erro) {

  // Registra o erro técnico no log do servidor.
  error_log($erro->getMessage());

  // Verifica se a exclusão foi impedida por um relacionamento.
  if ($erro->getCode() === '23000') {

    responder([
      'erro' => 'Não foi possível excluir este cliente porque existem registros relacionados a ele.'
    ], 409);
  }

  // Resposta para outros erros do banco.
  responder([
    'erro' => 'Não foi possível realizar a operação.'
  ], 500);
}
