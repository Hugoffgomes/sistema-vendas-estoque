
/*
 * Detalhes da venda do StockPro.
 * Responsável por buscar e exibir as informações de uma venda.
 */

// =====================================
// 1. Elementos da página
// =====================================

const mensagemDetalhes = document.getElementById("mensagemDetalhes");

const numeroVenda = document.getElementById("numeroVenda");
const nomeCliente = document.getElementById("nomeCliente");
const nomeResponsavel = document.getElementById("nomeResponsavel");
const dataVenda = document.getElementById("dataVenda");
const statusVenda = document.getElementById("statusVenda");
const totalVenda = document.getElementById("totalVenda");

const listaProdutosVenda = document.getElementById("listaProdutosVenda");

// Verifica se todos os elementos necessários existem.
const elementosObrigatorios = [
  mensagemDetalhes,
  numeroVenda,
  nomeCliente,
  nomeResponsavel,
  dataVenda,
  statusVenda,
  totalVenda,
  listaProdutosVenda,
];

if (elementosObrigatorios.some((elemento) => !elemento)) {
  console.error(
    "Não foi possível encontrar todos os elementos da página de detalhes.",
  );
} else {
  carregarDetalhesVenda();
}

// =====================================
// 2. Funções auxiliares
// =====================================

// Formata valores para reais.
function formatarMoeda(valor) {
  const numero = Number(valor);

  if (!Number.isFinite(numero)) {
    return "R$ 0,00";
  }

  return numero.toLocaleString("pt-BR", {
    style: "currency",
    currency: "BRL",
  });
}

// Exibe uma mensagem na página.
function mostrarMensagem(texto, tipo = "danger") {
  mensagemDetalhes.textContent = texto;
  mensagemDetalhes.className = `alert alert-${tipo}`;
  mensagemDetalhes.classList.remove("d-none");
}

// Oculta a mensagem da página.
function ocultarMensagem() {
  mensagemDetalhes.textContent = "";
  mensagemDetalhes.classList.add("d-none");
}

// Formata a data da venda.
function formatarData(data) {
  if (!data) {
    return "Data não disponível";
  }

  // Converte a data do banco para um formato reconhecido pelo JavaScript.
  const dataFormatada = new Date(String(data).replace(" ", "T"));

  if (Number.isNaN(dataFormatada.getTime())) {
    return "Data não disponível";
  }

  return dataFormatada.toLocaleString("pt-BR");
}

// Exibe uma mensagem dentro da tabela.
function mostrarMensagemTabela(texto) {
  listaProdutosVenda.innerHTML = "";

  const linha = document.createElement("tr");
  const coluna = document.createElement("td");

  coluna.colSpan = 4;
  coluna.className = "text-center py-4";
  coluna.textContent = texto;

  linha.appendChild(coluna);
  listaProdutosVenda.appendChild(linha);
}

// =====================================
// 3. Exibição dos produtos vendidos
// =====================================

function mostrarProdutos(itens) {
  listaProdutosVenda.innerHTML = "";

  if (!Array.isArray(itens) || itens.length === 0) {
    mostrarMensagemTabela("Nenhum produto encontrado nesta venda.");
    return;
  }

  itens.forEach((item) => {
    // Ignora registros inválidos.
    if (!item || typeof item !== "object") {
      return;
    }

    const linha = document.createElement("tr");

    const colunaProduto = document.createElement("td");
    const colunaPreco = document.createElement("td");
    const colunaQuantidade = document.createElement("td");
    const colunaSubtotal = document.createElement("td");

    colunaProduto.textContent =
      item.produto_nome || "Produto não identificado";

    colunaPreco.textContent = formatarMoeda(item.preco_unitario);

    colunaQuantidade.textContent = item.quantidade ?? "-";

    colunaSubtotal.textContent = formatarMoeda(item.subtotal);

    linha.append(
      colunaProduto,
      colunaPreco,
      colunaQuantidade,
      colunaSubtotal,
    );

    listaProdutosVenda.appendChild(linha);
  });

  // Informa quando não existem itens válidos para exibir.
  if (listaProdutosVenda.children.length === 0) {
    mostrarMensagemTabela("Nenhum produto válido encontrado nesta venda.");
  }
}

// =====================================
// 4. Exibição do status da venda
// =====================================

function mostrarStatus(status) {
  statusVenda.className = "badge";

  if (status === "finalizada") {
    statusVenda.textContent = "Finalizada";
    statusVenda.classList.add("bg-success");
    return;
  }

  if (status === "cancelada") {
    statusVenda.textContent = "Cancelada";
    statusVenda.classList.add("bg-danger");
    return;
  }

  statusVenda.textContent = "Status desconhecido";
  statusVenda.classList.add("bg-secondary");
}

// =====================================
// 5. Carregamento dos detalhes da venda
// =====================================

async function carregarDetalhesVenda() {
  const parametros = new URLSearchParams(window.location.search);
  const vendaId = parametros.get("id");

  // Verifica se o ID da venda é válido.
  if (!vendaId || !/^[1-9]\d*$/.test(vendaId)) {
    mostrarMensagem("Número da venda inválido.");

    numeroVenda.textContent = "Não disponível";
    mostrarMensagemTabela("Não foi possível identificar a venda.");

    return;
  }

  try {
    // Consulta os detalhes da venda na API.
    const resposta = await fetch(
      `../api/vendas.php?acao=detalhes&id=${encodeURIComponent(vendaId)}`,
    );

    // Converte a resposta para JSON.
    let dados;

    try {
      dados = await resposta.json();
    } catch {
      throw new Error("A API retornou uma resposta inválida.");
    }

    // Verifica se a resposta possui o formato esperado.
    if (!dados || typeof dados !== "object" || Array.isArray(dados)) {
      throw new Error("Os dados recebidos pela API são inválidos.");
    }

    // Verifica se a requisição foi concluída corretamente.
    if (!resposta.ok || !dados.sucesso) {
      throw new Error(
        dados.mensagem || "Não foi possível carregar os detalhes da venda.",
      );
    }

    // Confere se a venda e os produtos foram retornados.
    if (
      !dados.venda ||
      typeof dados.venda !== "object" ||
      !Array.isArray(dados.itens)
    ) {
      throw new Error("A resposta da API está incompleta.");
    }

    const venda = dados.venda;

    // Preenche as informações gerais da venda.
    numeroVenda.textContent = `#${venda.id}`;

    nomeCliente.textContent =
      venda.cliente_nome || "Venda sem cliente identificado";

    nomeResponsavel.textContent =
      venda.usuario_nome || "Não identificado";

    dataVenda.textContent = formatarData(venda.criado_em);

    totalVenda.textContent = formatarMoeda(venda.total);

    // Exibe o status da venda.
    mostrarStatus(venda.status);

    // Exibe os produtos vendidos.
    mostrarProdutos(dados.itens);

    // Oculta mensagens anteriores caso o carregamento tenha sido concluído.
    ocultarMensagem();
  } catch (erro) {
    console.error("Erro ao carregar detalhes da venda:", erro);

    mostrarMensagem(
      erro.message || "Ocorreu um erro ao carregar os detalhes da venda.",
    );

    numeroVenda.textContent = "Não disponível";
    nomeCliente.textContent = "Não disponível";
    nomeResponsavel.textContent = "Não disponível";
    dataVenda.textContent = "Não disponível";
    totalVenda.textContent = "Não disponível";

    statusVenda.textContent = "Indisponível";
    statusVenda.className = "badge bg-secondary";

    mostrarMensagemTabela("Não foi possível carregar os produtos.");
  }
}
