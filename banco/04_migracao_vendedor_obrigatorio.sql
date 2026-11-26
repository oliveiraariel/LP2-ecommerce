-- LP2-ecommerce | MIGRACAO: PRODUTOS COM VENDEDOR OBRIGATORIO
-- Base: 03_sql_novo.sql (banco `sistema`, MariaDB 10.4 / MySQL)
--
-- ATENCAO:
-- 1. Faca um backup completo do banco antes de executar.
-- 2. Este script EXCLUI PERMANENTEMENTE todos os registros de `prod`.
-- 3. Preserva as tabelas `account` e `categoria`, inclusive seus dados.
-- 4. Execute apenas UMA VEZ, no banco correto.
-- 5. Depois, o cadastro PHP precisara preencher `vendedor_id`.

USE `sistema`;

-- 1) Exclui os produtos cadastrados.
DELETE FROM `prod`;

-- 2) Cria a associacao OBRIGATORIA com a conta do vendedor.
ALTER TABLE `prod`
    ADD COLUMN `vendedor_id` INT(11) NOT NULL AFTER `categoria_id`,
    ADD INDEX `idx_prod_vendedor` (`vendedor_id`),
    ADD CONSTRAINT `fk_prod_vendedor`
        FOREIGN KEY (`vendedor_id`)
        REFERENCES `account` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT;

-- 3) Conferencias apos a migracao.
SHOW CREATE TABLE `prod`;

SELECT COUNT(*) AS total_produtos
FROM `prod`;

SELECT `id`, `username`
FROM `account`
ORDER BY `id`;
