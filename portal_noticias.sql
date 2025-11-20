-- Banco de dados: portal_noticias

CREATE DATABASE IF NOT EXISTS portal_noticias CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portal_noticias;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'user') DEFAULT 'user',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de notícias
CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    conteudo TEXT NOT NULL,
    imagem VARCHAR(255),
    autor_id INT,
    data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('publicada', 'rascunho') DEFAULT 'publicada',
    FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Inserir usuário admin padrão
INSERT INTO usuarios (nome, email, senha, tipo) VALUES 
('Administrador', 'admin@portal.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Inserir algumas notícias de exemplo
INSERT INTO noticias (titulo, conteudo, imagem, autor_id, status) VALUES 
('Tecnologia Avança Rapidamente em 2024', 'Novas descobertas tecnológicas estão transformando o mercado global...', 'tech.jpg', 1, 'publicada'),
('Economia Mundial em Crescimento', 'Indicadores econômicos mostram recuperação positiva...', 'economy.jpg', 1, 'publicada'),
('Descobertas Científicas Revolucionárias', 'Pesquisadores anunciam avanços significativos na medicina...', 'science.jpg', 1, 'publicada');