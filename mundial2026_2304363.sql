-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 31-Maio-2026 às 18:28
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

-- ============================================================
-- Script SQL de criação e inicialização da base de dados
-- Projeto Mundial 2026
-- Nº de estudante: 2304363
-- ============================================================

DROP DATABASE IF EXISTS `mundial2026_2304363`;

CREATE DATABASE `mundial2026_2304363`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'lei'@'localhost' IDENTIFIED BY 'lssweb#26';
ALTER USER 'lei'@'localhost' IDENTIFIED BY 'lssweb#26';

CREATE USER IF NOT EXISTS 'lei'@'127.0.0.1' IDENTIFIED BY 'lssweb#26';
ALTER USER 'lei'@'127.0.0.1' IDENTIFIED BY 'lssweb#26';

GRANT ALL PRIVILEGES ON `mundial2026_2304363`.* TO 'lei'@'localhost';
GRANT ALL PRIVILEGES ON `mundial2026_2304363`.* TO 'lei'@'127.0.0.1';

FLUSH PRIVILEGES;

USE `mundial2026_2304363`;


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `mundial2026_2304363`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `equipas`
--

CREATE TABLE `equipas` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `grupo_id` char(1) NOT NULL,
  `ranking` int(11) NOT NULL,
  `participacoes` int(11) NOT NULL,
  `confederacao` varchar(50) NOT NULL,
  `translation_key` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `equipas`
--

INSERT INTO `equipas` (`id`, `nome`, `grupo_id`, `ranking`, `participacoes`, `confederacao`, `translation_key`) VALUES
(1, 'México', 'A', 15, 17, 'CONCACAF', 'team_mex'),
(2, 'África do Sul', 'A', 60, 3, 'CAF', 'team_zaf'),
(3, 'Coreia do Sul', 'A', 25, 10, 'AFC', 'team_kor'),
(4, 'Chéquia', 'A', 41, 1, 'UEFA', 'team_cze'),
(5, 'Canadá', 'B', 30, 2, 'CONCACAF', 'team_can'),
(6, 'Bósnia e Herzegovina', 'B', 65, 1, 'UEFA', 'team_bih'),
(7, 'Qatar', 'B', 55, 1, 'AFC', 'team_qat'),
(8, 'Suíça', 'B', 19, 12, 'UEFA', 'team_sui'),
(9, 'Brasil', 'C', 6, 22, 'CONMEBOL', 'team_bra'),
(10, 'Marrocos', 'C', 8, 6, 'CAF', 'team_mar'),
(11, 'Haiti', 'C', 83, 1, 'CONCACAF', 'team_hai'),
(12, 'Escócia', 'C', 43, 7, 'UEFA', 'team_sco'),
(13, 'Estados Unidos', 'D', 16, 11, 'CONCACAF', 'team_usa'),
(14, 'Paraguai', 'D', 40, 8, 'CONMEBOL', 'team_par'),
(15, 'Austrália', 'D', 27, 6, 'AFC', 'team_aus'),
(16, 'Turquia', 'D', 22, 2, 'UEFA', 'team_tur'),
(17, 'Alemanha', 'E', 10, 10, 'UEFA', 'team_ger'),
(18, 'Curaçau', 'E', 82, 0, 'CONCACAF', 'team_cur'),
(19, 'Costa do Marfim', 'E', 34, 3, 'CAF', 'team_civ'),
(20, 'Equador', 'E', 23, 4, 'CONMEBOL', 'team_ecu'),
(21, 'Países Baixos', 'F', 7, 10, 'UEFA', 'team_ned'),
(22, 'Japão', 'F', 18, 7, 'AFC', 'team_jpn'),
(23, 'Suécia', 'F', 38, 12, 'UEFA', 'team_swe'),
(24, 'Tunísia', 'F', 44, 6, 'CAF', 'team_tun'),
(25, 'Bélgica', 'G', 9, 13, 'UEFA', 'team_bel'),
(26, 'Egito', 'G', 29, 3, 'CAF', 'team_egy'),
(27, 'Irão', 'G', 21, 6, 'AFC', 'team_irn'),
(28, 'Nova Zelândia', 'G', 85, 2, 'OFC', 'team_nzl'),
(29, 'Espanha', 'H', 2, 16, 'UEFA', 'team_esp'),
(30, 'Cabo Verde', 'H', 69, 0, 'CAF', 'team_cpv'),
(31, 'Arábia Saudita', 'H', 61, 6, 'AFC', 'team_ksa'),
(32, 'Uruguai', 'H', 17, 14, 'CONMEBOL', 'team_uru'),
(33, 'França', 'I', 1, 16, 'UEFA', 'team_fra'),
(34, 'Senegal', 'I', 14, 3, 'CAF', 'team_sen'),
(35, 'Iraque', 'I', 57, 1, 'AFC', 'team_irq'),
(36, 'Noruega', 'I', 31, 3, 'UEFA', 'team_nor'),
(37, 'Argentina', 'J', 3, 18, 'CONMEBOL', 'team_arg'),
(38, 'Argélia', 'J', 28, 4, 'CAF', 'team_alg'),
(39, 'Áustria', 'J', 24, 7, 'UEFA', 'team_aut'),
(40, 'Jordânia', 'J', 63, 0, 'AFC', 'team_jor'),
(41, 'Portugal', 'K', 5, 8, 'UEFA', 'team_por'),
(42, 'RD Congo', 'K', 46, 0, 'CAF', 'team_cod'),
(43, 'Uzbequistão', 'K', 50, 0, 'AFC', 'team_uzb'),
(44, 'Colômbia', 'K', 13, 6, 'CONMEBOL', 'team_col'),
(45, 'Inglaterra', 'L', 4, 16, 'UEFA', 'team_eng'),
(46, 'Croácia', 'L', 11, 6, 'UEFA', 'team_cro'),
(47, 'Gana', 'L', 74, 4, 'CAF', 'team_gha'),
(48, 'Panamá', 'L', 33, 1, 'CONCACAF', 'team_pan');

-- --------------------------------------------------------

--
-- Estrutura da tabela `grupos`
--

CREATE TABLE `grupos` (
  `id` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `grupos`
--

INSERT INTO `grupos` (`id`) VALUES
('A'),
('B'),
('C'),
('D'),
('E'),
('F'),
('G'),
('H'),
('I'),
('J'),
('K'),
('L');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `equipas`
--
ALTER TABLE `equipas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`),
  ADD KEY `fk_equipas_grupo` (`grupo_id`);

--
-- Índices para tabela `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `equipas`
--
ALTER TABLE `equipas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `equipas`
--
ALTER TABLE `equipas`
  ADD CONSTRAINT `fk_equipas_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
