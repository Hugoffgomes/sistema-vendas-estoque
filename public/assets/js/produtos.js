
/*
 * Gerenciamento de produtos do StockPro.
 * Responsável por conectar o formulário à API PHP.
 */

// =====================================
// 1. Configurações e elementos da página
// =====================================

// Endereço da API de produtos.
const enderecoApiProdutos = "../api/produtos.php";

// Elementos principais.
const formularioProduto = document.getElementById("formularioProduto");
const listaProdutos = document.getElementById("listaProdutos");
const mensagemProdutos = document.getElementById("mensagemProdutos");
const pesquisaProdutos = document.getElementById("pesquisaProdutos");
const categoriaProduto = document.getElementById("categoriaProduto");

// Campos do formulário.
const produtoId = document.getElementById("produtoId");
const nomeProduto = document.getElementById("nomeProduto");
const descricaoProduto = document.getElementById("descricaoProduto");
const precoProduto = document.getElementById("precoProduto");
const quantidadeProduto = document.getElementById("quantidadeProduto");
const estoqueMinimo = document.getElementById("estoqueMinimo");

// Elementos de controle.
const tituloFormulario = document.getElementById("tituloFormulario");
const botaoSalvarProduto = document.getElementById("botaoSalvarProduto");
const botaoCancelarEdicao = document.getElementById("botaoCancelarEdicao");

// Guarda os produtos carregados para facilitar a pesquisa.
let produtosCadastrados = [];

// =====================================
// 2. Verificação dos elementos
// =====================================

const elementosObrigatorios = [
  formularioProduto,
  listaProdutos,
  mensagemProdutos,
  pesquisaProdutos,
  categoriaProduto,
  produtoId,
  nomeProduto,
  descricaoProduto,
  precoProduto,
  quantidadeProduto,
  estoqueMinimo,
  tituloFormulario,
  botaoSalvarProduto,
  botaoCancelarEdicao,
];

const paginaProdutosValida = elementosObrigatorios.every(
  (elemento) => elemento !== null,
);

if (!paginaProdutosValida) {
  console.error(
    "Não foi possível encontrar todos os elementos da página de produtos.",
  );
} else {
  iniciarProdutos();
}

// =====================================
// 3. Funções auxiliares
// =====================================

// Formata um valor como moeda brasileira.
function formatarPreco(valor) {
  const numero = Number(valor);

  if (!Number.isFinite(numero)) {
    return "R$ 0,00";
  }

  return numero.toLocaleString("pt-BR", {
    style: "currency",
    currency: "BRL",
  });
}

// Exibe uma mensagem de sucesso ou erro.
function mostrarMensagem(texto, tipo = "success") {
  mensagemProdutos.textContent = texto;
  mensagemProdutos.className = `alert alert-${tipo}`;
  mensagemProdutos.classList.remove("d-none");
}

// Oculta a mensagem exibida.
function ocultarMensagem() {
  mensagemProdutos.textContent = "";
  mensagemProdutos.classList.add("d-none");
}

// Faz uma requisição e trata as respostas da API.
async function consultarApi(url, opcoes = {}) {
  const resposta = await fetch(url, opcoes);

  let dados;

  try {
    dados = await resposta.json();
  } catch {
    throw new Error("O servidor retornou uma resposta inválida.");
  }

  if (!dados || typeof dados !== "object" || Array.isArray(dados)) {
    throw new Error("Os dados recebidos pelo servidor são inválidos.");
  }

  if (!resposta.ok || dados.sucesso !== true) {
    throw new Error(
      dados.mensagem || "Não foi possível realizar a operação.",
    );
  }

  return dados;
}

// Cria uma célula da tabela usando texto seguro.
function criarCelula(texto) {
  const celula = document.createElement("td");

  celula.textContent = texto ?? "";

  return celula;
}

// Exibe uma mensagem dentro da tabela.
function mostrarMensagemTabela(texto, tipo = "secondary") {
  listaProdutos.replaceChildren();

  const linha = document.createElement("tr");
  const celula = criarCelula(texto);

  celula.colSpan = 6;
  celula.className = `text-center text-${tipo} py-4`;

  linha.appendChild(celula);
  listaProdutos.appendChild(linha);
}

// =====================================
// 4. Carregamento das categorias
// =====================================

async function carregarCategorias() {
  try {
    const dados = await consultarApi(
      `${enderecoApiProdutos}?acao=categorias`,
    );

    if (!Array.isArray(dados.categorias)) {
      throw new Error("A lista de categorias retornada é inválida.");
    }

    categoriaProduto.replaceChildren();

    const opcaoInicial = document.createElement("option");

    opcaoInicial.value = "";
    opcaoInicial.textContent = "Sem categoria";

    categoriaProduto.appendChild(opcaoInicial);

    dados.categorias.forEach((categoria) => {
      if (!categoria || typeof categoria !== "object") {
        return;
      }

      const opcao = document.createElement("option");

      opcao.value = categoria.id;
      opcao.textContent = categoria.nome || "Categoria sem nome";

      categoriaProduto.appendChild(opcao);
    });
  } catch (erro) {
    mostrarMensagem(erro.message, "danger");
  }
}

// =====================================
// 5. Carregamento dos produtos
// =====================================

async function carregarProdutos() {
  mostrarMensagemTabela("Carregando produtos...");

  try {
    const dados = await consultarApi(enderecoApiProdutos);

    if (!Array.isArray(dados.produtos)) {
      throw new Error("A lista de produtos retornada é inválida.");
    }

    produtosCadastrados = dados.produtos.filter(
      (produto) => produto && typeof produto === "object",
    );

    mostrarProdutos(produtosCadastrados);
  } catch (erro) {
    produtosCadastrados = [];

    mostrarMensagemTabela("Não foi possível carregar os produtos.", "danger");

    mostrarMensagem(erro.message, "danger");
  }
}

// =====================================
// 6. Exibição dos produtos
// =====================================

function mostrarProdutos(produtos) {
  listaProdutos.replaceChildren();

  if (!Array.isArray(produtos) || produtos.length === 0) {
    mostrarMensagemTabela("Nenhum produto encontrado.");
    return;
  }

  produtos.forEach((produto) => {
    const linha = document.createElement("tr");

    // Informações principais.
    linha.appendChild(criarCelula(produto.nome || "Sem nome"));

    linha.appendChild(
      criarCelula(produto.categoria_nome || "Sem categoria"),
    );

    linha.appendChild(criarCelula(formatarPreco(produto.preco)));

    linha.appendChild(criarCelula(produto.quantidade ?? 0));

    // Identifica produtos com estoque baixo.
    const celulaEstoque = document.createElement("td");
    const etiquetaEstoque = document.createElement("span");

    const quantidade = Number(produto.quantidade);
    const minimo = Number(produto.estoque_minimo);

    if (
      Number.isFinite(quantidade) &&
      Number.isFinite(minimo) &&
      quantidade <= minimo
    ) {
      etiquetaEstoque.className = "badge text-bg-warning";
      etiquetaEstoque.textContent = "Estoque baixo";
    } else {
      etiquetaEstoque.className = "badge text-bg-success";
      etiquetaEstoque.textContent = "Normal";
    }

    celulaEstoque.appendChild(etiquetaEstoque);
    linha.appendChild(celulaEstoque);

    // Coluna de ações.
    const celulaAcoes = document.createElement("td");

    celulaAcoes.className = "text-end";

    // Botão de edição.
    const botaoEditar = document.createElement("button");

    botaoEditar.type = "button";
    botaoEditar.className = "btn btn-sm btn-outline-primary me-2";
    botaoEditar.textContent = "Editar";

    botaoEditar.addEventListener("click", () => {
      editarProduto(produto);
    });

    // Botão de exclusão.
    const botaoExcluir = document.createElement("button");

    botaoExcluir.type = "button";
    botaoExcluir.className = "btn btn-sm btn-outline-danger";
    botaoExcluir.textContent = "Excluir";

    botaoExcluir.addEventListener("click", () => {
      excluirProduto(produto);
    });

    celulaAcoes.append(botaoEditar, botaoExcluir);
    linha.appendChild(celulaAcoes);

    listaProdutos.appendChild(linha);
  });
}

// =====================================
// 7. Pesquisa de produtos
// =====================================

pesquisaProdutos.addEventListener("input", () => {
  const termo = pesquisaProdutos.value.trim().toLocaleLowerCase("pt-BR");

  const produtosFiltrados = produtosCadastrados.filter((produto) => {
    const nome = String(produto.nome || "").toLocaleLowerCase("pt-BR");

    const categoria = String(produto.categoria_nome || "")
      .toLocaleLowerCase("pt-BR");

    return nome.includes(termo) || categoria.includes(termo);
  });

  mostrarProdutos(produtosFiltrados);
});

// =====================================
// 8. Edição de produtos
// =====================================

function editarProduto(produto) {
  if (!produto || typeof produto !== "object") {
    mostrarMensagem("Não foi possível carregar os dados do produto.", "danger");
    return;
  }

  produtoId.value = produto.id;
  nomeProduto.value = produto.nome || "";
  descricaoProduto.value = produto.descricao || "";

  categoriaProduto.value = produto.categoria_id || "";

  precoProduto.value = Number(produto.preco).toLocaleString("pt-BR", {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });

  quantidadeProduto.value = produto.quantidade ?? 0;
  estoqueMinimo.value = produto.estoque_minimo ?? 5;

  tituloFormulario.textContent = "Editar produto";
  botaoSalvarProduto.textContent = "Atualizar produto";

  botaoCancelarEdicao.classList.remove("d-none");

  ocultarMensagem();

  formularioProduto.scrollIntoView({
    behavior: "smooth",
    block: "start",
  });

  nomeProduto.focus();
}

// =====================================
// 9. Cancelamento da edição
// =====================================

function cancelarEdicao() {
  formularioProduto.reset();

  produtoId.value = "";

  quantidadeProduto.value = 0;
  estoqueMinimo.value = 5;

  tituloFormulario.textContent = "Cadastrar produto";
  botaoSalvarProduto.textContent = "Salvar produto";

  botaoCancelarEdicao.classList.add("d-none");
}

botaoCancelarEdicao.addEventListener("click", cancelarEdicao);

// =====================================
// 10. Cadastro e atualização
// =====================================

formularioProduto.addEventListener("submit", async (evento) => {
  evento.preventDefault();

  // Verifica se o formulário está editando um produto.
  const estavaEditando = Boolean(produtoId.value);

  const dadosProduto = {
    acao: "salvar",
    id: produtoId.value || null,
    nome: nomeProduto.value.trim(),
    descricao: descricaoProduto.value.trim(),
    categoria_id: categoriaProduto.value || null,
    preco: precoProduto.value,
    quantidade: quantidadeProduto.value,
    estoque_minimo: estoqueMinimo.value,
  };

  // Evita envios repetidos.
  botaoSalvarProduto.disabled = true;
  botaoCancelarEdicao.disabled = true;
  botaoSalvarProduto.textContent = "Salvando...";

  try {
    const dados = await consultarApi(enderecoApiProdutos, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(dadosProduto),
    });

    mostrarMensagem(
      dados.mensagem || "Produto salvo com sucesso.",
      "success",
    );

    cancelarEdicao();

    await carregarProdutos();
  } catch (erro) {
    mostrarMensagem(erro.message, "danger");
  } finally {
    botaoSalvarProduto.disabled = false;
    botaoCancelarEdicao.disabled = false;

    // Restaura o texto de acordo com o estado atual do formulário.
    botaoSalvarProduto.textContent = produtoId.value
      ? "Atualizar produto"
      : "Salvar produto";
  }
});

// =====================================
// 11. Exclusão de produtos
// =====================================

async function excluirProduto(produto) {
  if (!produto || !produto.id) {
    mostrarMensagem("Não foi possível identificar o produto.", "danger");
    return;
  }

  const confirmou = window.confirm(
    `Deseja realmente excluir o produto "${produto.nome}"?`,
  );

  if (!confirmou) {
    return;
  }

  try {
    const dados = await consultarApi(enderecoApiProdutos, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        acao: "excluir",
        id: produto.id,
      }),
    });

    mostrarMensagem(
      dados.mensagem || "Produto excluído com sucesso.",
      "success",
    );

    await carregarProdutos();
  } catch (erro) {
    mostrarMensagem(erro.message, "danger");
  }
}

// =====================================
// 12. Inicialização da página
// =====================================

async function iniciarProdutos() {
  await carregarCategorias();
  await carregarProdutos();
}
