CREATE DATABASE IF NOT EXISTS agenda
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
 
USE agenda;

CREATE TABLE contato (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    telefone INT,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cliente (
	id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nome VARCHAR(100),
    cpf VARCHAR(14) UNIQUE,
    email VARCHAR(100),
    endereco VARCHAR(100),
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produtos (
	id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nome VARCHAR(100),
    descricao VARCHAR(100),
    preco DECIMAL(10.5),
    estoque INT,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO contato (nome, email, telefone) VALUES
('João Silva', 'joao@gmail.com', '47998789654'),
('Maria Oliveira', 'maria@gmail.com', '47912345890'),
('Carlos Souza', 'carlos@gmail.com', '47999998877');

INSERT INTO cliente (nome, cpf, email, endereco) VALUES
('Ana Costa', '12345678901', 'ana@gmail.com', 'Rua das Flores, 123'),
('Pedro Lima', '98765432100', 'pedro@gmail.com', 'Av. Central, 456'),
('Lucas Santos', '11122233344', 'lucas@gmail.com', 'Rua Brasil, 789');

INSERT INTO produtos (nome, descricao, preco, estoque) VALUES
('Mouse Gamer', 'Mouse RGB com 6 botões', 89.90, 25),
('Teclado Mecânico', 'Teclado switch azul', 199.90, 10),
('Monitor 24"', 'Monitor Full HD 75Hz', 799.90, 5);

INSERT INTO contato (nome, email, telefone) VALUES ('Júlio César','julinhoguerra@gmail.com','47945678991');

ALTER TABLE produtos ADD COLUMN (imagem VARCHAR(250) NULL)