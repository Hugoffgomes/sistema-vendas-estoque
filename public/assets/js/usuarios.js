/*
 * Gerenciamento de usuários do StockPro.
 * Responsável por cadastrar, listar, editar e excluir usuários.
 */

// Elementos da página
const formularioUsuario = document.getElementById("formularioUsuario");
const usuarioId = document.getElementById("usuarioId");
const nomeUsuario = document.getElementById("nomeUsuario");
const emailUsuario = document.getElementById("emailUsuario");
const senhaUsuario = document.getElementById("senhaUsuario");
const perfilUsuario = document.getElementById("perfilUsuario");

const listaUsuarios = document.getElementById("listaUsuarios");
const mensagemUsuarios = document.getElementById("mensagemUsuarios");

const tituloFormulario = document.getElementById("tituloFormulario");
const botaoSalvar = document.getElementById("botaoSalvar");
const botaoCancelar = document.getElementById("botaoCancelar");
const botaoAtualizar = document.getElementById("botaoAtualizar");
const ajudaSenha = document.getElementById("ajudaSenha");

// Endereço da API
const enderecoAPI = "../api/usuarios.php";

// Controle de operações
let carregandoUsuarios = false;
let salvandoUsuario = false;
let excluindoUsuario = false;

// Verifica se os elementos principais existem
const elementosObrigatorios = [
  formularioUsuario,
  usuarioId,
  nomeUsuario,
  emailUsuario,
  senhaUsuario,
  perfilUsuario,
  listaUsuarios,
  mensagemUsuarios,
  tituloFormulario,
  botaoSalvar,
  botaoCancelar,
  ajudaSenha,
];

const paginaValida = elementosObrigatorios.every(Boolean);

// Exibe mensagens na página
function mostrarMensagem(texto, tipo = "danger") {
  mensagemUsuarios.textContent = texto;
  mensagemUsuarios.className = `alert alert-${tipo}`;
  mensagemUsuarios.classList.remove("d-none");
}

// Esconde a mensagem
function limparMensagem() {
  mensagemUsuarios.textContent = "";
  mensagemUsuarios.classList.add("d-none");
}

// Mostra uma mensagem dentro da tabela
function mostrarMensagemTabela(texto) {
  listaUsuarios.innerHTML = "";

  const linha = document.createElement("tr");
  const coluna = document.createElement("td");

  coluna.colSpan = 5;
  coluna.textContent = texto;
  coluna.classList.add("text-center");

  linha.appendChild(coluna);
  listaUsuarios.appendChild(linha);
}

// Formata a data de cadastro
function formatarData(data) {
  if (!data) {
    return "-";
  }

  const dataFormatada = new Date(String(data).replace(" ", "T"));

  if (Number.isNaN(dataFormatada.getTime())) {
    return "-";
  }

  return dataFormatada.toLocaleString("pt-BR");
}

// Consulta a API
async function consultarAPI(dados = null) {
  const configuracoes = {
    method: dados ? "POST" : "GET",
    credentials: "same-origin",
    headers: {},
  };

  if (dados) {
    configuracoes.headers["Content-Type"] = "application/json";
    configuracoes.body = JSON.stringify(dados);
  }

  const resposta = await fetch(enderecoAPI, configuracoes);

  const textoResposta = await resposta.text();

  let resultado;

  try {
    resultado = JSON.parse(textoResposta);
  } catch {
    console.error("Resposta recebida da API:", textoResposta);

    throw new Error(
      "A API retornou uma resposta inválida. Verifique o arquivo PHP.",
    );
  }

  if (!resposta.ok || !resultado || resultado.sucesso !== true) {
    throw new Error(
      resultado?.mensagem ||
        resultado?.erro ||
        `Erro na comunicação com a API. Código: ${resposta.status}`,
    );
  }

  return resultado;
}

// Limpa o formulário
function limparFormulario(limparAviso = true) {
  formularioUsuario.reset();

  usuarioId.value = "";

  tituloFormulario.textContent = "Cadastrar usuário";
  botaoSalvar.textContent = "Cadastrar usuário";

  botaoCancelar.classList.add("d-none");

  senhaUsuario.required = true;
  senhaUsuario.placeholder = "Mínimo de 8 caracteres";

  ajudaSenha.textContent = "Informe uma senha para o novo usuário.";

  if (limparAviso) {
    limparMensagem();
  }
}

// Carrega os usuários cadastrados
async function carregarUsuarios() {
  if (carregandoUsuarios) {
    return;
  }

  carregandoUsuarios = true;

  mostrarMensagemTabela("Carregando usuários...");

  try {
    const dados = await consultarAPI();

    if (!Array.isArray(dados.usuarios)) {
      throw new Error("A API não retornou uma lista válida de usuários.");
    }

    mostrarUsuarios(dados.usuarios);
  } catch (erro) {
    console.error("Erro ao carregar usuários:", erro);

    mostrarMensagemTabela("Não foi possível carregar os usuários.");

    mostrarMensagem(erro.message || "Ocorreu um erro ao carregar os usuários.");
  } finally {
    carregandoUsuarios = false;
  }
}

// Exibe os usuários na tabela
function mostrarUsuarios(usuarios) {
  listaUsuarios.innerHTML = "";

  if (usuarios.length === 0) {
    mostrarMensagemTabela("Nenhum usuário cadastrado.");
    return;
  }

  const fragmento = document.createDocumentFragment();

  usuarios.forEach((usuario) => {
    if (!usuario || !usuario.id) {
      return;
    }

    const linha = document.createElement("tr");

    const colunaNome = document.createElement("td");
    colunaNome.textContent = usuario.nome || "-";

    const colunaEmail = document.createElement("td");
    colunaEmail.textContent = usuario.email || "-";

    const colunaPerfil = document.createElement("td");

    const perfil = usuario.perfil === "admin" ? "Administrador" : "Funcionário";

    colunaPerfil.textContent = perfil;

    const colunaData = document.createElement("td");

    colunaData.textContent = formatarData(
      usuario.data_cadastro || usuario.criado_em || usuario.data_criacao,
    );

    const colunaAcoes = document.createElement("td");

    const botaoEditar = document.createElement("button");

    botaoEditar.type = "button";
    botaoEditar.textContent = "Editar";
    botaoEditar.className = "btn btn-warning btn-sm me-2";

    botaoEditar.addEventListener("click", () => {
      editarUsuario(usuario);
    });

    const botaoExcluir = document.createElement("button");

    botaoExcluir.type = "button";
    botaoExcluir.textContent = "Excluir";
    botaoExcluir.className = "btn btn-danger btn-sm";

    botaoExcluir.addEventListener("click", () => {
      excluirUsuario(usuario);
    });

    colunaAcoes.append(botaoEditar, botaoExcluir);

    linha.append(
      colunaNome,
      colunaEmail,
      colunaPerfil,
      colunaData,
      colunaAcoes,
    );

    fragmento.appendChild(linha);
  });

  if (!fragmento.childNodes.length) {
    mostrarMensagemTabela("Nenhum usuário válido encontrado.");
    return;
  }

  listaUsuarios.appendChild(fragmento);
}

// Prepara o formulário para editar um usuário
function editarUsuario(usuario) {
  if (excluindoUsuario) {
    return;
  }

  limparMensagem();

  usuarioId.value = usuario.id;
  nomeUsuario.value = usuario.nome || "";
  emailUsuario.value = usuario.email || "";
  perfilUsuario.value = usuario.perfil || "funcionario";

  senhaUsuario.value = "";
  senhaUsuario.required = false;
  senhaUsuario.placeholder = "Deixe vazio para manter a senha atual.";

  ajudaSenha.textContent = "Preencha somente se desejar alterar a senha.";

  tituloFormulario.textContent = "Editar usuário";
  botaoSalvar.textContent = "Salvar alterações";

  botaoCancelar.classList.remove("d-none");

  formularioUsuario.scrollIntoView({
    behavior: "smooth",
    block: "start",
  });
}

// Cadastra ou atualiza um usuário
async function salvarUsuario(evento) {
  evento.preventDefault();

  if (salvandoUsuario || excluindoUsuario) {
    return;
  }

  const id = usuarioId.value.trim();
  const nome = nomeUsuario.value.trim();
  const email = emailUsuario.value.trim();
  const senha = senhaUsuario.value;
  const perfil = perfilUsuario.value;

  const estaEditando = id !== "";

  if (!nome || !email || !perfil) {
    mostrarMensagem("Preencha todos os campos obrigatórios.", "warning");
    return;
  }

  if (!estaEditando && senha.length < 8) {
    mostrarMensagem("A senha precisa ter pelo menos 8 caracteres.", "warning");
    return;
  }

  if (senha && senha.length < 8) {
    mostrarMensagem(
      "A nova senha precisa ter pelo menos 8 caracteres.",
      "warning",
    );
    return;
  }

  const dados = {
    acao: estaEditando ? "editar" : "cadastrar",
    nome,
    email,
    senha,
    perfil,
  };

  if (estaEditando) {
    dados.id = Number(id);
  }

  salvandoUsuario = true;
  botaoSalvar.disabled = true;

  try {
    const resultado = await consultarAPI(dados);

    mostrarMensagem(
      resultado.mensagem ||
        (estaEditando
          ? "Usuário atualizado com sucesso!"
          : "Usuário cadastrado com sucesso!"),
      "success",
    );

    // Limpa o formulário sem apagar a mensagem de sucesso
    limparFormulario(false);

    await carregarUsuarios();
  } catch (erro) {
    console.error("Erro ao salvar usuário:", erro);

    mostrarMensagem(erro.message || "Não foi possível salvar o usuário.");
  } finally {
    salvandoUsuario = false;
    botaoSalvar.disabled = false;
  }
}

// Exclui um usuário
async function excluirUsuario(usuario) {
  if (excluindoUsuario || salvandoUsuario) {
    return;
  }

  const confirmacao = confirm(
    `Deseja realmente excluir o usuário ${usuario.nome}?`,
  );

  if (!confirmacao) {
    return;
  }

  excluindoUsuario = true;

  if (botaoAtualizar) {
    botaoAtualizar.disabled = true;
  }

  try {
    const resultado = await consultarAPI({
      acao: "excluir",
      id: Number(usuario.id),
    });

    mostrarMensagem(
      resultado.mensagem || "Usuário excluído com sucesso!",
      "success",
    );

    // Se o usuário excluído estava sendo editado, limpa o formulário
    if (usuarioId.value === String(usuario.id)) {
      limparFormulario(false);
    }

    await carregarUsuarios();
  } catch (erro) {
    console.error("Erro ao excluir usuário:", erro);

    mostrarMensagem(erro.message || "Não foi possível excluir o usuário.");
  } finally {
    excluindoUsuario = false;

    if (botaoAtualizar) {
      botaoAtualizar.disabled = false;
    }
  }
}

// Inicializa a página
function iniciarPagina() {
  formularioUsuario.addEventListener("submit", salvarUsuario);

  botaoCancelar.addEventListener("click", () => {
    limparFormulario();
  });

  if (botaoAtualizar) {
    botaoAtualizar.addEventListener("click", () => {
      carregarUsuarios();
    });
  }

  limparFormulario();

  carregarUsuarios();
}

// Verifica se a página está pronta para executar o código
if (paginaValida) {
  iniciarPagina();
} else {
  console.error(
    "StockPro: não foi possível iniciar o gerenciamento de usuários. Verifique os IDs dos elementos HTML.",
  );
}
