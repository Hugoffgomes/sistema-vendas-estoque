
/*
 * Relatórios do StockPro.
 * Responsável por exibir os gráficos de faturamento e vendas.
 */

// =====================================
// 1. Dados recebidos do PHP
// =====================================

const dadosRelatorios = window.dadosRelatorios;

// Meses utilizados nos gráficos.
const meses = [
  "Janeiro",
  "Fevereiro",
  "Março",
  "Abril",
  "Maio",
  "Junho",
  "Julho",
  "Agosto",
  "Setembro",
  "Outubro",
  "Novembro",
  "Dezembro",
];

// Guarda as instâncias dos gráficos.
const graficos = {};

// =====================================
// 2. Funções auxiliares
// =====================================

// Formata os valores no padrão brasileiro.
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

// Prepara os valores recebidos para os gráficos.
function prepararValores(valores, tipo = "moeda") {
  if (!Array.isArray(valores)) {
    return Array(12).fill(0);
  }

  return meses.map((mes, indice) => {
    const valor = Number(valores[indice]);

    if (!Number.isFinite(valor) || valor < 0) {
      return 0;
    }

    // A quantidade de vendas deve ser um número inteiro.
    if (tipo === "quantidade") {
      return Math.floor(valor);
    }

    return valor;
  });
}

// Verifica se os dados enviados pelo PHP são válidos.
function verificarDados() {
  if (
    !dadosRelatorios ||
    typeof dadosRelatorios !== "object" ||
    Array.isArray(dadosRelatorios)
  ) {
    console.error("Não foi possível carregar os dados dos relatórios.");
    return false;
  }

  return true;
}

// =====================================
// 3. Gráfico de faturamento
// =====================================

function criarGraficoFaturamento(valores) {
  const elemento = document.getElementById("graficoFaturamento");

  if (!elemento) {
    console.warn("O elemento do gráfico de faturamento não foi encontrado.");
    return;
  }

  if (elemento.tagName !== "CANVAS") {
    console.warn("O gráfico de faturamento precisa de um elemento canvas.");
    return;
  }

  // Remove o gráfico anterior, caso já exista.
  if (graficos.faturamento) {
    graficos.faturamento.destroy();
  }

  graficos.faturamento = new Chart(elemento, {
    type: "bar",

    data: {
      labels: meses,

      datasets: [
        {
          label: "Faturamento",
          data: valores,
          backgroundColor: "#4f46e5",
          borderRadius: 6,
        },
      ],
    },

    options: {
      responsive: true,
      maintainAspectRatio: false,

      plugins: {
        legend: {
          display: false,
        },

        tooltip: {
          callbacks: {
            label: function (contexto) {
              return formatarMoeda(contexto.raw);
            },
          },
        },
      },

      scales: {
        y: {
          beginAtZero: true,

          ticks: {
            callback: function (valor) {
              return formatarMoeda(valor);
            },
          },
        },
      },
    },
  });
}

// =====================================
// 4. Gráfico de quantidade de vendas
// =====================================

function criarGraficoVendas(valores) {
  const elemento = document.getElementById("graficoVendas");

  if (!elemento) {
    console.warn("O elemento do gráfico de vendas não foi encontrado.");
    return;
  }

  if (elemento.tagName !== "CANVAS") {
    console.warn("O gráfico de vendas precisa de um elemento canvas.");
    return;
  }

  // Remove o gráfico anterior, caso já exista.
  if (graficos.vendas) {
    graficos.vendas.destroy();
  }

  graficos.vendas = new Chart(elemento, {
    type: "line",

    data: {
      labels: meses,

      datasets: [
        {
          label: "Vendas realizadas",
          data: valores,
          borderColor: "#10b981",
          backgroundColor: "rgba(16, 185, 129, 0.15)",
          borderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6,
          fill: true,
          tension: 0.3,
        },
      ],
    },

    options: {
      responsive: true,
      maintainAspectRatio: false,

      plugins: {
        legend: {
          display: false,
        },

        tooltip: {
          callbacks: {
            label: function (contexto) {
              return `${contexto.raw} venda(s)`;
            },
          },
        },
      },

      scales: {
        y: {
          beginAtZero: true,

          ticks: {
            precision: 0,
          },
        },
      },
    },
  });
}

// =====================================
// 5. Carregamento dos gráficos
// =====================================

function carregarGraficos() {
  // Confere se a biblioteca Chart.js foi carregada.
  if (typeof Chart === "undefined") {
    console.error("O Chart.js não foi carregado.");
    return;
  }

  // Confere se o PHP enviou os dados necessários.
  if (!verificarDados()) {
    return;
  }

  // Prepara os valores de cada gráfico.
  const faturamento = prepararValores(
    dadosRelatorios.faturamento,
    "moeda",
  );

  const vendas = prepararValores(
    dadosRelatorios.vendas,
    "quantidade",
  );

  // Cria os gráficos.
  criarGraficoFaturamento(faturamento);
  criarGraficoVendas(vendas);
}

// =====================================
// 6. Inicialização
// =====================================

carregarGraficos();
