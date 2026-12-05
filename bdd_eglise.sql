CREATE DATABASE tp2 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tp2;

CREATE TABLE etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    pays VARCHAR(100) NOT NULL,
    contact VARCHAR(30) NOT NULL,
    quartier VARCHAR(100) NOT NULL,
    anniv VARCHAR(10) NOT NULL,
    statut ENUM('ancien','nouveau') NOT NULL
);

INSERT INTO etudiants (nom, prenom, pays, contact, quartier, anniv, statut) VALUES
('ABOUA','Benus','Togo','+228 93843252','Inconnue','30/10','nouveau'),
('AGBESSIME','Kokouvi Espoir','Togo','0619674079','boukhalef','10/01','ancien'),
('ITSOUHOU BIBENE','Barack','gabon','0627182254','kherba','17/11','ancien'),
('KAMANO','Daniel','Guinée','0783255341','Boukhalef','19/07','ancien');

USE tp2;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

