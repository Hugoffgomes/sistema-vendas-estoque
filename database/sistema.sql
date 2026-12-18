-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Dec 10, 2026 at 01:06 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistema_vendas_estoque`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id` int NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'Eletrônicos'),
(2, 'Informática'),
(3, 'Acessórios'),
(4, 'Escritório'),
(5, 'Periféricos'),
(6, 'Outros'),
(7, 'Celulares'),
(8, 'Áudio e Vídeo'),
(9, 'Armazenamento'),
(10, 'Componentes'),
(11, 'Cabos e Adaptadores'),
(12, 'Impressoras'),
(13, 'Móveis'),
(14, 'Papelaria'),
(15, 'Redes'),
(16, 'Equipamentos');

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `id` int NOT NULL,
  `nome` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telefone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`id`, `nome`, `email`, `telefone`, `criado_em`) VALUES
(1, 'André Luiz Martins', 'andre.martins@email.com', '(83) 99123-4567', '2026-10-31 22:27:04'),
(2, 'Beatriz Fernandes', 'beatriz.fernandes@email.com', '(83) 99234-5678', '2026-10-31 22:28:48'),
(3, 'Ricardo Almeida', 'ricardo.almeida@email.com', '(83) 99345-6789', '2026-10-31 22:28:48'),
(4, 'Fernanda Costa', 'fernanda.costa@email.com', '(83) 99456-7890', '2026-10-31 22:28:48'),
(5, 'Marcelo Oliveira', 'marcelo.oliveira@email.com', '(83) 99567-8901', '2026-10-31 22:28:48'),
(6, 'Patrícia Rodrigues', 'patricia.rodrigues@email.com', '(83) 99678-9012', '2026-10-31 22:28:48'),
(7, 'Eduardo Santos', 'eduardo.santos@email.com', '(83) 99789-0123', '2026-10-31 22:28:48'),
(8, 'Amanda Ribeiro', 'amanda.ribeiro@email.com', '(83) 99890-1234', '2026-10-31 22:28:48'),
(9, 'Gustavo Carvalho', 'gustavo.carvalho@email.com', '(83) 99901-2345', '2026-10-31 22:28:48'),
(10, 'Letícia Barbosa', 'leticia.barbosa@email.com', '(83) 99112-3456', '2026-10-31 22:28:48'),
(11, 'Daniel Ferreira', 'daniel.ferreira@email.com', '(83) 99223-4567', '2026-10-31 22:28:48'),
(12, 'Vitória Mendes', 'vitoria.mendes@email.com', '(83) 99334-5678', '2026-10-31 22:28:48'),
(13, 'Roberto Lima', 'roberto.lima@email.com', '(83) 99445-6789', '2026-10-31 22:28:48'),
(14, 'Isabela Castro', 'isabela.castro@email.com', '(83) 99556-7890', '2026-10-31 22:28:48'),
(15, 'Fernando Gomes', 'fernando.gomes@email.com', '(83) 99667-8901', '2026-10-31 22:28:48'),
(16, 'Carolina Nunes', 'carolina.nunes@email.com', '(83) 99778-9012', '2026-10-31 22:28:48'),
(17, 'Thiago Moreira', 'thiago.moreira@email.com', '(83) 99889-0123', '2026-10-31 22:28:48'),
(18, 'Natália Azevedo', 'natalia.azevedo@email.com', '(83) 99990-1234', '2026-10-31 22:28:48'),
(19, 'Vinícius Pereira', 'vinicius.pereira@email.com', '(83) 99101-2345', '2026-10-31 22:28:48'),
(20, 'Priscila Rocha', 'priscila.rocha@email.com', '(83) 99212-3456', '2026-10-31 22:28:48');

-- --------------------------------------------------------

--
-- Table structure for table `itens_venda`
--

CREATE TABLE `itens_venda` (
  `id` int NOT NULL,
  `venda_id` int NOT NULL,
  `produto_id` int DEFAULT NULL,
  `quantidade` int NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `itens_venda`
--

INSERT INTO `itens_venda` (`id`, `venda_id`, `produto_id`, `quantidade`, `preco_unitario`) VALUES
(1, 1, 12, 1, 29.90),
(2, 2, 2, 1, 3500.00),
(3, 3, 14, 1, 1799.90),
(4, 4, 24, 1, 2699.90),
(5, 5, 26, 1, 50.00),
(6, 6, 12, 1, 29.90),
(7, 7, 10, 1, 799.90);

-- --------------------------------------------------------

--
-- Table structure for table `movimentacoes_estoque`
--

CREATE TABLE `movimentacoes_estoque` (
  `id` int NOT NULL,
  `produto_id` int DEFAULT NULL,
  `tipo` enum('entrada','saida') COLLATE utf8mb4_general_ci NOT NULL,
  `quantidade` int NOT NULL,
  `motivo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movimentacoes_estoque`
--

INSERT INTO `movimentacoes_estoque` (`id`, `produto_id`, `tipo`, `quantidade`, `motivo`, `criado_em`) VALUES
(1, 12, 'saida', 1, 'Venda número 1', '2026-11-04 14:29:12'),
(2, 12, 'entrada', 5, 'Reposição de estoque', '2026-11-05 13:15:43'),
(3, 12, 'saida', 2, 'Retirada manual', '2026-11-05 14:08:29'),
(4, 2, 'saida', 1, 'Venda número 2', '2026-11-06 13:03:06'),
(5, 14, 'saida', 1, 'Venda número 3', '2026-11-06 15:49:12'),
(6, 18, 'entrada', 2, 'Reposição de estoque', '2026-11-06 16:32:02'),
(7, 18, 'saida', 1, 'Retirada manual', '2026-11-06 16:32:54'),
(8, 24, 'saida', 1, 'Venda número 4', '2026-11-06 22:11:54'),
(9, 26, 'saida', 1, 'Venda número 5', '2026-11-06 22:58:03'),
(10, 12, 'saida', 1, 'Venda número 6', '2026-11-07 00:23:59'),
(11, 10, 'saida', 1, 'Venda número 7', '2026-12-02 16:46:28'),
(12, 18, 'entrada', 5, 'Reposição', '2026-12-02 17:01:30'),
(13, 18, 'saida', 2, 'vendas', '2026-12-02 17:03:26');

-- --------------------------------------------------------

--
-- Table structure for table `produtos`
--

CREATE TABLE `produtos` (
  `id` int NOT NULL,
  `nome` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_general_ci,
  `categoria_id` int DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `quantidade` int NOT NULL DEFAULT '0',
  `estoque_minimo` int NOT NULL DEFAULT '5',
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `categoria_id`, `preco`, `quantidade`, `estoque_minimo`, `criado_em`) VALUES
(1, 'Mouse', 'Excelente mouse para jogar e trabalhar.', 3, 100.00, 7, 5, '2026-10-30 12:59:57'),
(2, 'Notebook Dell Inspiron', 'Notebook para trabalho e estudos', 2, 3500.00, 11, 3, '2026-10-30 14:06:15'),
(3, 'Mouse Logitech', 'Mouse sem fio USB', 5, 89.90, 25, 5, '2026-10-30 14:06:15'),
(4, 'Teclado Mecânico RGB', 'Teclado mecânico para computador', 5, 199.90, 15, 5, '2026-10-30 14:06:15'),
(5, 'Monitor Samsung 24', 'Monitor LED Full HD', 1, 899.90, 8, 2, '2026-10-30 14:06:15'),
(6, 'Headset Gamer', 'Fone de ouvido com microfone', 8, 159.90, 18, 4, '2026-10-30 14:06:15'),
(7, 'SSD 480GB', 'Unidade de armazenamento SSD', 9, 249.90, 10, 3, '2026-10-30 14:06:15'),
(8, 'Pen Drive 64GB', 'Dispositivo USB de armazenamento', 9, 39.90, 30, 5, '2026-10-30 14:06:15'),
(9, 'Webcam Full HD', 'Câmera para videoconferências', 3, 129.90, 14, 3, '2026-10-30 14:06:15'),
(10, 'Impressora Multifuncional', 'Impressora com scanner', 12, 799.90, 5, 2, '2026-10-30 14:06:15'),
(11, 'Cadeira de Escritório', 'Cadeira para escritório', 13, 549.90, 9, 2, '2026-10-30 14:06:15'),
(12, 'Cabo HDMI', 'Cabo HDMI de 2 metros', 11, 29.90, 41, 10, '2026-10-30 14:06:15'),
(13, 'Roteador Wi-Fi', 'Roteador para rede doméstica', 15, 189.90, 11, 3, '2026-10-30 14:06:15'),
(14, 'Smartphone Samsung', 'Celular para uso diário', 7, 1799.90, 6, 2, '2026-10-30 14:06:15'),
(15, 'Memória RAM 16GB', 'Memória para computador', 10, 299.90, 13, 4, '2026-10-30 14:06:15'),
(16, 'Mousepad Gamer', 'Mousepad para jogos', 3, 49.90, 22, 5, '2026-10-30 14:06:15'),
(17, 'Nintendo switch 2', 'Games e Consoles para a diversão em família.', 1, 3500.00, 9, 5, '2026-11-05 21:01:53'),
(18, 'PlayStation 5', 'Console para se divertir com os amigos e família.', 1, 4999.00, 12, 5, '2026-11-05 21:15:45'),
(19, 'iPhone 18 Pro Max', 'é o smartphone topo de linha da Apple, apresentando avanços significativos em hardware, autonomia de bateria e recursos de fotografia.', 7, 12999.00, 4, 5, '2026-11-05 21:35:04'),
(20, 'Xbox Series X | Digital Gaming Console | 1TB SSD', 'É o console doméstico mais potente da nona geração da Microsoft, projetado para oferecer alto desempenho gráfico, tempos de carregamento ultrarrápidos e compatibilidade com gerações anteriores de jogos.', 1, 6159.80, 3, 5, '2026-11-05 21:40:38'),
(21, 'Caneta Marcadora POSCA PCF-350, Preta', 'É um marcador à base de água, atóxico e sem solventes. Facilita seu trabalho, pois é multiuso e serve para todo tipo de superfície tais como: tecido, madeira, vidro, plástico, papel, cerâmica, porcelana, metais, etc.', 14, 39.50, 6, 5, '2026-11-05 22:06:35'),
(22, 'Mouse Sem Fio HP 150.', 'é um periférico compacto, leve e ergonômico, ideal para o dia a dia de trabalho ou estudos.', 2, 67.90, 4, 5, '2026-11-05 22:24:57'),
(23, 'iPhone 17 Pro Max', 'O iPhone 17 Pro Max é o smartphone topo de linha da Apple, desenvolvido para oferecer máximo desempenho, tela ampla e a maior autonomia de bateria da categoria.', 7, 10150.00, 4, 5, '2026-11-06 12:47:32'),
(24, 'AirPods Pro 3 ​​​​​​​', 'são fones de ouvido intra-auriculares sem fio True Wireless que trazem grandes evoluções em áudio, saúde e inteligência artificial.', 3, 2699.90, 6, 5, '2026-11-06 22:04:14'),
(26, 'Pen Drive Twist 8Gb Usb', 'pendrive para auxiliar o cliente em seus projetos', 9, 50.00, 5, 5, '2026-11-06 22:56:33');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nome` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `senha` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `perfil` enum('admin','funcionario') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'funcionario',
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `perfil`, `criado_em`) VALUES
(1, 'Administrador Demo', 'admin@example.com', '$2y$10$dH34sDLRVpcj4IqOCS7XOOuG4m2TP/Lnye2rVfiojc24Ln451IruK', 'admin', '2026-11-01 19:25:09'),
(11, 'Rafael Martins Oliveira Silva', 'rafael@example.com', '$2y$10$NyoLHRE3KkKVXKxinCMHVOtusoPZvKQ2eb0NeZOdbOWaeyKzN7.Tu', 'funcionario', '2026-11-18 03:11:47'),
(12, 'Lucas Ferreira da Silva', 'lucas@example.com', '$2y$10$RDIBmEwFA9FUFY.B02Snn.R7nM.fQJ46z26We..HMESuOAm8XQ1.S', 'funcionario', '2026-11-18 03:22:03'),
(13, 'Gabriel Oliveira de Alencar', 'gabriel@example.com', '$2y$10$g.3e5jTOnzuA8TQfmRjdDeWALTHwBFUYMhxNXLQffgFOHO44WZCN2', 'funcionario', '2026-11-18 03:22:42'),
(14, 'Matheus Rodrigues de Almeida', 'matheus@example.com', '$2y$10$Yg1pH/0oaX.qfCHPRd4s1.VclbVkrLVlvwj.WXy2uLCrVNLyWgObu', 'funcionario', '2026-11-18 03:23:37'),
(15, 'Felipe Carvalho Pires', 'felipe@example.com', '$2y$10$K1Jh4BFzIRu0GBYyemLEAepUCguzXaoALSh7tzXRVDhQwNq/bqMJy', 'funcionario', '2026-11-18 03:25:10'),
(16, 'Bruno Almeida Rodrigues da Silva', 'bruno@example.com', '$2y$10$iurohBmEkpj3x3jALthKq.IfQ6/AfldiJygxn2kmALr3JLQL7z0di', 'funcionario', '2026-11-18 03:26:05'),
(17, 'Pedro Henrique Medeiros', 'pedro@example.com', '$2y$10$oSnHnyJmLfMXv09Doy5XSeNd7XcBWz687yk5f6gXFYEHQ8uMdr8u.', 'funcionario', '2026-11-18 03:26:39'),
(18, 'André Costa de Oliveira Gonzaga', 'andre@example.com', '$2y$10$GGn0ra6hEaiVCr6SossbueAYMJs.7HnRvGY/9SDq9lBzGaotJ8BIu', 'funcionario', '2026-11-18 03:28:22'),
(19, 'Vinícius Santos Pereira', 'vinicius@example.com', '$2y$10$gf2Q6uQNloRR.8KgQwc8MunvixxFPwXFRQ0UC2RjeIWjd9TYwehuG', 'funcionario', '2026-11-18 03:42:45'),
(20, 'Carlos Ferreira da Silva', 'carlos@example.com', '$2y$10$DaUmYZNuQ02sV/0UtyWK1OF/XiYLgo0DBwaiyWBXyerh0qjxHV3a.', 'funcionario', '2026-12-01 23:36:13');

-- --------------------------------------------------------

--
-- Table structure for table `vendas`
--

CREATE TABLE `vendas` (
  `id` int NOT NULL,
  `cliente_id` int DEFAULT NULL,
  `usuario_id` int DEFAULT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('finalizada','cancelada') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'finalizada',
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendas`
--

INSERT INTO `vendas` (`id`, `cliente_id`, `usuario_id`, `total`, `status`, `criado_em`) VALUES
(1, 3, 1, 29.90, 'finalizada', '2026-11-04 14:29:12'),
(2, 7, 1, 3500.00, 'finalizada', '2026-11-06 13:03:06'),
(3, 13, 1, 1799.90, 'finalizada', '2026-11-06 15:49:12'),
(4, 14, 1, 2699.90, 'finalizada', '2026-11-06 22:11:54'),
(5, 12, 1, 50.00, 'finalizada', '2026-11-06 22:58:03'),
(6, 7, 1, 29.90, 'finalizada', '2026-11-07 00:23:59'),
(7, 10, 1, 799.90, 'finalizada', '2026-12-02 16:46:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `itens_venda`
--
ALTER TABLE `itens_venda`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venda_id` (`venda_id`),
  ADD KEY `produto_id` (`produto_id`);

--
-- Indexes for table `movimentacoes_estoque`
--
ALTER TABLE `movimentacoes_estoque`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`);

--
-- Indexes for table `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vendas`
--
ALTER TABLE `vendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `itens_venda`
--
ALTER TABLE `itens_venda`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `movimentacoes_estoque`
--
ALTER TABLE `movimentacoes_estoque`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `vendas`
--
ALTER TABLE `vendas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `itens_venda`
--
ALTER TABLE `itens_venda`
  ADD CONSTRAINT `itens_venda_ibfk_1` FOREIGN KEY (`venda_id`) REFERENCES `vendas` (`id`),
  ADD CONSTRAINT `itens_venda_ibfk_2` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `movimentacoes_estoque`
--
ALTER TABLE `movimentacoes_estoque`
  ADD CONSTRAINT `movimentacoes_estoque_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `produtos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `vendas`
--
ALTER TABLE `vendas`
  ADD CONSTRAINT `vendas_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `vendas_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
