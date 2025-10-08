CREATE DATABASE IF NOT EXISTS bd_mundo;
USE bd_mundo;

CREATE TABLE IF NOT EXISTS paises (
    id_pais INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    continente VARCHAR(255) NOT NULL,
    populacao BIGINT,
    idioma VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS cidades (
    id_cidade INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    id_pais INT NOT NULL,
    populacao BIGINT,
    FOREIGN KEY (id_pais) REFERENCES paises(id_pais) ON DELETE CASCADE
);

-- Inserir alguns dados de exemplo
INSERT INTO paises (nome, continente, populacao, idioma) VALUES
('Brasil', 'América do Sul', 215000000, 'Português'),
('Argentina', 'América do Sul', 45000000, 'Espanhol'),
('Estados Unidos', 'América do Norte', 330000000, 'Inglês');

INSERT INTO cidades (nome, id_pais, populacao) VALUES
('São Paulo', (SELECT id_pais FROM paises WHERE nome = 'Brasil'), 12000000),
('Rio de Janeiro', (SELECT id_pais FROM paises WHERE nome = 'Brasil'), 6700000),
('Buenos Aires', (SELECT id_pais FROM paises WHERE nome = 'Argentina'), 3000000),
('Nova Iorque', (SELECT id_pais FROM paises WHERE nome = 'Estados Unidos'), 8400000);
