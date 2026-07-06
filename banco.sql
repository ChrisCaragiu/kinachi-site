-- ===========================================
-- BANCO DE DADOS - KINACHI
-- ===========================================

CREATE DATABASE IF NOT EXISTS kinachi;

USE kinachi;

-- ===========================================
-- TABELA DE USUÁRIOS
-- ===========================================

CREATE TABLE IF NOT EXISTS usuarios (

    id INT AUTO_INCREMENT PRIMARY KEY,

    nome VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    senha VARCHAR(255) NOT NULL,

    foto VARCHAR(255) DEFAULT 'padrao.png',

    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- ===========================================
-- TABELA DE RECEITAS
-- ===========================================

CREATE TABLE IF NOT EXISTS receitas (

    id INT AUTO_INCREMENT PRIMARY KEY,

    usuario_id INT NOT NULL,

    nome VARCHAR(150) NOT NULL,

    categoria VARCHAR(50) NOT NULL,

    regiao VARCHAR(50) NOT NULL,

    tempo_preparo INT,

    rendimento VARCHAR(50),

    ingredientes TEXT NOT NULL,

    modo_preparo TEXT NOT NULL,

    imagem VARCHAR(255),

    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (usuario_id)
    REFERENCES usuarios(id)
    ON DELETE CASCADE

);

-- ===========================================
-- TABELA DE FAVORITOS
-- ===========================================

CREATE TABLE IF NOT EXISTS favoritos (

    id INT AUTO_INCREMENT PRIMARY KEY,

    usuario_id INT NOT NULL,

    receita_id INT NOT NULL,

    FOREIGN KEY(usuario_id)
    REFERENCES usuarios(id)
    ON DELETE CASCADE,

    FOREIGN KEY(receita_id)
    REFERENCES receitas(id)
    ON DELETE CASCADE

);

-- ===========================================
-- TABELA DE COMENTÁRIOS
-- ===========================================

CREATE TABLE IF NOT EXISTS comentarios (

    id INT AUTO_INCREMENT PRIMARY KEY,

    usuario_id INT NOT NULL,

    receita_id INT NOT NULL,

    comentario TEXT NOT NULL,

    data_comentario TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(usuario_id)
    REFERENCES usuarios(id)
    ON DELETE CASCADE,

    FOREIGN KEY(receita_id)
    REFERENCES receitas(id)
    ON DELETE CASCADE

);

-- ==================================================
---TABELA DE FAVORITOS
-- ==================================================

CREATE TABLE IF NOT EXISTS favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    receita_id INT NOT NULL,
    data_favoritado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (receita_id) REFERENCES receitas(id) ON DELETE CASCADE,
    UNIQUE KEY usuario_receita (usuario_id, receita_id)
);