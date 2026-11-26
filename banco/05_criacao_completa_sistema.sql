-- ============================================================
-- LP2-ecommerce | CRIACAO COMPLETA DO BANCO DE DADOS
-- Versao: categorias + produtos vinculados obrigatoriamente
--         ao vendedor autenticado
-- Compatibilidade: MySQL / MariaDB (XAMPP)
-- ============================================================
-- ATENCAO:
--   * Execute APENAS para criar um banco novo, ainda inexistente.
--   * Nao execute sobre o banco 'sistema' que ja esteja em uso.
--   * Este arquivo NAO migra dados e NAO exclui tabelas existentes.
--   * Nenhuma conta, senha, categoria ou produto e inserido.
--   * O codigo PHP tambem precisara ser adaptado para preencher
--     `prod`.`vendedor_id` com o ID da sessao do vendedor.
-- ============================================================

-- 1. Criar o banco novo.
-- Sem IF NOT EXISTS: interromper com erro se ja houver um banco
-- chamado `sistema`, evitando confundir criacao e migracao.
CREATE DATABASE `sistema`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE `sistema`;

-- 2. Contas dos vendedores: estrutura mantida do projeto.
CREATE TABLE `account` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- 3. Categorias: continuam opcionais para os produtos.
CREATE TABLE `categoria` (
    `categoria_id` INT(11) NOT NULL AUTO_INCREMENT,
    `categoria` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`categoria_id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- 4. Produtos: categoria opcional e vendedor obrigatorio.
CREATE TABLE `prod` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(255) NOT NULL,
    `preco` DECIMAL(10,2) NOT NULL,
    `categoria_id` INT(11) DEFAULT NULL,
    `vendedor_id` INT(11) NOT NULL,

    PRIMARY KEY (`id`),
    KEY `fk_prod_categoria` (`categoria_id`),
    KEY `idx_prod_vendedor` (`vendedor_id`),

    -- Excluir categoria nao exclui produtos: desvincula categoria.
    CONSTRAINT `fk_prod_categoria`
        FOREIGN KEY (`categoria_id`)
        REFERENCES `categoria` (`categoria_id`)
        ON DELETE SET NULL,

    -- Excluir vendedor com produtos associados e impedido.
    CONSTRAINT `fk_prod_vendedor`
        FOREIGN KEY (`vendedor_id`)
        REFERENCES `account` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- 5. Conferencia da estrutura recem-criada.
SHOW TABLES;
SHOW CREATE TABLE `prod`;
