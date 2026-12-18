
<?php

/*
 * Conexão com o banco de dados do StockPro.
 * Utiliza PDO e configurações armazenadas no arquivo .env.
 */

// Caminho do arquivo .env na raiz do projeto.
$caminhoEnv = __DIR__ . '/../.env';

// Verifica se o arquivo .env existe e pode ser lido.
if (!is_file($caminhoEnv) || !is_readable($caminhoEnv)) {

    error_log('Arquivo .env não encontrado ou sem permissão de leitura.');

    http_response_code(500);

    exit('Configurações do sistema não encontradas.');
}

// Carrega as configurações sem conversões automáticas.
$variaveis = parse_ini_file(
    $caminhoEnv,
    false,
    INI_SCANNER_RAW
);

// Verifica se o arquivo foi carregado corretamente.
if ($variaveis === false) {

    error_log('Não foi possível carregar o arquivo .env.');

    http_response_code(500);

    exit('Erro ao carregar as configurações.');
}

// Recupera os dados da conexão.
$host = trim($variaveis['DB_HOST'] ?? '');

$porta = trim((string) ($variaveis['DB_PORT'] ?? ''));

$banco = trim($variaveis['DB_NAME'] ?? '');

$usuario = trim($variaveis['DB_USER'] ?? '');

$senha = (string) ($variaveis['DB_PASS'] ?? '');

// Verifica se as configurações obrigatórias foram preenchidas.
if (
    $host === '' ||
    $porta === '' ||
    $banco === '' ||
    $usuario === ''
) {

    error_log(
        'Configurações obrigatórias do banco incompletas. ' .
            'Verifique DB_HOST, DB_PORT, DB_NAME e DB_USER.'
    );

    http_response_code(500);

    exit('Configurações do banco de dados inválidas.');
}

// Verifica se a porta contém um número válido.
if (
    !ctype_digit($porta) ||
    (int) $porta < 1 ||
    (int) $porta > 65535
) {

    error_log('Porta do banco de dados inválida.');

    http_response_code(500);

    exit('Configuração da conexão inválida.');
}

// Verifica caracteres inesperados nas configurações do DSN.
if (
    str_contains($host, ';') ||
    str_contains($host, ':') ||
    str_contains($banco, ';') ||
    str_contains($banco, '=') ||
    str_contains($banco, ';') ||
    str_contains($usuario, ';')
) {

    error_log('Configurações do banco contêm caracteres inválidos.');

    http_response_code(500);

    exit('Configurações do banco de dados inválidas.');
}

try {

    // Cria a conexão com o banco de dados usando PDO.
    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false,

            PDO::ATTR_STRINGIFY_FETCHES => false
        ]
    );
} catch (PDOException $erro) {

    // Registra os detalhes apenas no log do servidor.
    error_log(
        'Erro na conexão com o banco: ' . $erro->getMessage()
    );

    http_response_code(500);

    exit('Não foi possível conectar ao banco de dados.');
}
