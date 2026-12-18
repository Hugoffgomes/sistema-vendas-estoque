<?php

/*
 * Página de gerenciamento de usuários do StockPro.
 * Acesso permitido somente para administradores.
 */

require_once __DIR__ . '/../config/proteger-admin.php';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Usuários | StockPro</title>

  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <!-- Estilos do StockPro -->
  <link
    rel="stylesheet"
    href="../public/assets/css/style.css">

</head>

<body>

  <main class="container py-4">

    <!-- Cabeçalho -->
    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

      <div>

        <h2 class="fw-bold mb-1">
          Gerenciamento de usuários
        </h2>

        <p class="text-muted mb-0">
          Cadastre e gerencie os usuários do StockPro.
        </p>

      </div>

      <a
        href="../dashboard.php"
        class="btn btn-outline-secondary">

        Voltar ao painel

      </a>

    </header>

    <!-- Mensagens do sistema -->
    <div
      id="mensagemUsuarios"
      class="d-none mb-3"
      role="alert"
      aria-live="polite">
    </div>

    <!-- Formulário de cadastro e edição -->
    <section class="card border-0 shadow-sm mb-4">

      <div class="card-body p-4">

        <h5
          class="fw-bold mb-3"
          id="tituloFormulario">

          Cadastrar usuário

        </h5>

        <form
          id="formularioUsuario"
          autocomplete="off">

          <input
            type="hidden"
            id="usuarioId">

          <div class="row g-3">

            <!-- Nome -->
            <div class="col-md-6">

              <label
                for="nomeUsuario"
                class="form-label">

                Nome completo

              </label>

              <input
                type="text"
                id="nomeUsuario"
                class="form-control"
                maxlength="150"
                autocomplete="name"
                required>

            </div>

            <!-- E-mail -->
            <div class="col-md-6">

              <label
                for="emailUsuario"
                class="form-label">

                E-mail

              </label>

              <input
                type="email"
                id="emailUsuario"
                class="form-control"
                maxlength="150"
                autocomplete="email"
                required>

            </div>

            <!-- Senha -->
            <div class="col-md-6">

              <label
                for="senhaUsuario"
                class="form-label">

                Senha

              </label>

              <input
                type="password"
                id="senhaUsuario"
                class="form-control"
                minlength="8"
                maxlength="72"
                autocomplete="new-password"
                placeholder="Mínimo de 8 caracteres">

              <small
                class="text-muted"
                id="ajudaSenha">

                Informe uma senha para o novo usuário.

              </small>

            </div>

            <!-- Perfil -->
            <div class="col-md-6">

              <label
                for="perfilUsuario"
                class="form-label">

                Perfil de acesso

              </label>

              <select
                id="perfilUsuario"
                class="form-select"
                required>

                <option value="funcionario">
                  Funcionário
                </option>

                <option value="admin">
                  Administrador
                </option>

              </select>

            </div>

          </div>

          <!-- Botões -->
          <div class="d-flex flex-wrap gap-2 mt-4">

            <button
              type="submit"
              class="btn btn-primary"
              id="botaoSalvar">

              Cadastrar usuário

            </button>

            <button
              type="button"
              class="btn btn-outline-secondary d-none"
              id="botaoCancelar">

              Cancelar edição

            </button>

          </div>

        </form>

      </div>

    </section>

    <!-- Lista de usuários -->
    <section class="card border-0 shadow-sm">

      <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

          <h5 class="fw-bold mb-0">
            Usuários cadastrados
          </h5>

          <button
            type="button"
            class="btn btn-outline-primary btn-sm"
            id="botaoAtualizar">

            Atualizar lista

          </button>

        </div>

        <div class="table-responsive">

          <table class="table table-hover align-middle">

            <thead>

              <tr>

                <th scope="col">Nome</th>

                <th scope="col">E-mail</th>

                <th scope="col">Perfil</th>

                <th scope="col">Data de cadastro</th>

                <th scope="col">Ações</th>

              </tr>

            </thead>

            <tbody id="listaUsuarios">

              <tr>

                <td
                  colspan="5"
                  class="text-center text-muted py-4">

                  Carregando usuários...

                </td>

              </tr>

            </tbody>

          </table>

        </div>

      </div>

    </section>

  </main>

  <!-- JavaScript do gerenciamento de usuários -->
  <script src="../public/assets/js/usuarios.js" defer></script>

</body>

</html>