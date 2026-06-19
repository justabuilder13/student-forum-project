-- ============================================================
-- Forum etudiant - College de Maisonneuve
-- Script de creation de la base de donnees et des tables
-- Programmation Web dynamique (582-21B-MA)
-- ============================================================

-- Creer la base de donnees
CREATE DATABASE IF NOT EXISTS forum_maisonneuve
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE forum_maisonneuve;

-- ------------------------------------------------------------
-- Table : utilisateur
-- ------------------------------------------------------------
CREATE TABLE utilisateur (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    nom_utilisateur VARCHAR(50)  NOT NULL UNIQUE,
    mot_de_passe    VARCHAR(255) NOT NULL,            -- mot de passe hache (password_hash)
    date_naissance  DATE         NOT NULL,
    date_creation   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Table : forum (articles)
-- ------------------------------------------------------------
CREATE TABLE forum (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    titre            VARCHAR(150) NOT NULL,
    article          TEXT         NOT NULL,
    date_publication DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur   INT          NOT NULL,
    CONSTRAINT fk_forum_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);
