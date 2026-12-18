<?php

/*
 * Página de login do StockPro.
 * Responsável por autenticar os usuários e iniciar suas sessões.
 */

// Configura opções de segurança da sessão.
if (session_status() !== PHP_SESSION_ACTIVE) {

  ini_set('session.use_strict_mode', '1');

  ini_set('session.cookie_httponly', '1');

  ini_set('session.cookie_samesite', 'Lax');

  // Ativa o cookie Secure quando o site utiliza HTTPS.
  if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
  }

  session_start();
}

// Inclui a conexão com o banco de dados.
require_once __DIR__ . '/config/conexao.php';

// Se o usuário já estiver conectado, redireciona para o painel.
if (isset($_SESSION['usuario_id'])) {

  header('Location: dashboard.php');
  exit;
}

// Mensagem exibida ao usuário.
$mensagem = '';

// Preserva o e-mail digitado.
$email = '';

// Verifica se o formulário foi enviado.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = trim($_POST['email'] ?? '');

  $senha = $_POST['senha'] ?? '';

  // Verifica se os campos foram preenchidos.
  if ($email === '' || $senha === '') {

    $mensagem = 'Preencha o e-mail e a senha.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $mensagem = 'Informe um e-mail válido.';
  } else {

    // Busca o usuário pelo e-mail.
    $consulta = $pdo->prepare("
            SELECT id, nome, email, senha, perfil
            FROM usuarios
            WHERE email = ?
            LIMIT 1
        ");

    $consulta->execute([$email]);

    $usuario = $consulta->fetch();

    // Verifica se o usuário existe e se a senha está correta.
    if ($usuario && password_verify($senha, $usuario['senha'])) {

      // Gera um novo identificador para a sessão.
      session_regenerate_id(true);

      // Armazena os dados do usuário na sessão.
      $_SESSION['usuario_id'] = $usuario['id'];

      $_SESSION['usuario_nome'] = $usuario['nome'];

      $_SESSION['usuario_email'] = $usuario['email'];

      $_SESSION['usuario_perfil'] = $usuario['perfil'];

      // Redireciona para o painel.
      header('Location: dashboard.php');
      exit;
    } else {

      // Não revela se o e-mail ou a senha estão incorretos.
      $mensagem = 'E-mail ou senha incorretos.';
    }
  }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Login | StockPro</title>

  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <!-- Estilos do StockPro -->
  <link
    rel="stylesheet"
    href="public/assets/css/style.css">

</head>

<body class="bg-light">

  <main class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div
      class="card shadow-sm border-0 p-4"
      style="width: 100%; max-width: 420px; border-radius: 14px;">

      <!-- Cabeçalho -->
      <div class="text-center mb-4">

        <h1 class="h2 fw-bold">
          StockPro
        </h1>

        <p class="text-muted">
          Acesse sua conta
        </p>

      </div>

      <!-- Mensagem de erro -->
      <?php if ($mensagem !== ''): ?>

        <div
          class="alert alert-danger"
          role="alert"
          aria-live="polite">

          <?= htmlspecialchars(
            $mensagem,
            ENT_QUOTES,
            'UTF-8'
          ) ?>

        </div>

      <?php endif; ?>

      <!-- Formulário de login -->
      <form method="POST" action="">

        <div class="mb-3">

          <label
            for="email"
            class="form-label">

            E-mail

          </label>

          <input
            type="email"
            name="email"
            id="email"
            class="form-control"
            placeholder="Digite seu e-mail"
            value="<?= htmlspecialchars(
                      $email,
                      ENT_QUOTES,
                      'UTF-8'
                    ) ?>"
            autocomplete="username"
            maxlength="150"
            required>

        </div>

        <div class="mb-4">

          <label
            for="senha"
            class="form-label">

            Senha

          </label>

          <input
            type="password"
            name="senha"
            id="senha"
            class="form-control"
            placeholder="Digite sua senha"
            autocomplete="current-password"
            required>

        </div>

        <button
          type="submit"
          class="btn btn-primary w-100">

          Entrar

        </button>

      </form>

      <!-- Rodapé -->
      <p class="text-center text-muted mt-4 mb-0">

        Sistema de Vendas e Estoque

      </p>

    </div>

  </main>

</body>

</html>