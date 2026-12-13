-- =========================================================
-- Projet Helpdesk - TP Jour 4
-- Schéma de la base de données (MySQL / MariaDB, InnoDB, utf8mb4)
-- =========================================================

CREATE DATABASE IF NOT EXISTS helpdesk
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE helpdesk;

-- On supprime dans l'ordre inverse des dépendances (pratique pour relancer le script)
DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS users;

-- ---------------------------------------------------------
-- Table des utilisateurs
-- ---------------------------------------------------------
CREATE TABLE users (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname  VARCHAR(100) NOT NULL,
    lastname   VARCHAR(100) NOT NULL,
    email      VARCHAR(190) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,           -- hash produit par password_hash()
    role       ENUM('user', 'technician', 'admin') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Table des tickets
-- ---------------------------------------------------------
CREATE TABLE tickets (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    priority    ENUM('low', 'normal', 'high', 'urgent') NOT NULL DEFAULT 'normal',
    status      ENUM('open', 'in_progress', 'waiting', 'closed') NOT NULL DEFAULT 'open',
    user_id     INT UNSIGNED NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_ticket_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_tickets_status   ON tickets (status);
CREATE INDEX idx_tickets_user     ON tickets (user_id);
CREATE INDEX idx_tickets_created  ON tickets (created_at);
