CREATE DATABASE IF NOT EXISTS controle_estoque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE controle_estoque;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    estoque_critico_limite INT DEFAULT 15
);

CREATE TABLE IF NOT EXISTS itens_estoque (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_sku VARCHAR(50) NOT NULL UNIQUE,
    nome VARCHAR(150) NOT NULL,
    categoria VARCHAR(80) DEFAULT 'Geral',
    fornecedor VARCHAR(100) DEFAULT 'Não informado',
    preco_unitario DECIMAL(10,2) DEFAULT 0.00,
    quantidade INT NOT NULL DEFAULT 0,
    estoque_minimo INT NOT NULL DEFAULT 5,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    usuario_id INT NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Dados fictícios para demonstração. Não utilizar a senha de teste em produção.
INSERT IGNORE INTO usuarios (id, nome, email, senha, estoque_critico_limite) VALUES
(1, 'Administrador', 'admin@teste.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 15);

INSERT IGNORE INTO itens_estoque (codigo_sku, nome, categoria, fornecedor, preco_unitario, quantidade, estoque_minimo, usuario_id) VALUES
('LIV-001', 'Orgulho e Preconceito - Jane Austen', 'Romance Clássico', 'Editora Martin Claret', 49.90, 28, 10, 1),
('LIV-002', 'Capitães da Areia - Jorge Amado', 'Literatura Brasileira', 'Companhia das Letras', 54.90, 4, 12, 1),
('LIV-003', 'Código Limpo - Robert C. Martin', 'Tecnologia e TI', 'Alta Books', 98.00, 19, 8, 1),
('LIV-004', 'O Pequeno Príncipe - Antoine de Saint-Exupéry', 'Infantojuvenil', 'HarperCollins Brasil', 32.50, 3, 15, 1),
('LIV-005', 'Dom Casmurro - Machado de Assis', 'Literatura Brasileira', 'Editora Principis', 24.90, 35, 10, 1),
('LIV-006', 'Entendendo Algoritmos - Aditya Y. Bhargava', 'Tecnologia e TI', 'Novatec Editora', 79.90, 5, 10, 1),
('LIV-007', '1984 - George Orwell', 'Ficção Distópica', 'Companhia das Letras', 44.90, 22, 10, 1),
('LIV-008', 'A Revolução dos Bichos - George Orwell', 'Ficção Distópica', 'Companhia das Letras', 34.90, 30, 12, 1),
('LIV-009', 'O Hobbit - J.R.R. Tolkien', 'Fantasia', 'HarperCollins Brasil', 64.90, 7, 10, 1),
('LIV-010', 'O Senhor dos Anéis: A Sociedade do Anel - J.R.R. Tolkien', 'Fantasia', 'HarperCollins Brasil', 74.90, 16, 8, 1),
('LIV-011', 'Vidas Secas - Graciliano Ramos', 'Literatura Brasileira', 'Editora Record', 42.00, 18, 10, 1),
('LIV-012', 'A Hora da Estrela - Clarice Lispector', 'Literatura Brasileira', 'Editora Rocco', 39.90, 6, 12, 1),
('LIV-013', 'Sapiens: Uma Breve História da Humanidade - Yuval Noah Harari', 'História e Sociedade', 'Companhia das Letras', 69.90, 25, 10, 1),
('LIV-014', 'Hábitos Atômicos - James Clear', 'Desenvolvimento Pessoal', 'Alta Life', 59.90, 40, 15, 1),
('LIV-015', 'O Programador Pragmático - Andrew Hunt e David Thomas', 'Tecnologia e TI', 'Bookman', 115.00, 9, 6, 1),
('LIV-016', 'Arquitetura Limpa - Robert C. Martin', 'Tecnologia e TI', 'Alta Books', 94.90, 14, 8, 1),
('LIV-017', 'Harry Potter e a Pedra Filosofal - J.K. Rowling', 'Fantasia', 'Editora Rocco', 49.90, 32, 15, 1),
('LIV-018', 'O Alquimista - Paulo Coelho', 'Ficção', 'Paralela', 44.90, 20, 10, 1),
('LIV-019', 'A Metamorfose - Franz Kafka', 'Clássicos Universais', 'Antofágica', 52.00, 2, 10, 1),
('LIV-020', 'Redes de Computadores - Andrew S. Tanenbaum', 'Tecnologia e TI', 'Pearson', 189.00, 11, 5, 1);
