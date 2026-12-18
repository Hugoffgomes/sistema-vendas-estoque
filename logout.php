
<?php

/*
 * Encerra a sessão do usuário no StockPro.
 */

// Inicia a sessão, caso ainda não esteja iniciada.
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Limpa todos os dados armazenados na sessão.
$_SESSION = [];

// Verifica se os cookies estão habilitados para a sessão.
if (ini_get('session.use_cookies')) {

  $parametrosCookie = session_get_cookie_params();

  // Remove o cookie de identificação da sessão.
  setcookie(
    session_name(),
    '',
    [
      'expires' => time() - 42000,
      'path' => $parametrosCookie['path'],
      'domain' => $parametrosCookie['domain'],
      'secure' => $parametrosCookie['secure'],
      'httponly' => $parametrosCookie['httponly'],
      'samesite' => $parametrosCookie['samesite'] ?? 'Lax'
    ]
  );
}

// Encerra a sessão atual.
session_destroy();

// Redireciona para a tela de login.
header('Location: /sistema-vendas-estoque/index.php');
exit;
