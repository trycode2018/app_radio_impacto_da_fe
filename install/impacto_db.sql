-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09/09/2025 às 13:01
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `impacto_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `audios`
--

CREATE TABLE `audios` (
  `id` int(11) NOT NULL,
  `program_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `live_streams`
--

CREATE TABLE `live_streams` (
  `id` int(11) NOT NULL,
  `stream_title` varchar(150) NOT NULL,
  `stream_url` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'geral',
  `type` varchar(20) NOT NULL DEFAULT 'article',
  `content` text NOT NULL,
  `media_type` enum('none','image','audio','video') NOT NULL DEFAULT 'none',
  `media_url` varchar(255) DEFAULT NULL,
  `published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `posts`
--

INSERT INTO `posts` (`id`, `title`, `slug`, `category`, `type`, `content`, `media_type`, `media_url`, `published`, `published_at`, `created_at`, `updated_at`) VALUES
(13, 'Horario do Jejum e Oração', 'horario-do-jejum-e-oracao', 'notícias', 'news', '0H00 ás 01H30 Batalha Espiritual \"Limpeza da atmosfera\".\r\n10H00 ás 11H00 Intersecção.\r\n12H00 ÁS 13H00 Louvor e Adoração.\r\n13H00 ás 16H30 Rendição e humilhação.\r\n18H00 ás 20H30 Pregação da Palavra.', 'image', 'uploads/m_68bdb83386bcf.jpg', 1, '2025-09-07 18:52:03', '2025-09-07 17:52:03', NULL),
(15, 'Dona Júlia', 'dona-julia', 'notícias', 'news', 'Informação qualquer.....', 'image', 'uploads/m_68c00171abf1e.png', 1, '2025-09-09 12:29:05', '2025-09-09 11:29:05', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `day_of_week` enum('Segunda','Terça','Quarta','Quinta','Sexta','Sábado','Domingo') NOT NULL,
  `presenter` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `programs`
--

INSERT INTO `programs` (`id`, `title`, `description`, `start_time`, `end_time`, `day_of_week`, `presenter`) VALUES
(9, 'Oração Apostólica', 'Oração apostólica um encontro onde os apostolos se encontram e fazem uma intersecção conjunta.', '00:00:00', '03:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(10, 'Testemunhos', 'Momento de testemunhar a Deus.', '00:00:00', '05:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(11, 'Evangelho diario', 'Rotina de evangelização.', '05:00:00', '06:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(12, 'Comece o dia com Deus', 'Atenção ao senhor.', '06:00:00', '06:30:00', 'Domingo', 'Apostola Ernestina Matias'),
(13, 'Matutino informátivo', 'Rotina de informação divina.', '06:30:00', '09:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(14, 'Utilidade pública', 'Informação pública.', '09:00:00', '09:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(15, 'Baluarte da familia.', 'Baluarte da familia com Deus.', '09:05:00', '12:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(16, 'Oração de cura', 'Oração de cura', '12:00:00', '12:15:00', 'Domingo', 'Apostola Ernestina Matias'),
(17, 'Jornal da tarde', 'Jornal informativo.', '12:15:00', '12:45:00', 'Domingo', 'Apostola Ernestina Matias'),
(18, 'Utilidade publica', 'Utilidade publica', '12:45:00', '13:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(19, 'Explosão musical', 'Musica no ar', '13:00:00', '14:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(20, 'Amor é amar', 'Amor de Deus.', '14:00:00', '15:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(21, 'Utilidade publica', 'Utilidade publica, informação.', '15:00:00', '15:05:00', 'Domingo', 'Apostola Ernestina Matias'),
(22, 'Jovens brilhantes', 'Jovens com Deus , brinhando com o senhor.', '15:05:00', '17:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(23, 'Flash informativo', 'Flash informativo 5 minutos', '17:00:00', '17:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(24, 'A caminho de casa', 'A caminho de casa com Deus.', '17:05:00', '18:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(25, 'Evangelho diario', 'Evangelho diario', '18:00:00', '19:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(26, 'Fala com Deus', 'Fala com deus', '18:00:00', '20:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(27, 'Momento Gospel', 'Momento Gospel.', '20:00:00', '21:00:00', 'Domingo', 'Apostola Ernestina Matias'),
(28, 'Noite Gira', 'Noite Gira .', '21:00:00', '00:00:00', 'Domingo', 'Julia Sebastião'),
(29, 'Novo Programa', 'Informação do programa...', '12:00:00', '13:00:00', 'Domingo', 'Dona Júlia');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','editor') NOT NULL DEFAULT 'admin',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$Yi8HAEpEsGxyvI23q5FpneFL4a.RzaEYW0umUJVLscDGnA0Kuln9S', 'admin', '2025-08-19 13:18:12');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `audios`
--
ALTER TABLE `audios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `program_id` (`program_id`);

--
-- Índices de tabela `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `live_streams`
--
ALTER TABLE `live_streams`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_posts_published` (`published`,`published_at`),
  ADD KEY `idx_posts_slug` (`slug`);

--
-- Índices de tabela `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `audios`
--
ALTER TABLE `audios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `live_streams`
--
ALTER TABLE `live_streams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `audios`
--
ALTER TABLE `audios`
  ADD CONSTRAINT `audios_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
