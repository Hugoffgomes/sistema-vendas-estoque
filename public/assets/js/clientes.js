/*
 * JavaScript dos clientes do StockPro.
 * Responsável pelo cadastro, edição, exclusão e pesquisa.
 */

// 1. Elementos da página
const formulario = document.getElementById("formularioCliente");
const clienteId = document.getElementById("clienteId");
const nome = document.getElementById("nome");
const email = document.getElementById("email");
const telefone = document.getElementById("telefone");
const listaClientes = document.getElementById("listaClientes");
const pesquisa = document.getElementById("pesquisa");
const mensagem = document.getElementById("mensagem");
const botaoSalvar = document.getElementById("botaoSalvar");
const botaoCancelar = document.getElementById("botaoCancelar");

// 2. Variáveis do sistema
let clientes = [];

// 3. Mostrar mensagens na tela
function mostrarMensagem(texto, tipo) {
  mensagem.textContent = texto;
  mensagem.className = `alert alert-${tipo} mt-3`;
}

// 4. Buscar clientes na API
async function buscarClientes() {
  try {
    const resposta = await fetch("../api/clientes.php");

    const dados = await resposta.json();

    if (!resposta.ok || !Array.isArray(dados)) {
      throw new Error(dados.erro || "Não foi possível carregar os clientes.");
    }

    clientes = dados;

    // Mantém a pesquisa atual depois de atualizar a lista.
    filtrarClientes();
  } catch (erro) {
    listaClientes.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger">
                    Não foi possível carregar os clientes.
                </td>
            </tr>
        `;

    mostrarMensagem(erro.message, "danger");

    console.error("Erro ao buscar clientes:", erro);
  }
}

// 5. Listar clientes na tabela
function listarClientes(lista) {
  listaClientes.innerHTML = "";

  if (lista.length === 0) {
    listaClientes.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-secondary">
                    Nenhum cliente encontrado.
                </td>
            </tr>
        `;

    return;
  }

  lista.forEach((cliente) => {
    const linha = document.createElement("tr");

    const colunaId = document.createElement("td");
    colunaId.textContent = cliente.id;

    const colunaNome = document.createElement("td");
    colunaNome.textContent = cliente.nome;

    const colunaEmail = document.createElement("td");
    colunaEmail.textContent = cliente.email || "-";

    const colunaTelefone = document.createElement("td");
    colunaTelefone.textContent = cliente.telefone || "-";

    const colunaAcoes = document.createElement("td");

    // Botão editar.
    const botaoEditar = document.createElement("button");

    botaoEditar.type = "button";
    botaoEditar.textContent = "Editar";
    botaoEditar.className = "btn btn-warning btn-sm me-2";

    botaoEditar.addEventListener("click", function () {
      editarCliente(cliente.id);
    });

    // Botão excluir.
    const botaoExcluir = document.createElement("button");

    botaoExcluir.type = "button";
    botaoExcluir.textContent = "Excluir";
    botaoExcluir.className = "btn btn-danger btn-sm";

    botaoExcluir.addEventListener("click", function () {
      excluirCliente(cliente.id);
    });

    colunaAcoes.append(botaoEditar, botaoExcluir);

    linha.append(
      colunaId,
      colunaNome,
      colunaEmail,
      colunaTelefone,
      colunaAcoes,
    );

    listaClientes.appendChild(linha);
  });
}

// 6. Salvar ou atualizar cliente
formulario.addEventListener("submit", async function (evento) {
  evento.preventDefault();

  if (!formulario.reportValidity()) {
    return;
  }

  const dados = {
    acao: "salvar",
    id: clienteId.value || null,
    nome: nome.value.trim(),
    email: email.value.trim(),
    telefone: telefone.value.trim(),
  };

  if (dados.nome === "") {
    mostrarMensagem("Informe o nome do cliente.", "danger");
    return;
  }

  const textoOriginal = botaoSalvar.textContent;

  botaoSalvar.disabled = true;
  botaoSalvar.textContent = "Salvando...";

  try {
    const resposta = await fetch("../api/clientes.php", {
      method: "POST",

      headers: {
        "Content-Type": "application/json",
      },

      body: JSON.stringify(dados),
    });

    const resultado = await resposta.json();

    if (!resposta.ok || resultado.erro) {
      throw new Error(resultado.erro || "Não foi possível salvar o cliente.");
    }

    mostrarMensagem(resultado.mensagem, "success");

    formulario.reset();

    cancelarEdicao();

    await buscarClientes();
  } catch (erro) {
    mostrarMensagem(erro.message, "danger");

    console.error("Erro ao salvar cliente:", erro);
  } finally {
    botaoSalvar.disabled = false;
    botaoSalvar.textContent = textoOriginal;
  }
});

// 7. Preparar os campos para edição
function editarCliente(id) {
  const cliente = clientes.find(function (cliente) {
    return Number(cliente.id) === Number(id);
  });

  if (!cliente) {
    return;
  }

  clienteId.value = cliente.id;
  nome.value = cliente.nome;
  email.value = cliente.email || "";
  telefone.value = cliente.telefone || "";

  botaoSalvar.textContent = "Atualizar cliente";
  botaoCancelar.hidden = false;

  window.scrollTo({
    top: 0,
    behavior: "smooth",
  });
}

// 8. Cancelar edição
function cancelarEdicao() {
  clienteId.value = "";

  botaoSalvar.textContent = "Salvar cliente";
  botaoCancelar.hidden = true;
}

botaoCancelar.addEventListener("click", function () {
  formulario.reset();

  cancelarEdicao();
});

// 9. Excluir cliente
async function excluirCliente(id) {
  const confirmar = confirm("Deseja realmente excluir este cliente?");

  if (!confirmar) {
    return;
  }

  try {
    const resposta = await fetch("../api/clientes.php", {
      method: "POST",

      headers: {
        "Content-Type": "application/json",
      },

      body: JSON.stringify({
        acao: "excluir",
        id: id,
      }),
    });

    const resultado = await resposta.json();

    if (!resposta.ok || resultado.erro) {
      throw new Error(resultado.erro || "Não foi possível excluir o cliente.");
    }

    mostrarMensagem(resultado.mensagem, "success");

    await buscarClientes();
  } catch (erro) {
    mostrarMensagem(erro.message, "danger");

    console.error("Erro ao excluir cliente:", erro);
  }
}

// 10. Filtrar clientes
function filtrarClientes() {
  const termo = pesquisa.value.trim().toLowerCase();

  const clientesFiltrados = clientes.filter(function (cliente) {
    return (
      cliente.nome.toLowerCase().includes(termo) ||
      (cliente.email || "").toLowerCase().includes(termo)
    );
  });

  listarClientes(clientesFiltrados);
}

// Pesquisa enquanto o usuário digita.
pesquisa.addEventListener("input", filtrarClientes);

// 11. Carregar clientes ao abrir a página.
buscarClientes();
