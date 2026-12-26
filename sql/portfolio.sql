
-- =========================================
-- BASE DE DONNEES : PORTFOLIO
-- =========================================

CREATE DATABASE IF NOT EXISTS portfolio
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE portfolio;

-- =========================================
-- TABLE 1 : MESSAGES
-- =========================================

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    sujet VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABLE 2 : PROJETS
-- =========================================

CREATE TABLE projets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    technologies VARCHAR(255) NOT NULL,
    type ENUM('classe', 'individuel') NOT NULL,
    date_realisation DATE NOT NULL,
    lien_github VARCHAR(255)
);

-- =========================================
-- TABLE 3 : PARCOURS
-- =========================================

CREATE TABLE parcours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etablissement VARCHAR(150) NOT NULL,
    formation VARCHAR(150) NOT NULL,
    annee_debut YEAR NOT NULL,
    annee_fin YEAR NULL,
    description TEXT
);

-- =========================================
-- TABLE 4 : STAGES
-- =========================================

CREATE TABLE stages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entreprise VARCHAR(150) NOT NULL,
    sujet VARCHAR(200) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NULL,
    description TEXT
);

-- =========================================
-- TABLE 5 : CERTIFICATIONS
-- =========================================

CREATE TABLE certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    organisme VARCHAR(150) NOT NULL,
    date_obtention DATE NOT NULL,
    lien VARCHAR(255)
);

-- =========================================
-- TABLE 6 : ADMIN
-- =========================================

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
