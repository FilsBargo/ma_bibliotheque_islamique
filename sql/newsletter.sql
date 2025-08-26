-- Script SQL pour créer la table newsletter
CREATE TABLE newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    nom VARCHAR(100) DEFAULT NULL,
    prenom VARCHAR(100) DEFAULT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('actif', 'inactif', 'suspendu') DEFAULT 'actif',
    token_confirmation VARCHAR(255) DEFAULT NULL,
    confirme BOOLEAN DEFAULT FALSE,
    date_confirmation TIMESTAMP NULL,
    derniere_activite TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_statut (statut),
    INDEX idx_date_inscription (date_inscription)
);

-- Table pour les logs d'envoi d'emails
CREATE TABLE newsletter_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    newsletter_id INT,
    type_email ENUM('confirmation', 'newsletter', 'promotion') NOT NULL,
    objet VARCHAR(255) NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('envoye', 'erreur', 'en_attente') DEFAULT 'en_attente',
    message_erreur TEXT DEFAULT NULL,
    FOREIGN KEY (newsletter_id) REFERENCES newsletter(id) ON DELETE CASCADE
);

-- Insertion d'un utilisateur de test
INSERT INTO newsletter (email, nom, prenom, confirme) 
VALUES ('test@example.com', 'Test', 'Utilisateur', TRUE);