/*
 * JavaScript das movimentações do StockPro.
 * Responsável pelo registro e histórico de entradas e saídas.
 */

// =====================================
// 1. Elementos da página
// =====================================

const formulario = document.getElementById("formMovimentacao");
const listaMovimentacoes = document.getElementById("listaMovimentacoes");
const mensagem = document.getElementById("mensagemMovimentacao");

const produtoMovimentacao = document.getElementById("produtoMovimentacao");
const tipoMovimentacao = document.getElementById("tipoMovimentacao");

const quantidadeMovimentacao = document.getElementById(
  "quantidadeMovimentacao",
);

const motivoMovimentacao = document.getElementById("motivoMovimentacao");

const botaoRegistrar = formulario?.querySelector('button[type="submit"]');

// Verifica se os elementos necessários existem.
const elementosObrigatorios = [
  formulario,
  listaMovimentacoes,
  mensagem,
  produtoMovimentacao,
  tipoMovimentacao,
  quantidadeMovimentacao,
  motivoMovimentacao,
  botaoRegistrar,
];

if (elementosObrigatorios.some((elemento) => !elemento)) {
  console.error(
    "Não foi possível encontrar todos os elementos da página de movimentações.",
  );
} else {
  // =====================================
  // 2. Exibir mensagens
  // =====================================

  function mostrarMensagem(texto, tipo = "success") {
    mensagem.textContent = texto;

    mensagem.className = `alert alert-${tipo}`;
  }

  function limparMensagem() {
    mensagem.textContent = "";
    mensagem.className = "alert d-none";
  }

  // =====================================
  // 3. Formatar data
  // =====================================

  function formatarData(data) {
    if (!data) {
      return "Data não informada";
    }

    const partes = data.split(" ");

    const dataSeparada = partes[0]?.split("-");

    if (!dataSeparada || dataSeparada.length !== 3) {
      return data;
    }

    const [ano, mes, dia] = dataSeparada;

    const horario = partes[1] || "";

    return `${dia}/${mes}/${ano} ${horario}`;
  }

  // =====================================
  // 4. Criar linha da tabela
  // =====================================

  function criarCelula(texto) {
    const celula = document.createElement("td");

    celula.textContent = texto ?? "";

    return celula;
  }

  function criarLinhaMovimentacao(movimentacao) {
    const linha = document.createElement("tr");

    // Produto
    linha.appendChild(criarCelula(movimentacao.produto_nome));

    // Tipo de movimentação
    const celulaTipo = document.createElement("td");

    const etiquetaTipo = document.createElement("span");

    if (movimentacao.tipo === "entrada") {
      etiquetaTipo.textContent = "Entrada";
      etiquetaTipo.className = "badge text-bg-success";
    } else if (movimentacao.tipo === "saida") {
      etiquetaTipo.textContent = "Saída";
      etiquetaTipo.className = "badge text-bg-danger";
    } else {
      etiquetaTipo.textContent = "Desconhecido";
      etiquetaTipo.className = "badge text-bg-secondary";
    }

    celulaTipo.appendChild(etiquetaTipo);

    linha.appendChild(celulaTipo);

    // Quantidade
    linha.appendChild(criarCelula(movimentacao.quantidade));

    // Motivo
    linha.appendChild(criarCelula(movimentacao.motivo));

    // Data
    linha.appendChild(criarCelula(formatarData(movimentacao.criado_em)));

    return linha;
  }

  // =====================================
  // 5. Carregar histórico
  // =====================================

  async function carregarMovimentacoes() {
    try {
      const resposta = await fetch("../api/movimentacoes.php", {
        method: "GET",
        cache: "no-store",
      });

      const resultado = await resposta.json();

      if (!resposta.ok || resultado.sucesso !== true) {
        throw new Error(
          resultado.mensagem || "Não foi possível carregar as movimentações.",
        );
      }

      if (!Array.isArray(resultado.movimentacoes)) {
        throw new Error("A resposta da API possui um formato inválido.");
      }

      // Limpa o conteúdo anterior da tabela.
      listaMovimentacoes.replaceChildren();

      // Verifica se existem movimentações.
      if (resultado.movimentacoes.length === 0) {
        const linha = document.createElement("tr");

        const celula = document.createElement("td");

        celula.colSpan = 5;
        celula.className = "text-center text-secondary py-4";
        celula.textContent = "Nenhuma movimentação encontrada.";

        linha.appendChild(celula);

        listaMovimentacoes.appendChild(linha);

        return;
      }

      // Cria uma linha para cada movimentação.
      resultado.movimentacoes.forEach((movimentacao) => {
        const linha = criarLinhaMovimentacao(movimentacao);

        listaMovimentacoes.appendChild(linha);
      });
    } catch (erro) {
      console.error("Erro ao carregar movimentações:", erro);

      listaMovimentacoes.replaceChildren();

      const linha = document.createElement("tr");

      const celula = document.createElement("td");

      celula.colSpan = 5;
      celula.className = "text-center text-danger py-4";
      celula.textContent = "Não foi possível carregar o histórico.";

      linha.appendChild(celula);

      listaMovimentacoes.appendChild(linha);

      mostrarMensagem(
        erro.message || "Erro ao consultar o histórico.",
        "danger",
      );
    }
  }

  // =====================================
  // 6. Registrar movimentação
  // =====================================

  formulario.addEventListener("submit", async (evento) => {
    evento.preventDefault();

    limparMensagem();

    const produtoId = Number(produtoMovimentacao.value);

    const tipo = tipoMovimentacao.value;

    const quantidade = Number(quantidadeMovimentacao.value);

    const motivo = motivoMovimentacao.value.trim();

    // Valida os dados antes de enviar.
    if (!Number.isInteger(produtoId) || produtoId <= 0) {
      mostrarMensagem("Selecione um produto válido.", "warning");
      return;
    }

    if (tipo !== "entrada" && tipo !== "saida") {
      mostrarMensagem("Selecione um tipo de movimentação válido.", "warning");
      return;
    }

    if (!Number.isInteger(quantidade) || quantidade <= 0) {
      mostrarMensagem("Informe uma quantidade válida.", "warning");
      return;
    }

    if (!motivo) {
      mostrarMensagem("Informe o motivo da movimentação.", "warning");
      return;
    }

    // Evita envios duplicados.
    botaoRegistrar.disabled = true;
    botaoRegistrar.textContent = "Registrando...";

    try {
      const resposta = await fetch("../api/movimentacoes.php", {
        method: "POST",

        headers: {
          "Content-Type": "application/json",
        },

        body: JSON.stringify({
          produto_id: produtoId,
          tipo: tipo,
          quantidade: quantidade,
          motivo: motivo,
        }),
      });

      const resultado = await resposta.json();

      if (!resposta.ok || resultado.sucesso !== true) {
        throw new Error(
          resultado.mensagem || "Não foi possível registrar a movimentação.",
        );
      }

      // Limpa o formulário após o registro.
      formulario.reset();

      mostrarMensagem(
        resultado.mensagem || "Movimentação registrada com sucesso.",
        "success",
      );

      // Atualiza o histórico.
      await carregarMovimentacoes();
    } catch (erro) {
      console.error("Erro ao registrar movimentação:", erro);

      mostrarMensagem(
        erro.message || "Ocorreu um erro ao registrar a movimentação.",
        "danger",
      );
    } finally {
      botaoRegistrar.disabled = false;
      botaoRegistrar.textContent = "Registrar movimentação";
    }
  });

  // =====================================
  // 7. Inicializar página
  // =====================================

  carregarMovimentacoes();
}
