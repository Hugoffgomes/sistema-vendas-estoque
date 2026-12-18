
<?php

/*
 * Proteção de acesso administrativo do StockPro.
 * Permite acesso somente para usuários com perfil de administrador.
 */

// Primeiro, verifica se o usuário está autenticado.
require_once __DIR__ . '/proteger.php';

// Recupera o perfil do usuário conectado.
$perfilUsuario = $_SESSION['usuario_perfil'] ?? '';

// Verifica se o usuário possui perfil de administrador.
if ($perfilUsuario !== 'admin') {

    // Registra uma tentativa de acesso sem permissão.
    error_log(
        'Acesso administrativo negado para o usuário ID: ' .
            ($_SESSION['usuario_id'] ?? 'desconhecido')
    );

    // Redireciona para o dashboard.
    header('Location: /sistema-vendas-estoque/dashboard.php');
    exit;
}
