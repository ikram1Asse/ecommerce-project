-- Schema for ecommerce sample
CREATE DATABASE IF NOT EXISTS electro_products DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE electro_products;

CREATE TABLE IF NOT EXISTS vendeurs (
    id_vendeur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    login VARCHAR(100) NOT NULL UNIQUE,
    psw VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie VARCHAR(50) NOT NULL,
    ref VARCHAR(100) NOT NULL,
    nompro VARCHAR(200) NOT NULL,
    marque VARCHAR(100),
    prix DECIMAL(10,2) DEFAULT 0,
    photo VARCHAR(255),
    id_vendeur INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_vendeur) REFERENCES vendeurs(id_vendeur) ON DELETE CASCADE
);

-- Sample seller
INSERT INTO vendeurs (nom, prenom, login, psw) VALUES ('Demo','Seller','demo', '');
