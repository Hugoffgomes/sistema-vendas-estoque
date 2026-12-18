
<?php

/*
 * API de usuários do StockPro.
 * Responsável pelo gerenciamento dos usuários do sistema.
 */

// Define o formato das respostas.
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

// Conta caracteres, inclusive letras com acentos.
function contarCaracteres($texto)
{
  if (function_exists('mb_strlen')) {
    return mb_strlen($texto, 'UTF-8');
  }

  $resultado = preg_match_all('/./us', $texto);

  return $resultado === false ? strlen($texto) : $resultado;
}

// Valida identificadores positivos.
function validarId($valor)
{
  if (!is_string($valor) && !is_int($valor)) {
    return false;
  }

  $id = filter_var($valor, FILTER_VALIDATE_INT);

  if ($id === false || $id < 1) {
    return false;
  }

  return $id;
}

// Verifica se o erro do banco é de e-mail duplicado.
function ehEmailDuplicado(PDOException $erro)
{
  $codigoSQL = $erro->getCode();

  $codigoMySQL = $erro->errorInfo[1] ?? null;

  return $codigoSQL === '23000' && $codigoMySQL == 1062;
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

// Verifica se o usuário conectado é administrador.
if (
  !isset($_SESSION['usuario_perfil']) ||
  $_SESSION['usuario_perfil'] !== 'admin'
) {
  responder([
    'sucesso' => false,
    'mensagem' => 'Acesso permitido somente para administradores.'
  ], 403);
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
// 1. LISTAR USUÁRIOS
// =====================================

if ($metodo === 'GET') {

  $acao = $_GET['acao'] ?? 'listar';

  if ($acao !== 'listar') {
    responder([
      'sucesso' => false,
      'mensagem' => 'Ação inválida.'
    ], 400);
  }

  try {

    // Não consulta as senhas dos usuários.
    $consulta = $pdo->query("
            SELECT
                id,
                nome,
                email,
                perfil,
                criado_em
            FROM usuarios
            ORDER BY nome ASC
        ");

    responder([
      'sucesso' => true,
      'usuarios' => $consulta->fetchAll(PDO::FETCH_ASSOC)
    ]);
  } catch (PDOException $erro) {

    error_log($erro->getMessage());

    responder([
      'sucesso' => false,
      'mensagem' => 'Não foi possível carregar os usuários.'
    ], 500);
  } catch (Throwable $erro) {

    error_log($erro->getMessage());

    responder([
      'sucesso' => false,
      'mensagem' => 'Ocorreu um erro inesperado ao carregar os usuários.'
    ], 500);
  }
}

// =====================================
// 2. RECEBER DADOS
// =====================================

$conteudo = file_get_contents('php://input');

$dados = json_decode($conteudo, true);

// Verifica se o JSON recebido é válido.
if (json_last_error() !== JSON_ERROR_NONE || !is_array($dados)) {
  responder([
    'sucesso' => false,
    'mensagem' => 'Dados inválidos.'
  ], 400);
}

// Verifica a ação recebida.
$acao = $dados['acao'] ?? '';

if (!is_string($acao)) {
  responder([
    'sucesso' => false,
    'mensagem' => 'Ação inválida.'
  ], 400);
}

try {

  // =====================================
  // 3. CADASTRAR USUÁRIO
  // =====================================

  if ($acao === 'cadastrar') {

    $nomeRecebido = $dados['nome'] ?? '';
    $emailRecebido = $dados['email'] ?? '';
    $senha = $dados['senha'] ?? '';
    $perfil = $dados['perfil'] ?? 'funcionario';

    // Valida o nome.
    if (!is_string($nomeRecebido)) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Informe um nome válido.'
      ], 400);
    }

    $nome = trim($nomeRecebido);

    if ($nome === '' || contarCaracteres($nome) > 150) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Informe um nome válido de até 150 caracteres.'
      ], 400);
    }

    // Valida o e-mail.
    if (!is_string($emailRecebido)) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Informe um e-mail válido.'
      ], 400);
    }

    $email = strtolower(trim($emailRecebido));

    if (
      !filter_var($email, FILTER_VALIDATE_EMAIL) ||
      strlen($email) > 150
    ) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Informe um e-mail válido.'
      ], 400);
    }

    // Valida a senha.
    if (
      !is_string($senha) ||
      strlen($senha) < 8 ||
      strlen($senha) > 72
    ) {
      responder([
        'sucesso' => false,
        'mensagem' => 'A senha deve ter entre 8 e 72 caracteres.'
      ], 400);
    }

    // Valida o perfil.
    if (
      !is_string($perfil) ||
      !in_array($perfil, ['admin', 'funcionario'], true)
    ) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Perfil de usuário inválido.'
      ], 400);
    }

    // Verifica se o e-mail já está cadastrado.
    $consulta = $pdo->prepare("
            SELECT id
            FROM usuarios
            WHERE email = ?
            LIMIT 1
        ");

    $consulta->execute([$email]);

    if ($consulta->fetch()) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Este e-mail já está cadastrado.'
      ], 409);
    }

    // Protege a senha usando hash.
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    if ($senhaHash === false) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Não foi possível proteger a senha.'
      ], 500);
    }

    // Cadastra o usuário.
    $consulta = $pdo->prepare("
            INSERT INTO usuarios (nome, email, senha, perfil)
            VALUES (?, ?, ?, ?)
        ");

    $consulta->execute([
      $nome,
      $email,
      $senhaHash,
      $perfil
    ]);

    responder([
      'sucesso' => true,
      'mensagem' => 'Usuário cadastrado com sucesso.',
      'id' => $pdo->lastInsertId()
    ]);
  }

  // =====================================
  // 4. EDITAR USUÁRIO
  // =====================================

  if ($acao === 'editar') {

    $id = validarId($dados['id'] ?? null);

    $nomeRecebido = $dados['nome'] ?? '';
    $emailRecebido = $dados['email'] ?? '';
    $senha = $dados['senha'] ?? '';
    $perfil = $dados['perfil'] ?? '';

    // Valida o identificador.
    if ($id === false) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Usuário inválido.'
      ], 400);
    }

    // Valida o nome.
    if (!is_string($nomeRecebido)) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Informe um nome válido.'
      ], 400);
    }

    $nome = trim($nomeRecebido);

    if ($nome === '' || contarCaracteres($nome) > 150) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Informe um nome válido de até 150 caracteres.'
      ], 400);
    }

    // Valida o e-mail.
    if (!is_string($emailRecebido)) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Informe um e-mail válido.'
      ], 400);
    }

    $email = strtolower(trim($emailRecebido));

    if (
      !filter_var($email, FILTER_VALIDATE_EMAIL) ||
      strlen($email) > 150
    ) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Informe um e-mail válido.'
      ], 400);
    }

    // Valida o perfil.
    if (
      !is_string($perfil) ||
      !in_array($perfil, ['admin', 'funcionario'], true)
    ) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Perfil de usuário inválido.'
      ], 400);
    }

    // Valida a senha, caso seja informada.
    if (!is_string($senha)) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Senha inválida.'
      ], 400);
    }

    if (
      $senha !== '' &&
      (strlen($senha) < 8 || strlen($senha) > 72)
    ) {
      responder([
        'sucesso' => false,
        'mensagem' => 'A nova senha deve ter entre 8 e 72 caracteres.'
      ], 400);
    }

    // Impede que o administrador retire seu próprio perfil.
    if (
      (int) $_SESSION['usuario_id'] === $id &&
      $perfil !== 'admin'
    ) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Você não pode retirar seu próprio perfil de administrador.'
      ], 403);
    }

    // Inicia uma transação.
    $pdo->beginTransaction();

    // Verifica se o usuário existe e bloqueia seu registro.
    $consulta = $pdo->prepare("
            SELECT id, perfil
            FROM usuarios
            WHERE id = ?
            FOR UPDATE
        ");

    $consulta->execute([$id]);

    $usuarioAtual = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuarioAtual) {
      $pdo->rollBack();

      responder([
        'sucesso' => false,
        'mensagem' => 'Usuário não encontrado.'
      ], 404);
    }

    // Verifica se o e-mail pertence a outro usuário.
    $consulta = $pdo->prepare("
            SELECT id
            FROM usuarios
            WHERE email = ? AND id <> ?
            LIMIT 1
        ");

    $consulta->execute([$email, $id]);

    if ($consulta->fetch()) {
      $pdo->rollBack();

      responder([
        'sucesso' => false,
        'mensagem' => 'Este e-mail já está sendo utilizado.'
      ], 409);
    }

    // Impede que o sistema fique sem administrador.
    if (
      $usuarioAtual['perfil'] === 'admin' &&
      $perfil !== 'admin'
    ) {

      $consulta = $pdo->query("
                SELECT id
                FROM usuarios
                WHERE perfil = 'admin'
                FOR UPDATE
            ");

      $administradores = $consulta->fetchAll(PDO::FETCH_ASSOC);

      if (count($administradores) <= 1) {
        $pdo->rollBack();

        responder([
          'sucesso' => false,
          'mensagem' => 'O sistema precisa ter pelo menos um administrador.'
        ], 403);
      }
    }

    // Atualiza os dados sem alterar a senha.
    if ($senha === '') {

      $consulta = $pdo->prepare("
                UPDATE usuarios
                SET nome = ?, email = ?, perfil = ?
                WHERE id = ?
            ");

      $consulta->execute([
        $nome,
        $email,
        $perfil,
        $id
      ]);
    } else {

      // Gera um novo hash para a senha.
      $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

      if ($senhaHash === false) {
        throw new RuntimeException(
          'Não foi possível gerar o hash da senha.'
        );
      }

      // Atualiza também a senha.
      $consulta = $pdo->prepare("
                UPDATE usuarios
                SET nome = ?, email = ?, senha = ?, perfil = ?
                WHERE id = ?
            ");

      $consulta->execute([
        $nome,
        $email,
        $senhaHash,
        $perfil,
        $id
      ]);
    }

    // Confirma as alterações.
    $pdo->commit();

    // Atualiza os dados da sessão, se for a própria conta.
    if ((int) $_SESSION['usuario_id'] === $id) {
      $_SESSION['usuario_nome'] = $nome;
      $_SESSION['usuario_email'] = $email;
    }

    responder([
      'sucesso' => true,
      'mensagem' => 'Usuário atualizado com sucesso.'
    ]);
  }

  // =====================================
  // 5. EXCLUIR USUÁRIO
  // =====================================

  if ($acao === 'excluir') {

    $id = validarId($dados['id'] ?? null);

    // Valida o identificador.
    if ($id === false) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Usuário inválido.'
      ], 400);
    }

    // Impede que o administrador exclua a própria conta.
    if ((int) $_SESSION['usuario_id'] === $id) {
      responder([
        'sucesso' => false,
        'mensagem' => 'Você não pode excluir sua própria conta.'
      ], 403);
    }

    // Inicia uma transação.
    $pdo->beginTransaction();

    // Verifica se o usuário existe e bloqueia seu registro.
    $consulta = $pdo->prepare("
            SELECT id, perfil
            FROM usuarios
            WHERE id = ?
            FOR UPDATE
        ");

    $consulta->execute([$id]);

    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
      $pdo->rollBack();

      responder([
        'sucesso' => false,
        'mensagem' => 'Usuário não encontrado.'
      ], 404);
    }

    // Impede a exclusão do último administrador.
    if ($usuario['perfil'] === 'admin') {

      $consulta = $pdo->query("
                SELECT id
                FROM usuarios
                WHERE perfil = 'admin'
                FOR UPDATE
            ");

      $administradores = $consulta->fetchAll(PDO::FETCH_ASSOC);

      if (count($administradores) <= 1) {
        $pdo->rollBack();

        responder([
          'sucesso' => false,
          'mensagem' => 'Não é possível excluir o último administrador.'
        ], 403);
      }
    }

    // Exclui o usuário.
    $consulta = $pdo->prepare("
            DELETE FROM usuarios
            WHERE id = ?
        ");

    $consulta->execute([$id]);

    // Confirma a exclusão.
    $pdo->commit();

    responder([
      'sucesso' => true,
      'mensagem' => 'Usuário excluído com sucesso.'
    ]);
  }

  // =====================================
  // 6. AÇÃO INVÁLIDA
  // =====================================

  responder([
    'sucesso' => false,
    'mensagem' => 'Ação não reconhecida.'
  ], 400);
} catch (PDOException $erro) {

  // Desfaz a transação se houver erro.
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  // Registra o erro técnico no log.
  error_log($erro->getMessage());

  // Trata especificamente e-mails duplicados.
  if (ehEmailDuplicado($erro)) {
    responder([
      'sucesso' => false,
      'mensagem' => 'Este e-mail já está cadastrado.'
    ], 409);
  }

  // Trata outros conflitos com o banco.
  if ($erro->getCode() === '23000') {
    responder([
      'sucesso' => false,
      'mensagem' => 'Não foi possível concluir a operação devido a um conflito com os dados existentes.'
    ], 409);
  }

  responder([
    'sucesso' => false,
    'mensagem' => 'Não foi possível processar a operação no banco de dados.'
  ], 500);
} catch (Throwable $erro) {

  // Desfaz a transação se houver erro.
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }

  error_log($erro->getMessage());

  responder([
    'sucesso' => false,
    'mensagem' => 'Ocorreu um erro inesperado ao processar a operação.'
  ], 500);
}
