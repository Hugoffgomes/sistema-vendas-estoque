
<?php

/*
 * Proteção de acesso do StockPro.
 * Verifica se existe um usuário autenticado na sessão.
 */

// Inicia a sessão caso ainda não esteja ativa.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se existe um usuário autenticado.
if (
    !isset($_SESSION['usuario_id']) ||
    !is_numeric($_SESSION['usuario_id']) ||
    (int) $_SESSION['usuario_id'] <= 0
) {

    // Encerra a sessão atual.
    $_SESSION = [];

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }

    // Redireciona para a página de login.
    header('Location: /sistema-vendas-estoque/index.php');
    exit;
}
