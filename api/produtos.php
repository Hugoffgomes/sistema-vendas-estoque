
<?php

/*
 * API de produtos do StockPro.
 * Responsável pelo cadastro, consulta, edição e exclusão.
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

// Conta caracteres corretamente, inclusive letras com acentos.
function contarCaracteres($texto)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($texto, 'UTF-8');
    }

    $resultado = preg_match_all('/./us', $texto);

    return $resultado === false ? strlen($texto) : $resultado;
}

// Inicia a sessão do usuário.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se existe um usuário autenticado.
if (!isset($_SESSION['usuario_id'])) {
    responder([
        'sucesso' => false,
        'mensagem' => 'Você precisa estar autenticado para acessar esta operação.'
    ], 401);
}

// Conexão com o banco de dados.
require_once __DIR__ . '/../config/conexao.php';

// Identifica o método HTTP utilizado.
$metodo = $_SERVER['REQUEST_METHOD'];

// =====================================
// 1. Consultas de produtos e categorias
// =====================================

if ($metodo === 'GET') {

    try {

        $acao = $_GET['acao'] ?? 'listar';

        // Consulta as categorias cadastradas.
        if ($acao === 'categorias') {

            $consulta = $pdo->query(
                'SELECT id, nome
                 FROM categorias
                 ORDER BY nome'
            );

            responder([
                'sucesso' => true,
                'categorias' => $consulta->fetchAll()
            ]);
        }

        // Lista os produtos e suas respectivas categorias.
        if ($acao === 'listar') {

            $consulta = $pdo->query(
                'SELECT
                    p.id,
                    p.nome,
                    p.descricao,
                    p.categoria_id,
                    p.preco,
                    p.quantidade,
                    p.estoque_minimo,
                    c.nome AS categoria_nome
                 FROM produtos p
                 LEFT JOIN categorias c
                    ON c.id = p.categoria_id
                 ORDER BY p.id DESC'
            );

            responder([
                'sucesso' => true,
                'produtos' => $consulta->fetchAll()
            ]);
        }

        // Ação de consulta não reconhecida.
        responder([
            'sucesso' => false,
            'mensagem' => 'Ação de consulta não reconhecida.'
        ], 400);
    } catch (PDOException $erro) {

        error_log($erro->getMessage());

        responder([
            'sucesso' => false,
            'mensagem' => 'Não foi possível consultar os produtos.'
        ], 500);
    } catch (Throwable $erro) {

        error_log($erro->getMessage());

        responder([
            'sucesso' => false,
            'mensagem' => 'Ocorreu um erro inesperado ao consultar os produtos.'
        ], 500);
    }
}

// =====================================
// 2. Cadastro, edição e exclusão
// =====================================

if ($metodo === 'POST') {

    // Lê o conteúdo enviado pelo JavaScript.
    $conteudo = file_get_contents('php://input');

    $dados = json_decode($conteudo, true);

    // Verifica se o JSON recebido é válido.
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($dados)) {

        responder([
            'sucesso' => false,
            'mensagem' => 'Os dados enviados são inválidos.'
        ], 400);
    }

    try {

        $acao = $dados['acao'] ?? '';

        // =====================================
        // 2.1. Exclusão de produto
        // =====================================

        if ($acao === 'excluir') {

            $idRecebido = $dados['id'] ?? null;

            if (!is_string($idRecebido) && !is_int($idRecebido)) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Produto inválido.'
                ], 400);
            }

            $id = filter_var($idRecebido, FILTER_VALIDATE_INT);

            if ($id === false || $id < 1) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Produto inválido.'
                ], 400);
            }

            // Verifica se o produto existe.
            $consulta = $pdo->prepare(
                'SELECT id
                 FROM produtos
                 WHERE id = ?'
            );

            $consulta->execute([$id]);

            if (!$consulta->fetch()) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Produto não encontrado.'
                ], 404);
            }

            // Verifica se o produto possui histórico.
            $consulta = $pdo->prepare(
                'SELECT
                    (
                        SELECT COUNT(*)
                        FROM itens_venda
                        WHERE produto_id = ?
                    ) +
                    (
                        SELECT COUNT(*)
                        FROM movimentacoes_estoque
                        WHERE produto_id = ?
                    ) AS total_registros'
            );

            $consulta->execute([$id, $id]);

            $totalRegistros = (int) $consulta->fetchColumn();

            if ($totalRegistros > 0) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Este produto possui histórico de vendas ou movimentações e não pode ser excluído.'
                ], 409);
            }

            // Exclui o produto.
            $consulta = $pdo->prepare(
                'DELETE FROM produtos
                 WHERE id = ?'
            );

            $consulta->execute([$id]);

            responder([
                'sucesso' => true,
                'mensagem' => 'Produto excluído com sucesso!'
            ]);
        }

        // =====================================
        // 2.2. Cadastro e edição
        // =====================================

        if ($acao === 'salvar') {

            // Identificador do produto.
            $id = null;

            if (isset($dados['id']) && $dados['id'] !== '') {

                if (!is_string($dados['id']) && !is_int($dados['id'])) {

                    responder([
                        'sucesso' => false,
                        'mensagem' => 'Identificador do produto inválido.'
                    ], 400);
                }

                $id = filter_var($dados['id'], FILTER_VALIDATE_INT);

                if ($id === false || $id < 1) {

                    responder([
                        'sucesso' => false,
                        'mensagem' => 'Identificador do produto inválido.'
                    ], 400);
                }
            }

            // =====================================
            // 2.3. Validação do nome
            // =====================================

            $nomeRecebido = $dados['nome'] ?? '';

            if (!is_string($nomeRecebido)) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Informe um nome válido.'
                ], 400);
            }

            $nome = trim($nomeRecebido);

            $quantidadeCaracteres = contarCaracteres($nome);

            if ($nome === '' || $quantidadeCaracteres > 150) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'O nome deve possuir entre 1 e 150 caracteres.'
                ], 400);
            }

            // =====================================
            // 2.4. Validação da descrição
            // =====================================

            $descricaoRecebida = $dados['descricao'] ?? '';

            if (!is_string($descricaoRecebida)) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Descrição inválida.'
                ], 400);
            }

            $descricao = trim($descricaoRecebida);

            // =====================================
            // 2.5. Validação e conversão do preço
            // =====================================

            $precoRecebido = $dados['preco'] ?? '';

            if (
                !is_string($precoRecebido) &&
                !is_int($precoRecebido) &&
                !is_float($precoRecebido)
            ) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Informe um preço válido.'
                ], 400);
            }

            $preco = trim((string) $precoRecebido);

            // Formato brasileiro com separador de milhar.
            if (preg_match('/^\d{1,3}(?:\.\d{3})+,\d{1,2}$/', $preco)) {

                $preco = str_replace('.', '', $preco);
                $preco = str_replace(',', '.', $preco);

                // Formato brasileiro sem separador de milhar.
            } elseif (preg_match('/^\d+(?:,\d{1,2})?$/', $preco)) {

                $preco = str_replace(',', '.', $preco);

                // Formato com ponto decimal.
            } elseif (!preg_match('/^\d+(?:\.\d{1,2})?$/', $preco)) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Informe um preço válido, com no máximo duas casas decimais.'
                ], 400);
            }

            // Verifica se o preço é maior que zero
            // e respeita o limite do banco de dados.
            if (
                !is_numeric($preco) ||
                (float) $preco <= 0 ||
                (float) $preco > 99999999.99
            ) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'O preço deve ser maior que zero e não pode ultrapassar R$ 99.999.999,99.'
                ], 400);
            }

            // =====================================
            // 2.6. Validação da categoria
            // =====================================

            $categoriaId = $dados['categoria_id'] ?? '';

            if ($categoriaId === '' || $categoriaId === null) {

                $categoriaId = null;
            } else {

                if (!is_string($categoriaId) && !is_int($categoriaId)) {

                    responder([
                        'sucesso' => false,
                        'mensagem' => 'Selecione uma categoria válida.'
                    ], 400);
                }

                $categoriaId = filter_var(
                    $categoriaId,
                    FILTER_VALIDATE_INT
                );

                if ($categoriaId === false || $categoriaId < 1) {

                    responder([
                        'sucesso' => false,
                        'mensagem' => 'Selecione uma categoria válida.'
                    ], 400);
                }

                // Confere se a categoria existe no banco.
                $consulta = $pdo->prepare(
                    'SELECT id
                     FROM categorias
                     WHERE id = ?'
                );

                $consulta->execute([$categoriaId]);

                if (!$consulta->fetch()) {

                    responder([
                        'sucesso' => false,
                        'mensagem' => 'A categoria selecionada não existe.'
                    ], 400);
                }
            }

            // =====================================
            // 2.7. Validação da quantidade
            // =====================================

            $quantidadeRecebida = $dados['quantidade'] ?? null;

            if (
                !is_string($quantidadeRecebida) &&
                !is_int($quantidadeRecebida)
            ) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Informe uma quantidade válida.'
                ], 400);
            }

            $quantidade = filter_var(
                $quantidadeRecebida,
                FILTER_VALIDATE_INT
            );

            if (
                $quantidade === false ||
                $quantidade < 0 ||
                $quantidade > 2147483647
            ) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'A quantidade deve ser um número inteiro entre 0 e 2.147.483.647.'
                ], 400);
            }

            // =====================================
            // 2.8. Validação do estoque mínimo
            // =====================================

            $estoqueMinimoRecebido = $dados['estoque_minimo'] ?? null;

            if (
                !is_string($estoqueMinimoRecebido) &&
                !is_int($estoqueMinimoRecebido)
            ) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'Informe um estoque mínimo válido.'
                ], 400);
            }

            $estoqueMinimo = filter_var(
                $estoqueMinimoRecebido,
                FILTER_VALIDATE_INT
            );

            if (
                $estoqueMinimo === false ||
                $estoqueMinimo < 0 ||
                $estoqueMinimo > 2147483647
            ) {

                responder([
                    'sucesso' => false,
                    'mensagem' => 'O estoque mínimo deve ser um número inteiro entre 0 e 2.147.483.647.'
                ], 400);
            }

            // =====================================
            // 2.9. Atualização de produto
            // =====================================

            if ($id !== null) {

                // Verifica se o produto existe antes de atualizar.
                $verifica = $pdo->prepare(
                    'SELECT id
                     FROM produtos
                     WHERE id = ?'
                );

                $verifica->execute([$id]);

                if (!$verifica->fetch()) {

                    responder([
                        'sucesso' => false,
                        'mensagem' => 'Produto não encontrado.'
                    ], 404);
                }

                // Atualiza os dados do produto.
                $consulta = $pdo->prepare(
                    'UPDATE produtos
                     SET
                        nome = ?,
                        descricao = ?,
                        categoria_id = ?,
                        preco = ?,
                        quantidade = ?,
                        estoque_minimo = ?
                     WHERE id = ?'
                );

                $consulta->execute([
                    $nome,
                    $descricao !== '' ? $descricao : null,
                    $categoriaId,
                    $preco,
                    $quantidade,
                    $estoqueMinimo,
                    $id
                ]);

                responder([
                    'sucesso' => true,
                    'mensagem' => 'Produto atualizado com sucesso!'
                ]);
            }

            // =====================================
            // 2.10. Cadastro de produto
            // =====================================

            $consulta = $pdo->prepare(
                'INSERT INTO produtos
                    (
                        nome,
                        descricao,
                        categoria_id,
                        preco,
                        quantidade,
                        estoque_minimo
                    )
                 VALUES (?, ?, ?, ?, ?, ?)'
            );

            $consulta->execute([
                $nome,
                $descricao !== '' ? $descricao : null,
                $categoriaId,
                $preco,
                $quantidade,
                $estoqueMinimo
            ]);

            responder([
                'sucesso' => true,
                'mensagem' => 'Produto cadastrado com sucesso!',
                'id' => $pdo->lastInsertId()
            ]);
        }

        // Ação não reconhecida.
        responder([
            'sucesso' => false,
            'mensagem' => 'Ação não reconhecida.'
        ], 400);
    } catch (PDOException $erro) {

        error_log($erro->getMessage());

        responder([
            'sucesso' => false,
            'mensagem' => 'Não foi possível salvar os dados. Verifique se eles são válidos.'
        ], 500);
    } catch (Throwable $erro) {

        error_log($erro->getMessage());

        responder([
            'sucesso' => false,
            'mensagem' => 'Ocorreu um erro inesperado ao processar os dados.'
        ], 500);
    }
}

// =====================================
// 3. Métodos não permitidos
// =====================================

responder([
    'sucesso' => false,
    'mensagem' => 'Método não permitido.'
], 405);
