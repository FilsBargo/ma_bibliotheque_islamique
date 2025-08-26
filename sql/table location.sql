-- Table pour gérer les locations de livres
CREATE TABLE IF NOT EXISTS locations (
    id_location INT AUTO_INCREMENT PRIMARY KEY,
    id_livre INT NOT NULL,
    nom_client VARCHAR(100) NOT NULL,
    prenom_client VARCHAR(100) NOT NULL,
    email_client VARCHAR(150) NOT NULL,
    telephone_client VARCHAR(20) NOT NULL,
    adresse_client TEXT,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    duree_jours INT NOT NULL,
    prix_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    statut ENUM('En attente', 'Confirmée', 'En cours', 'Terminée', 'Annulée') DEFAULT 'En attente',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Clé étrangère vers la table livres
    FOREIGN KEY (id_livre) REFERENCES livres(id_livre) ON DELETE CASCADE,
    
    -- Index pour optimiser les recherches
    INDEX idx_client_email (email_client),
    INDEX idx_statut (statut),
    INDEX idx_dates (date_debut, date_fin)
);

-- Optionnel: Table pour suivre l'historique des statuts de location
CREATE TABLE IF NOT EXISTS historique_locations (
    id_historique INT AUTO_INCREMENT PRIMARY KEY,
    id_location INT NOT NULL,
    ancien_statut VARCHAR(50),
    nouveau_statut VARCHAR(50) NOT NULL,
    commentaire TEXT,
    date_changement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_location) REFERENCES locations(id_location) ON DELETE CASCADE
);