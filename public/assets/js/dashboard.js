/*
 * Gráfico de vendas do painel de controle.
 * Os dados são recebidos do PHP, que consulta o banco de dados.
 */

// Procura o elemento HTML onde o gráfico será exibido.
const elementoGrafico = document.getElementById("graficoVendas");

// Confere se o elemento e os dados necessários existem.
if (
  elementoGrafico &&
  typeof dadosDoGrafico !== "undefined" &&
  Array.isArray(dadosDoGrafico.meses) &&
  Array.isArray(dadosDoGrafico.valores) &&
  dadosDoGrafico.meses.length === dadosDoGrafico.valores.length
) {
  // Cria o gráfico de vendas por mês.
  new Chart(elementoGrafico, {
    type: "line",

    data: {
      // Nomes dos meses enviados pelo PHP.
      labels: dadosDoGrafico.meses,

      datasets: [
        {
          label: "Vendas (R$)",

          // Valores reais registrados no banco de dados.
          data: dadosDoGrafico.valores,

          borderColor: "#4f46e5",
          backgroundColor: "rgba(79, 70, 229, 0.10)",

          borderWidth: 3,
          pointRadius: 4,
          pointHoverRadius: 6,

          // Preenche suavemente a área abaixo da linha.
          fill: true,

          // Deixa a linha do gráfico mais suave.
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
            // Mostra os valores no formato de reais.
            label: function (contexto) {
              const valor = contexto.parsed.y;

              return (
                "Vendas: " +
                valor.toLocaleString("pt-BR", {
                  style: "currency",
                  currency: "BRL",
                })
              );
            },
          },
        },
      },

      scales: {
        y: {
          beginAtZero: true,

          ticks: {
            // Formata os valores do eixo vertical.
            callback: function (valor) {
              return valor.toLocaleString("pt-BR", {
                style: "currency",
                currency: "BRL",
                maximumFractionDigits: 0,
              });
            },
          },

          grid: {
            color: "#eef2f7",
          },
        },

        x: {
          grid: {
            display: false,
          },
        },
      },
    },
  });
}
