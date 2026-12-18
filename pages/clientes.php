<?php

/*
 * Página de gerenciamento de clientes do StockPro.
 * Responsável pela interface de cadastro, edição e consulta.
 */

// Verifica se o usuário está conectado.
require_once __DIR__ . '/../config/proteger.php';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Clientes | StockPro</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <link rel="stylesheet" href="../public/assets/css/style.css">
</head>

<body>

  <main class="container py-5">

    <!-- Cabeçalho -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

      <div>
        <h1 class="h2 mb-1">Clientes</h1>

        <p class="text-muted mb-0">
          Gerencie os clientes cadastrados.
        </p>
      </div>

      <a href="../dashboard.php" class="btn btn-secondary">
        Voltar ao painel
      </a>

    </div>

    <!-- Formulário -->
    <section class="card shadow-sm mb-4">

      <div class="card-body">

        <h2 class="h5 mb-3">Cadastrar cliente</h2>

        <form id="formularioCliente">

          <input
            type="hidden"
            id="clienteId"
            name="id">

          <div class="row">

            <div class="col-md-4 mb-3">

              <label for="nome" class="form-label">
                Nome
              </label>

              <input
                type="text"
                id="nome"
                name="nome"
                class="form-control"
                placeholder="Nome do cliente"
                maxlength="150"
                autocomplete="name"
                required>

            </div>

            <div class="col-md-4 mb-3">

              <label for="email" class="form-label">
                E-mail
              </label>

              <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="cliente@email.com"
                maxlength="150"
                autocomplete="email">

            </div>

            <div class="col-md-4 mb-3">

              <label for="telefone" class="form-label">
                Telefone
              </label>

              <input
                type="text"
                id="telefone"
                name="telefone"
                class="form-control"
                placeholder="(00) 00000-0000"
                maxlength="20"
                autocomplete="tel">

            </div>

          </div>

          <button
            type="submit"
            class="btn btn-primary"
            id="botaoSalvar">

            Salvar cliente

          </button>

          <button
            type="button"
            class="btn btn-secondary"
            id="botaoCancelar"
            hidden>

            Cancelar edição

          </button>

        </form>

        <!-- Mensagens -->
        <div
          id="mensagem"
          class="mt-3"
          role="alert"
          aria-live="polite">
        </div>

      </div>

    </section>

    <!-- Listagem de clientes -->
    <section class="card shadow-sm">

      <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

          <h2 class="h5 mb-0">Clientes cadastrados</h2>

          <input
            type="search"
            id="pesquisa"
            class="form-control"
            style="max-width: 280px;"
            placeholder="Pesquisar cliente..."
            aria-label="Pesquisar clientes por nome ou e-mail">

        </div>

        <div class="table-responsive">

          <table class="table table-hover align-middle">

            <thead class="table-light">

              <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Ações</th>
              </tr>

            </thead>

            <tbody id="listaClientes">

              <tr>
                <td colspan="5" class="text-center text-secondary py-4">
                  Carregando clientes...
                </td>
              </tr>

            </tbody>

          </table>

        </div>

      </div>

    </section>

  </main>

  <script src="../public/assets/js/clientes.js" defer></script>

</body>

</html>