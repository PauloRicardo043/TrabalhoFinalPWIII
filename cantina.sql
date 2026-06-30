-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30-Jun-2026 às 19:03
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `cantina`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `estoques`
--

CREATE TABLE `estoques` (
  `id` int(11) UNSIGNED NOT NULL,
  `id_produto` int(11) UNSIGNED NOT NULL,
  `quantidade` int(11) UNSIGNED NOT NULL,
  `fornecedor` varchar(255) DEFAULT NULL,
  `observacao` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `tipo` varchar(7) DEFAULT NULL COMMENT 'entrada/saida'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `estoques`
--

INSERT INTO `estoques` (`id`, `id_produto`, `quantidade`, `fornecedor`, `observacao`, `created_at`, `updated_at`, `tipo`) VALUES
(1, 1, 7, 'Cantina B', NULL, '2026-05-20 01:00:06', '2026-05-20 01:00:06', 'entrada'),
(2, 1, 7, 'Cantina B', NULL, '2026-05-20 01:00:29', '2026-05-20 01:00:29', 'entrada'),
(3, 2, 5, 'Cantina B', NULL, '2026-05-20 01:01:36', '2026-05-20 01:01:36', 'entrada'),
(4, 1, 5, 'Cantina B', NULL, '2026-05-20 01:07:53', '2026-05-20 01:07:53', 'entrada'),
(5, 2, 5, 'Cantina B', NULL, '2026-05-20 01:08:30', '2026-05-20 01:08:30', 'entrada'),
(6, 4, 5, 'Cantina B', NULL, '2026-05-20 01:08:36', '2026-05-20 01:08:36', 'entrada'),
(7, 6, 10, 'Cantina B', NULL, '2026-05-20 01:09:18', '2026-05-20 01:09:18', 'entrada'),
(8, 1, 5, 'Cantina B', NULL, '2026-05-20 01:13:19', '2026-05-20 01:13:19', 'entrada'),
(9, 1, 5, 'Cantina B', NULL, '2026-05-20 01:17:16', '2026-05-20 01:17:16', 'entrada'),
(10, 9, 8, '', NULL, '2026-05-20 01:18:55', '2026-05-20 01:18:55', 'entrada'),
(11, 5, 6, '', NULL, '2026-05-20 01:21:01', '2026-05-20 01:21:01', 'entrada'),
(12, 22, 1, 'Sistema Cliente', 'Venda via pedido #17', '2026-06-30 16:24:11', '2026-06-30 16:24:11', 'saida'),
(13, 6, 1, 'Sistema Cliente', 'Venda via pedido #18', '2026-06-30 16:43:16', '2026-06-30 16:43:16', 'saida'),
(14, 4, 1, 'Sistema Cliente', 'Venda via pedido #19', '2026-06-30 16:52:32', '2026-06-30 16:52:32', 'saida'),
(15, 2, 1, 'Sistema Cliente', 'Venda via pedido #19', '2026-06-30 16:52:32', '2026-06-30 16:52:32', 'saida'),
(16, 16, 1, 'Sistema Cliente', 'Venda via pedido #20', '2026-06-30 22:00:09', '2026-06-30 22:00:09', 'saida');

-- --------------------------------------------------------

--
-- Estrutura da tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-05-19-224835', 'App\\Database\\Migrations\\TabelaEstoque', 'default', 'App', 1779231840, 1),
(2, '2026-05-19-231138', 'App\\Database\\Migrations\\AddTipoTabelaEstoque', 'default', 'App', 1779232646, 2),
(3, '2026-06-02-221635', 'App\\Database\\Migrations\\TabelaPedidos', 'default', 'App', 1780439650, 3),
(4, '2026-06-02-221704', 'App\\Database\\Migrations\\TabelaPedidosProduto', 'default', 'App', 1780439650, 3),
(5, '2026-06-27-000001', 'App\\Database\\Migrations\\AlterUsuariosParte3', 'default', 'App', 1782588569, 4),
(6, '2026-06-30-000001', 'App\\Database\\Migrations\\AddDisponibilidadeProdutos', 'default', 'App', 1782835190, 5);

-- --------------------------------------------------------

--
-- Estrutura da tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) UNSIGNED NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `numero_totem` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pedido_produtos`
--

CREATE TABLE `pedido_produtos` (
  `id` int(11) UNSIGNED NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` float NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `pedido_produtos`
--

INSERT INTO `pedido_produtos` (`id`, `id_pedido`, `id_produto`, `quantidade`, `preco_unitario`, `updated_at`, `created_at`, `deleted_at`) VALUES
(1, 0, 11, 2, 25.9, '2026-06-03 00:31:23', '2026-06-03 00:31:23', NULL),
(2, 2, 1, 1, 12.5, '2026-06-24 00:18:03', '2026-06-24 00:18:03', NULL),
(3, 2, 2, 1, 7, '2026-06-24 00:18:03', '2026-06-24 00:18:03', NULL),
(4, 3, 19, 1, 4, '2026-06-24 00:47:13', '2026-06-24 00:47:13', NULL),
(5, 3, 10, 1, 18.5, '2026-06-24 00:47:13', '2026-06-24 00:47:13', NULL),
(6, 4, 17, 1, 7.5, '2026-06-24 00:47:38', '2026-06-24 00:47:38', NULL),
(7, 4, 10, 1, 18.5, '2026-06-24 00:47:38', '2026-06-24 00:47:38', NULL),
(8, 5, 10, 2, 18.5, '2026-06-27 21:10:32', '2026-06-27 21:10:32', NULL),
(9, 6, 1, 1, 12.5, '2026-06-27 21:43:07', '2026-06-27 21:43:07', NULL),
(10, 6, 19, 1, 4, '2026-06-27 21:43:07', '2026-06-27 21:43:07', NULL),
(11, 7, 1, 1, 12.5, '2026-06-28 01:32:26', '2026-06-28 01:32:26', NULL),
(12, 7, 17, 1, 7.5, '2026-06-28 01:32:26', '2026-06-28 01:32:26', NULL),
(13, 8, 4, 1, 9, '2026-06-29 22:01:36', '2026-06-29 22:01:36', NULL),
(14, 9, 26, 1, 4, '2026-06-29 22:25:30', '2026-06-29 22:25:30', NULL),
(15, 10, 10, 1, 18.5, '2026-06-30 00:59:40', '2026-06-30 00:59:40', NULL),
(16, 11, 22, 1, 3.5, '2026-06-30 01:06:36', '2026-06-30 01:06:36', NULL),
(17, 12, 21, 1, 3, '2026-06-30 01:17:27', '2026-06-30 01:17:27', NULL),
(18, 13, 21, 1, 3, '2026-06-30 01:40:32', '2026-06-30 01:40:32', NULL),
(19, 14, 21, 1, 3, '2026-06-30 02:24:42', '2026-06-30 02:24:42', NULL),
(20, 15, 10, 1, 18.5, '2026-06-30 15:23:08', '2026-06-30 15:23:08', NULL),
(21, 16, 1, 1, 12.5, '2026-06-30 16:10:43', '2026-06-30 16:10:43', NULL),
(22, 17, 22, 1, 3.5, '2026-06-30 16:24:11', '2026-06-30 16:24:11', NULL),
(23, 18, 6, 1, 4, '2026-06-30 16:43:16', '2026-06-30 16:43:16', NULL),
(24, 19, 4, 1, 9, '2026-06-30 16:52:32', '2026-06-30 16:52:32', NULL),
(25, 19, 2, 1, 7, '2026-06-30 16:52:32', '2026-06-30 16:52:32', NULL),
(26, 20, 16, 1, 4, '2026-06-30 22:00:09', '2026-06-30 22:00:09', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `preco` decimal(8,2) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `categoria` varchar(100) NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `disponivel` tinyint(1) NOT NULL,
  `promocao` decimal(5,2) NOT NULL,
  `estoque` int(11) NOT NULL,
  `estoque_limite` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `preco`, `created_at`, `updated_at`, `foto`, `categoria`, `tipo`, `disponivel`, `promocao`, `estoque`, `estoque_limite`) VALUES
(1, 'Xis', 12.50, NULL, '2026-06-30 16:08:18', '1778028534_64ba2edaa9bfd682b14d.jpeg', 'Lanches', '', 5, 0.00, 0, 0),
(2, 'Pastel', 7.00, NULL, '2026-06-30 16:52:32', NULL, 'Lanches', '', 0, 0.00, 0, 0),
(4, 'Croissant', 9.00, '2026-03-11 00:53:24', '2026-06-30 16:52:32', NULL, 'Lanches', '', 0, 0.00, 0, 0),
(5, 'Pastel de flango', 9.00, '2026-03-11 00:55:27', '2026-06-30 02:21:00', NULL, 'Lanches', '', 1, 0.00, 6, 0),
(6, 'Brigadeiro', 4.00, '2026-03-11 01:03:55', '2026-06-30 16:43:16', NULL, 'Lanches', '', 0, 0.00, 0, 0),
(7, 'Sanduíche de presunto', 6.50, '2026-03-17 22:26:18', '2026-03-17 23:21:21', NULL, '', '', 1, 0.00, 0, 0),
(8, 'Hambúrguer', 15.00, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(9, 'Pizza', 25.00, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(10, 'Bife com fritas', 18.50, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(11, 'Churros', 6.00, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(12, 'Torta de frango', 10.00, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(13, 'Salada de atum', 12.00, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(14, 'Risoto de camarão', 22.00, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(15, 'Misto quente', 8.00, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(16, 'Pão de queijo', 4.00, NULL, '2026-06-30 22:00:09', NULL, '', '', 0, 0.00, 0, 0),
(17, 'Bolinho de bacalhau', 7.50, NULL, NULL, NULL, '', '', 1, 0.00, 0, 0),
(19, 'Beijinho', 4.00, '2026-04-15 00:56:47', '2026-04-15 00:57:40', '1776214607_b9b278a34da7cfbac704.jpg', '', '', 1, 0.00, 0, 0),
(21, 'Água sem gás', 3.00, '2026-06-28 15:35:37', '2026-06-28 15:35:37', NULL, 'Bebidas', '', 0, 0.00, 0, 0),
(22, 'Água com gás', 3.50, '2026-06-28 15:35:37', '2026-06-30 16:24:11', NULL, 'Bebidas', '', 2, 0.00, 2, 0),
(23, 'Coca-Cola lata', 5.00, '2026-06-28 15:35:37', '2026-06-28 15:35:37', NULL, 'Bebidas', '', 0, 0.00, 0, 0),
(24, 'Coca-Cola 600ml', 7.00, '2026-06-28 15:35:37', '2026-06-28 15:35:37', NULL, 'Bebidas', '', 0, 0.00, 0, 0),
(25, 'Coca-Cola 2L', 12.00, '2026-06-28 15:35:37', '2026-06-28 15:35:37', NULL, 'Bebidas', '', 0, 0.00, 0, 0),
(26, 'Café expresso', 4.00, '2026-06-28 15:35:37', '2026-06-28 15:35:37', NULL, 'Bebidas', '', 0, 0.00, 0, 0),
(27, 'Café com leite', 5.00, '2026-06-28 15:35:37', '2026-06-28 15:35:37', NULL, 'Bebidas', '', 0, 0.00, 0, 0),
(28, 'Cappuccino', 6.50, '2026-06-28 15:35:37', '2026-06-28 15:35:37', NULL, 'Bebidas', '', 0, 0.00, 0, 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `totens`
--

CREATE TABLE `totens` (
  `id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `totens`
--

INSERT INTO `totens` (`id`, `numero`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-06-29 22:22:02', '2026-06-29 22:22:02');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(5) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `tipo` varchar(255) NOT NULL DEFAULT 'usuario',
  `bloqueado` tinyint(1) DEFAULT 0,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `foto`, `senha_hash`, `created_at`, `updated_at`, `tipo`, `bloqueado`, `reset_token`, `reset_token_date`) VALUES
(1, NULL, 'admin@admin.com', NULL, '$2y$10$H.6N6sT0QyypFS12jpI7weGF2yBmbVOllBjAtphBo43RYtHXoEikW', '2026-04-28 23:11:02', '2026-04-28 23:11:02', 'admin', 0, NULL, NULL),
(2, NULL, 'paulo.37026@aluno.iffar.edu.br', NULL, '$2y$10$kCcyAEZdmpxPflyFvcm84OFx9WW3YMEvzSeGqRwX23SoEdYH0a1dG', '2026-04-28 23:26:05', '2026-05-12 23:29:19', 'usuario', 0, NULL, NULL),
(4, 'Usuário de Teste', 'teste@teste.com', '1782592443_e5649a40f11b8f56f7cd.jpeg', '$2y$10$usFchH6Fq7dDAZYvha5tf.NXAwXIXiXVbLmnEs3OQudJ7ub5UHeUi', '2026-05-12 23:09:34', '2026-06-30 15:34:50', 'user', 0, NULL, NULL),
(5, 'Marcos', 'marcos@marcos.com', NULL, '$2y$10$MghTFFbCOYxpHA0It4vnmOHNJyVD44M/sd.D2.eMVozMJ2KVEBbG.', '2026-06-27 20:01:59', '2026-06-27 20:02:24', 'user', 1, NULL, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `estoques`
--
ALTER TABLE `estoques`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pedidos_numero_totem` (`numero_totem`);

--
-- Índices para tabela `pedido_produtos`
--
ALTER TABLE `pedido_produtos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `totens`
--
ALTER TABLE `totens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero` (`numero`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `estoques`
--
ALTER TABLE `estoques`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `pedido_produtos`
--
ALTER TABLE `pedido_produtos`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de tabela `totens`
--
ALTER TABLE `totens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
