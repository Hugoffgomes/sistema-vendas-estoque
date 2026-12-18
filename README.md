# StockPro — Sistema de Vendas e Estoque

O **StockPro** é um sistema web de gerenciamento de vendas, produtos e estoque, desenvolvido como projeto de portfólio para consolidar conhecimentos em desenvolvimento Full Stack.

O sistema permite administrar produtos, clientes, vendas, usuários e movimentações de estoque por meio de uma interface organizada e intuitiva.

## Funcionalidades

### Autenticação e usuários

- Login e autenticação de usuários.
- Controle de acesso por perfil: administrador e funcionário.
- Gerenciamento de usuários.
- Proteção de páginas conforme o perfil de acesso.

### Produtos e estoque

- Cadastro, edição e exclusão de produtos.
- Consulta de produtos cadastrados.
- Controle de quantidades disponíveis.
- Identificação de produtos com estoque baixo.
- Histórico de movimentações de estoque.
- Atualização automática do estoque após as vendas.

### Vendas e clientes

- Cadastro e gerenciamento de clientes.
- Registro de vendas.
- Consulta de vendas realizadas.
- Visualização dos detalhes de cada venda.

### Dashboard e relatórios

- Indicadores gerais do sistema.
- Gráfico de vendas por mês.
- Resumo da situação do estoque.
- Identificação de produtos que precisam de reposição.
- Relatórios de vendas e estoque.

## Tecnologias utilizadas

- **HTML5** — estrutura das páginas.
- **CSS3** — estilização e layout.
- **JavaScript** — interatividade e comunicação com as APIs.
- **PHP 8.3** — processamento e regras de negócio.
- **MySQL 8.4** — armazenamento dos dados.
- **Bootstrap 5.3** — componentes e responsividade.
- **Chart.js** — criação dos gráficos.
- **PDO** — comunicação com o banco de dados.

## Estrutura do projeto

```text
sistema-vendas-estoque/
│
├── api/
│   ├── clientes.php
│   ├── movimentacoes.php
│   ├── produtos.php
│   ├── usuarios.php
│   └── vendas.php
│
├── config/
│   ├── conexao.php
│   ├── proteger.php
│   └── proteger-admin.php
│
├── database/
│   └── sistema.sql
│
├── pages/
│   ├── clientes.php
│   ├── detalhes-venda.php
│   ├── movimentacoes.php
│   ├── produtos.php
│   ├── relatorios.php
│   ├── usuarios.php
│   └── vendas.php
│
├── public/
│   └── assets/
│       ├── css/
│       │   └── style.css
│       │
│       └── js/
│           ├── clientes.js
│           ├── dashboard.js
│           ├── detalhes-venda.js
│           ├── movimentacao.js
│           ├── produtos.js
│           ├── relatorios.js
│           ├── usuarios.js
│           └── vendas.js
│
├── .env.example
├── .gitignore
├── dashboard.php
├── index.php
├── logout.php
└── README.md
```

## Como executar localmente

### 1. Instalar o ambiente

Instale o [Laragon](https://laragon.org/download/).

O projeto também pode ser executado utilizando XAMPP ou outro ambiente compatível com PHP e MySQL, desde que as configurações de conexão sejam ajustadas.

### 2. Configurar o projeto

Coloque a pasta do projeto no diretório:

```text
C:\laragon\www\
```

O caminho final deverá ser:

```text
C:\laragon\www\sistema-vendas-estoque\
```

### 3. Iniciar os serviços

Abra o Laragon e inicie:

- Apache
- MySQL

### 4. Criar o banco de dados

Acesse o phpMyAdmin e crie um banco de dados chamado:

```text
sistema_vendas_estoque
```

### 5. Importar o banco de dados

No phpMyAdmin:

1. Selecione o banco `sistema_vendas_estoque`.
2. Acesse a opção **Importar**.
3. Selecione o arquivo `database/sistema.sql`.
4. Execute a importação.

Esse arquivo contém a estrutura e os dados de demonstração do projeto.

### 6. Configurar as variáveis de ambiente

Na raiz do projeto, copie o arquivo `.env.example` e crie outro arquivo chamado `.env`.

Configure os dados de conexão:

```env
DB_HOST="127.0.0.1"
DB_PORT="3307"
DB_NAME="sistema_vendas_estoque"
DB_USER="root"
DB_PASS=""
```

As configurações acima correspondem ao ambiente local utilizado no desenvolvimento com Laragon.

Caso utilize outra configuração de MySQL, ajuste os valores conforme seu ambiente.

**Importante:** o arquivo `.env` contém configurações locais e não deve ser publicado no GitHub. Utilize o `.env.example` como modelo.

### 7. Acessar o sistema

Com Apache e MySQL em execução, abra o navegador e acesse:

```text
http://localhost/sistema-vendas-estoque/
```

## Banco de dados

O StockPro utiliza MySQL para armazenar as informações do sistema.

Entre as principais tabelas estão:

- `usuarios`
- `produtos`
- `categorias`
- `clientes`
- `vendas`
- `itens_venda`
- `movimentacoes_estoque`

A comunicação entre PHP e MySQL é realizada utilizando PDO.

## Segurança

O projeto utiliza algumas práticas importantes de segurança:

- Senhas armazenadas com hash.
- Verificação de senhas com `password_verify()`.
- Consultas preparadas com PDO.
- Proteção de páginas conforme a autenticação e o perfil do usuário.
- Escape de dados exibidos no HTML com `htmlspecialchars()`.
- Configurações locais armazenadas no arquivo `.env`.

## Objetivo do projeto

O StockPro foi desenvolvido com fins educacionais, como parte dos meus estudos em desenvolvimento Full Stack.

O objetivo é consolidar conhecimentos em HTML, CSS, JavaScript, PHP e MySQL, aplicando conceitos de autenticação, operações CRUD, integração com banco de dados, APIs e organização de código em um projeto prático.

---

**Projeto:** StockPro  
**Categoria:** Sistema web de vendas e estoque  
**Finalidade:** Projeto de portfólio  
**Status:** Funcionalidades principais implementadas e em preparação para publicação no GitHub.
