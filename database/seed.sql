-- =========================================================
-- Projet Helpdesk - Données de démonstration (FICTIVES)
-- À importer après database/schema.sql :
--   mysql -u root -p helpdesk < database/seed.sql
--
-- Mot de passe des 3 comptes : MotDePasseTest123!
-- (stocké uniquement sous forme de hash bcrypt produit par password_hash)
-- =========================================================

USE helpdesk;
SET NAMES utf8mb4;

INSERT INTO users (firstname, lastname, email, password, role) VALUES
    ('Alice',  'Martin',  'user@helpdesk.test',  '$2y$10$fHlhxEYVTI7RJgoTmUDKzu0MKBji3C7ULs3lznZHIGAClby/Ik0AK', 'user'),
    ('Thomas', 'Bernard', 'tech@helpdesk.test',  '$2y$10$fHlhxEYVTI7RJgoTmUDKzu0MKBji3C7ULs3lznZHIGAClby/Ik0AK', 'technician'),
    ('Sarah',  'Admin',   'admin@helpdesk.test', '$2y$10$fHlhxEYVTI7RJgoTmUDKzu0MKBji3C7ULs3lznZHIGAClby/Ik0AK', 'admin');

INSERT INTO tickets (title, description, priority, status, user_id) VALUES
    ('Imprimante du 2e étage en panne',
     'L''imprimante affiche une erreur de bourrage papier depuis ce matin.',
     'high', 'open',
     (SELECT id FROM users WHERE email = 'user@helpdesk.test')),
    ('Accès VPN impossible',
     'Le client VPN refuse la connexion depuis la mise à jour de Windows.',
     'urgent', 'in_progress',
     (SELECT id FROM users WHERE email = 'user@helpdesk.test')),
    ('Demande d''un second écran',
     'Je souhaiterais un second écran pour le poste de comptabilité.',
     'low', 'waiting',
     (SELECT id FROM users WHERE email = 'user@helpdesk.test'));
