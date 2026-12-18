
/*
 * JavaScript de vendas do StockPro.
 * Controla o cadastro e o histórico das vendas.
 */

// =====================================
// 1. Elementos da página
// =====================================

const formularioVenda = document.getElementById("formularioVenda");
const clienteVenda = document.getElementById("clienteVenda");
const produtoVenda = document.getElementById("produtoVenda");
const quantidadeVenda = document.getElementById("quantidadeVenda");

const botaoAdicionarProduto = document.getElementById("botaoAdicionarProduto");
const botaoFinalizarVenda = document.getElementById("botaoFinalizarVenda");

const listaItensVenda = document.getElementById("listaItensVenda");
const listaVendas = document.getElementById("listaVendas");

const totalVenda = document.getElementById("totalVenda");
const mensagemVendas = document.getElementById("mensagemVendas");

// Confere se todos os elementos necessários existem.
const elementosObrigatorios = [
    formularioVenda,
    clienteVenda,
    produtoVenda,
    quantidadeVenda,
    botaoAdicionarProduto,
    botaoFinalizarVenda,
    listaItensVenda,
    listaVendas,
    totalVenda,
    mensagemVendas
];

const paginaValida = elementosObrigatorios.every(Boolean);

// =====================================
// 2. Dados da venda
// =====================================

let produtosDisponiveis = [];
let itensVenda = [];
let vendaEmAndamento = false;

// =====================================
// 3. Mostrar mensagens
// =====================================

function mostrarMensagem(texto, tipo = "success") {
    if (!mensagemVendas) {
        console.error(texto);
        return;
    }

    mensagemVendas.textContent = texto;
    mensagemVendas.className = `alert alert-${tipo}`;
}

function ocultarMensagem() {
    if (mensagemVendas) {
        mensagemVendas.classList.add("d-none");
    }
}

// =====================================
// 4. Formatar valores em reais
// =====================================

// Formata valores recebidos da API.
function formatarMoeda(valor) {
    const numero = Number(valor);

    if (!Number.isFinite(numero)) {
        return "R$ 0,00";
    }

    return numero.toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });
}

// Formata valores que já estão em centavos.
function formatarCentavos(centavos) {
    if (!Number.isSafeInteger(centavos)) {
        return "R$ 0,00";
    }

    return (centavos / 100).toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });
}

// =====================================
// 5. Comunicação com a API
// =====================================

async function consultarAPI(url, configuracoes = {}) {
    const resposta = await fetch(url, configuracoes);

    let dados;

    try {
        dados = await resposta.json();
    } catch {
        throw new Error("A resposta do servidor não é válida.");
    }

    // Confere se a resposta possui um formato esperado.
    if (
        dados === null ||
        typeof dados !== "object" ||
        Array.isArray(dados)
    ) {
        throw new Error("Os dados recebidos do servidor são inválidos.");
    }

    if (!resposta.ok || dados.sucesso === false) {
        throw new Error(
            dados.mensagem || "Não foi possível concluir a operação."
        );
    }

    return dados;
}

// =====================================
// 6. Carregar clientes e produtos
// =====================================

async function carregarOpcoes() {
    const dados = await consultarAPI("../api/vendas.php?acao=opcoes");

    if (
        !Array.isArray(dados.clientes) ||
        !Array.isArray(dados.produtos)
    ) {
        throw new Error("Os dados recebidos da API são inválidos.");
    }

    produtosDisponiveis = dados.produtos;

    // Limpa as opções anteriores.
    clienteVenda.innerHTML = "";
    produtoVenda.innerHTML = "";

    // Opção padrão de cliente.
    const opcaoCliente = document.createElement("option");

    opcaoCliente.value = "";
    opcaoCliente.textContent = "Venda sem cliente identificado";

    clienteVenda.appendChild(opcaoCliente);

    // Opção padrão de produto.
    const opcaoProduto = document.createElement("option");

    opcaoProduto.value = "";
    opcaoProduto.textContent = "Selecione um produto";

    produtoVenda.appendChild(opcaoProduto);

    // Preenche os clientes.
    dados.clientes.forEach((cliente) => {
        if (!cliente || cliente.id == null) {
            return;
        }

        const opcao = document.createElement("option");

        opcao.value = cliente.id;
        opcao.textContent = cliente.nome || "Cliente sem nome";

        clienteVenda.appendChild(opcao);
    });

    // Preenche os produtos disponíveis.
    dados.produtos.forEach((produto) => {
        if (!produto || produto.id == null) {
            return;
        }

        const opcao = document.createElement("option");

        opcao.value = produto.id;

        opcao.textContent =
            `${produto.nome || "Produto sem nome"} - ` +
            `${formatarMoeda(produto.preco)} ` +
            `(Estoque: ${produto.quantidade})`;

        produtoVenda.appendChild(opcao);
    });
}

// =====================================
// 7. Adicionar produto à venda
// =====================================

function adicionarProduto() {
    if (vendaEmAndamento) {
        return;
    }

    const produtoId = Number(produtoVenda.value);
    const quantidade = Number(quantidadeVenda.value);

    if (!Number.isSafeInteger(produtoId) || produtoId <= 0) {
        mostrarMensagem("Selecione um produto válido.", "warning");
        return;
    }

    if (!Number.isSafeInteger(quantidade) || quantidade < 1) {
        mostrarMensagem("Informe uma quantidade válida.", "warning");
        return;
    }

    const produto = produtosDisponiveis.find(
        (item) => Number(item.id) === produtoId
    );

    if (!produto) {
        mostrarMensagem("Produto não encontrado.", "danger");
        return;
    }

    const estoqueDisponivel = Number(produto.quantidade);

    if (
        !Number.isSafeInteger(estoqueDisponivel) ||
        estoqueDisponivel < 0
    ) {
        mostrarMensagem("O estoque informado é inválido.", "danger");
        return;
    }

    const itemExistente = itensVenda.find(
        (item) => item.produto_id === produtoId
    );

    const quantidadeAtual = itemExistente
        ? itemExistente.quantidade
        : 0;

    const novaQuantidade = quantidadeAtual + quantidade;

    if (
        !Number.isSafeInteger(novaQuantidade) ||
        novaQuantidade > estoqueDisponivel
    ) {
        mostrarMensagem(
            `Estoque insuficiente. Disponível: ${estoqueDisponivel}.`,
            "warning"
        );

        return;
    }

    // Converte o preço para centavos.
    const preco = Number(produto.preco);
    const precoCentavos = Math.round(preco * 100);

    if (
        !Number.isFinite(preco) ||
        !Number.isSafeInteger(precoCentavos) ||
        precoCentavos <= 0
    ) {
        mostrarMensagem("O preço do produto é inválido.", "danger");
        return;
    }

    if (itemExistente) {
        itemExistente.quantidade = novaQuantidade;
    } else {
        itensVenda.push({
            produto_id: produtoId,
            nome: produto.nome || "Produto sem nome",
            precoCentavos: precoCentavos,
            quantidade: quantidade
        });
    }

    produtoVenda.value = "";
    quantidadeVenda.value = 1;

    atualizarTabelaVenda();
    ocultarMensagem();
}

// =====================================
// 8. Atualizar tabela e total
// =====================================

function atualizarTabelaVenda() {
    // Se não houver produtos, apresenta uma mensagem.
    if (itensVenda.length === 0) {
        listaItensVenda.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-secondary py-4">
                    Nenhum produto adicionado.
                </td>
            </tr>
        `;

        totalVenda.textContent = formatarCentavos(0);

        return;
    }

    let totalCentavos = 0;

    const itensCalculados = [];

    // Primeiro valida todos os valores antes de montar a tabela.
    for (const item of itensVenda) {
        if (
            !Number.isSafeInteger(item.precoCentavos) ||
            item.precoCentavos <= 0 ||
            !Number.isSafeInteger(item.quantidade) ||
            item.quantidade <= 0
        ) {
            mostrarMensagem("Existem valores inválidos na venda.", "danger");
            return;
        }

        const subtotalCentavos =
            item.precoCentavos * item.quantidade;

        if (!Number.isSafeInteger(subtotalCentavos)) {
            mostrarMensagem(
                "O valor total do produto ultrapassa o limite permitido.",
                "danger"
            );

            return;
        }

        totalCentavos += subtotalCentavos;

        if (!Number.isSafeInteger(totalCentavos)) {
            mostrarMensagem(
                "O total da venda ultrapassa o limite permitido.",
                "danger"
            );

            return;
        }

        itensCalculados.push({
            item,
            subtotalCentavos
        });
    }

    // Cria as linhas da tabela.
    const fragmento = document.createDocumentFragment();

    itensCalculados.forEach(({ item, subtotalCentavos }, indice) => {
        const linha = document.createElement("tr");

        const colunaNome = document.createElement("td");
        colunaNome.textContent = item.nome;

        const colunaPreco = document.createElement("td");
        colunaPreco.textContent = formatarCentavos(item.precoCentavos);

        const colunaQuantidade = document.createElement("td");
        colunaQuantidade.textContent = item.quantidade;

        const colunaSubtotal = document.createElement("td");
        colunaSubtotal.textContent = formatarCentavos(subtotalCentavos);

        const colunaAcao = document.createElement("td");
        colunaAcao.className = "text-end";

        const botaoRemover = document.createElement("button");

        botaoRemover.type = "button";
        botaoRemover.className = "btn btn-sm btn-outline-danger";
        botaoRemover.textContent = "Remover";

        botaoRemover.addEventListener("click", () => {
            if (vendaEmAndamento) {
                return;
            }

            itensVenda.splice(indice, 1);

            atualizarTabelaVenda();
            ocultarMensagem();
        });

        colunaAcao.appendChild(botaoRemover);

        linha.append(
            colunaNome,
            colunaPreco,
            colunaQuantidade,
            colunaSubtotal,
            colunaAcao
        );

        fragmento.appendChild(linha);
    });

    // Atualiza a tabela somente depois de validar os cálculos.
    listaItensVenda.innerHTML = "";
    listaItensVenda.appendChild(fragmento);

    totalVenda.textContent = formatarCentavos(totalCentavos);
}

// =====================================
// 9. Finalizar venda
// =====================================

function bloquearFormulario(bloquear) {
    botaoFinalizarVenda.disabled = bloquear;
    botaoAdicionarProduto.disabled = bloquear;
    clienteVenda.disabled = bloquear;
    produtoVenda.disabled = bloquear;
    quantidadeVenda.disabled = bloquear;
}

async function finalizarVenda(evento) {
    evento.preventDefault();

    if (vendaEmAndamento) {
        return;
    }

    if (itensVenda.length === 0) {
        mostrarMensagem(
            "Adicione pelo menos um produto à venda.",
            "warning"
        );

        return;
    }

    const confirmar = window.confirm(
        "Deseja realmente finalizar esta venda?"
    );

    if (!confirmar) {
        return;
    }

    vendaEmAndamento = true;
    bloquearFormulario(true);

    try {
        const dados = await consultarAPI("../api/vendas.php", {
            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                acao: "finalizar",

                cliente_id: clienteVenda.value,

                itens: itensVenda.map((item) => ({
                    produto_id: item.produto_id,
                    quantidade: item.quantidade
                }))
            })
        });

        // A venda foi confirmada pelo servidor.
        mostrarMensagem(
            `${dados.mensagem || "Venda finalizada com sucesso."} ` +
            `Número: ${dados.venda_id}. ` +
            `Total: ${formatarMoeda(dados.total)}`,
            "success"
        );

        // Limpa os produtos da venda finalizada.
        itensVenda = [];

        atualizarTabelaVenda();

        clienteVenda.value = "";

        // Atualiza os produtos e clientes.
        try {
            await carregarOpcoes();
        } catch (erro) {
            console.error("Erro ao atualizar produtos e clientes:", erro);
        }

        // Atualiza o histórico sem desfazer a venda confirmada.
        try {
            await carregarHistorico();
        } catch (erro) {
            console.error("Erro ao atualizar histórico:", erro);
        }

    } catch (erro) {
        mostrarMensagem(
            erro.message || "Não foi possível finalizar a venda.",
            "danger"
        );

    } finally {
        vendaEmAndamento = false;
        bloquearFormulario(false);
    }
}

// =====================================
// 10. Formatar data
// =====================================

function formatarData(dataOriginal) {
    if (!dataOriginal) {
        return "Data não disponível";
    }

    const data = new Date(
        String(dataOriginal).replace(" ", "T")
    );

    if (Number.isNaN(data.getTime())) {
        return "Data não disponível";
    }

    return data.toLocaleString("pt-BR");
}

// =====================================
// 11. Carregar histórico de vendas
// =====================================

async function carregarHistorico() {
    const dados = await consultarAPI("../api/vendas.php");

    if (!Array.isArray(dados.vendas)) {
        throw new Error("O histórico recebido é inválido.");
    }

    if (dados.vendas.length === 0) {
        listaVendas.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    Nenhuma venda registrada.
                </td>
            </tr>
        `;

        return;
    }

    const fragmento = document.createDocumentFragment();

    dados.vendas.forEach((venda) => {
        if (!venda || typeof venda !== "object") {
            return;
        }

        const linha = document.createElement("tr");

        const numero = document.createElement("td");
        numero.textContent = venda.id ?? "-";

        const cliente = document.createElement("td");
        cliente.textContent = venda.cliente_nome || "Venda sem cliente";

        const responsavel = document.createElement("td");
        responsavel.textContent = venda.usuario_nome || "Não identificado";

        const data = document.createElement("td");
        data.textContent = formatarData(venda.criado_em);

        const total = document.createElement("td");
        total.textContent = formatarMoeda(venda.total);

        const status = document.createElement("td");
        const etiqueta = document.createElement("span");

        const situacao = String(venda.status || "").toLowerCase();

        if (situacao === "finalizada") {
            etiqueta.className = "badge bg-success";
            etiqueta.textContent = "Finalizada";

        } else if (situacao === "cancelada") {
            etiqueta.className = "badge bg-danger";
            etiqueta.textContent = "Cancelada";

        } else {
            etiqueta.className = "badge bg-secondary";
            etiqueta.textContent = venda.status || "Não identificada";
        }

        status.appendChild(etiqueta);

        // Cria a coluna de ações.
        const colunaAcoes = document.createElement("td");

        const botaoDetalhes = document.createElement("a");

        botaoDetalhes.href =
            `detalhes-venda.php?id=${encodeURIComponent(venda.id)}`;

        botaoDetalhes.className = "btn btn-sm btn-outline-primary";
        botaoDetalhes.textContent = "Ver detalhes";

        colunaAcoes.appendChild(botaoDetalhes);

        linha.append(
            numero,
            cliente,
            responsavel,
            data,
            total,
            status,
            colunaAcoes
        );

        fragmento.appendChild(linha);
    });

    listaVendas.innerHTML = "";
    listaVendas.appendChild(fragmento);
}

// =====================================
// 12. Eventos
// =====================================

function configurarEventos() {
    botaoAdicionarProduto.addEventListener("click", adicionarProduto);

    formularioVenda.addEventListener("submit", finalizarVenda);
}

// =====================================
// 13. Inicialização
// =====================================

async function iniciarPagina() {
    atualizarTabelaVenda();
    configurarEventos();

    try {
        await carregarOpcoes();

    } catch (erro) {
        mostrarMensagem(erro.message, "danger");
    }

    try {
        await carregarHistorico();

    } catch (erro) {
        listaVendas.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-danger py-4">
                    Não foi possível carregar o histórico.
                </td>
            </tr>
        `;

        console.error("Erro ao carregar histórico:", erro);
    }
}

// Inicia o sistema somente se os elementos necessários existirem.
if (paginaValida) {
    iniciarPagina();

} else {
    console.error(
        "Não foi possível iniciar a página de vendas. " +
        "Verifique os IDs dos elementos HTML."
    );
}
