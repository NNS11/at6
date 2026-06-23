-- ================================================
-- PORTAL DE NOTÍCIAS - Script do Banco de Dados
-- Execute este script no phpMyAdmin ou MySQL CLI
-- ================================================

-- 1. Cria o banco de dados (se ainda não existir)
CREATE DATABASE IF NOT EXISTS meu_banco
DEFAULT CHARACTER SET utf8mb4
DEFAULT COLLATE utf8mb4_general_ci;

-- 2. Seleciona o banco de dados para usar
USE meu_banco;

-- 3. Cria a tabela 'noticias'
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    conteudo TEXT,
    data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Insere dados de exemplo
INSERT INTO noticias (titulo, conteudo) VALUES
('PHP: A Escolha Certa para Web', 'Conteúdo da primeira notícia sobre PHP e desenvolvimento web moderno.'),
('Entendendo include vs. require', 'O include gera aviso e continua. O require lança erro fatal e para a execução.'),
('Hackathon da Escola Técnica', 'As inscrições estão abertas! Venha mostrar seu talento no maior evento de tecnologia do semestre.'),
('MySQL e PHP: Uma Dupla Poderosa', 'Aprenda como integrar PHP com banco de dados MySQL usando a classe mysqli de forma segura.'),
('Flexbox no CSS: Layout Moderno', 'Com Flexbox é possível criar layouts responsivos de forma simples e eficiente sem complicação.'),
('Segurança em Aplicações Web', 'Use sempre htmlspecialchars() para evitar ataques XSS em páginas que exibem dados do banco.');
