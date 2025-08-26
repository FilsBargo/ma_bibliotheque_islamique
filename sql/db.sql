-- =====================================================
-- SCRIPT DE CRÉATION - BASE DE DONNÉES BIBLIOTHÈQUE ISLAMIQUE
-- Système : MySQL 8.0+
-- Encodage : UTF8MB4 (support complet Unicode/Arabe)
-- =====================================================

-- Création de la base de données
DROP DATABASE IF EXISTS bibliotheque_islamique;
CREATE DATABASE bibliotheque_islamique
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE bibliotheque_islamique;

-- =====================================================
-- Création des premières tables
-- TABLE : UTILISATEURS
-- Gestion des utilisateurs de la bibliothèque
-- =====================================================
CREATE TABLE utilisateurs (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    email VARCHAR(150),
    adresse TEXT,
    date_naissance DATE,
    sexe ENUM('Masculin', 'Féminin'),
    type_utilisateur ENUM('Élève','Étudiant', 'Enseignant', 'Chercheur', 'Public', 'Personnel') DEFAULT 'Public',
    mot_de_passe VARCHAR(255) NOT NULL, -- This is where the HASHED password will be stored
    -- REMOVED: confirmer_mot_de_passe VARCHAR(255) NOT NULL, -- This column is not needed
    date_inscription DATE NOT NULL DEFAULT (CURRENT_DATE),

    INDEX idx_nom_prenom (nom, prenom),
    INDEX idx_type_utilisateur (type_utilisateur),
    UNIQUE KEY uk_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE : CATEGORIES
-- Gestion des catégories de livres islamiques
-- =====================================================
CREATE TABLE categories (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom_categorie VARCHAR(100) NOT NULL UNIQUE,
    nom_arabe VARCHAR(200),
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nom_categorie (nom_categorie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE : AUTEURS
-- Informations sur les auteurs/savants
-- =====================================================
CREATE TABLE auteurs (
    id_auteur INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet VARCHAR(255) NOT NULL,
    nom_arabe VARCHAR(400),
    kunya VARCHAR(150),
    nisba VARCHAR(200),
    date_naissance VARCHAR(50),
    date_deces VARCHAR(50),
    lieu_naissance VARCHAR(100),
    lieu_deces VARCHAR(100),
    specialite VARCHAR(200),
    biographie TEXT,
    titre_honorifique VARCHAR(100),    -- Sheikh, Imam, Ayatollah, etc.
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nom_complet (nom_complet),
    INDEX idx_lieu_naissance (lieu_naissance),
    FULLTEXT idx_recherche_noms (nom_complet, nom_arabe, kunya, nisba),
    FULLTEXT idx_recherche_contenu (specialite, biographie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE : LIVRES
-- Catalogue principal des ouvrages
-- =====================================================
CREATE TABLE livres (
    id_livre INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(400) NOT NULL,
    titre_arabe VARCHAR(600),
    id_auteur INT,
    id_categorie INT,
    isbn VARCHAR(17) UNIQUE,
    numero_classification VARCHAR(50),
    langue ENUM('Arabe', 'Français', 'Anglais', 'Turc', 'Ourdou', 'Autre') DEFAULT 'Arabe',
    nombre_pages INT,
    nombre_volumes INT DEFAULT 1,
    annee_publication YEAR,
    nombre_exemplaires INT DEFAULT 1,
    exemplaires_disponibles INT DEFAULT 1,
    prix_location DECIMAL(10,2),
    etat_livre ENUM('Excellent', 'Bon', 'Moyen', 'Mauvais') DEFAULT 'Bon',
    resume TEXT,
    mots_cles TEXT,
    emplacement VARCHAR(100),
    date_acquisition DATE,
    statut ENUM('Disponible', 'Emprunté', 'Perdu', 'En réparation', 'Retiré') DEFAULT 'Disponible',
    image VARCHAR(255), -- colonne ajoutée pour stocker le nom ou chemin de l'image
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_auteur) REFERENCES auteurs(id_auteur) ON DELETE SET NULL,
    FOREIGN KEY (id_categorie) REFERENCES categories(id_categorie) ON DELETE SET NULL,

    INDEX idx_titre (titre),
    INDEX idx_isbn (isbn),
    INDEX idx_classification (numero_classification),
    INDEX idx_langue (langue),
    INDEX idx_statut (statut),
    INDEX idx_annee (annee_publication),
    FULLTEXT idx_recherche_livre (titre, titre_arabe, resume, mots_cles)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




-- =====================================================
-- TABLE : EMPRUNTS
-- Gestion des prêts de livres
-- =====================================================
CREATE TABLE emprunts (
    id_emprunt INT AUTO_INCREMENT PRIMARY KEY,
    id_livre INT NOT NULL,
    id_utilisateur INT NOT NULL,
    date_emprunt DATE NOT NULL DEFAULT (CURRENT_DATE),
    date_retour_prevue DATE NOT NULL,
    date_retour_effective DATE NULL,
    nombre_renouvellements INT DEFAULT 0,
    statut_emprunt ENUM('En cours', 'Retourné', 'En retard', 'Perdu') DEFAULT 'En cours',
    amende DECIMAL(8,2) DEFAULT 0.00,
    remarques TEXT,
    id_personnel INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_livre) REFERENCES livres(id_livre) ON DELETE CASCADE,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    
    INDEX idx_date_emprunt (date_emprunt),
    INDEX idx_date_retour_prevue (date_retour_prevue),
    INDEX idx_statut_emprunt (statut_emprunt),
    INDEX idx_utilisateur_livre (id_utilisateur, id_livre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLES NON ENCORE CREES
-- TABLE : 1) RESERVATIONS
-- Gestion des réservations de livres
-- =====================================================
CREATE TABLE reservations (
    id_reservation INT AUTO_INCREMENT PRIMARY KEY,
    id_livre INT NOT NULL,
    id_utilisateur INT NOT NULL,
    date_reservation DATE NOT NULL DEFAULT (CURRENT_DATE),
    date_expiration DATE NOT NULL,
    statut_reservation ENUM('Active', 'Satisfaite', 'Annulée', 'Expirée') DEFAULT 'Active',
    date_notification DATE,
    remarques TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_livre) REFERENCES livres(id_livre) ON DELETE CASCADE,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    
    INDEX idx_date_reservation (date_reservation),
    INDEX idx_statut_reservation (statut_reservation),
    UNIQUE KEY uk_livre_utilisateur_actif (id_livre, id_utilisateur, statut_reservation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE : 2) AMENDES
-- Suivi des pénalités
-- =====================================================
CREATE TABLE amendes (
    id_amende INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    id_emprunt INT,
    motif ENUM('Retard', 'Dégradation', 'Perte', 'Autre') NOT NULL,
    montant DECIMAL(8,2) NOT NULL,
    date_amende DATE NOT NULL DEFAULT (CURRENT_DATE),
    date_paiement DATE NULL,
    statut_paiement ENUM('Impayée', 'Payée', 'Remise') DEFAULT 'Impayée',
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_emprunt) REFERENCES emprunts(id_emprunt) ON DELETE SET NULL,
    
    INDEX idx_utilisateur (id_utilisateur),
    INDEX idx_statut_paiement (statut_paiement),
    INDEX idx_date_amende (date_amende)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- =====================================================
-- VUES UTILES
-- =====================================================

-- Vue : Livres avec informations complètes
CREATE VIEW vue_livres_complets AS
SELECT 
    l.id_livre,
    l.titre,
    l.titre_arabe,
    a.nom_complet AS auteur,
    c.nom_categorie AS categorie,
    l.langue,
    l.nombre_pages,
    l.annee_publication,
    l.nombre_exemplaires,
    l.exemplaires_disponibles,
    l.statut,
    l.emplacement
FROM livres l
LEFT JOIN auteurs a ON l.id_auteur = a.id_auteur
LEFT JOIN categories c ON l.id_categorie = c.id_categorie;

-- Vue : Emprunts en cours
CREATE VIEW vue_emprunts_en_cours AS
SELECT 
    em.id_emprunt,
    u.nom,
    u.prenom,
    l.titre,
    em.date_emprunt,
    em.date_retour_prevue,
    DATEDIFF(CURRENT_DATE, em.date_retour_prevue) AS jours_retard,
    CASE 
        WHEN CURRENT_DATE > em.date_retour_prevue THEN 'En retard'
        ELSE 'Normal'
    END AS statut_retard
FROM emprunts em
JOIN utilisateurs u ON em.id_utilisateur = u.id_utilisateur
JOIN livres l ON em.id_livre = l.id_livre
WHERE em.statut_emprunt = 'En cours';

-- =====================================================
-- PROCÉDURES STOCKÉES
-- =====================================================

DELIMITER //

-- Procédure : Emprunter un livre
CREATE PROCEDURE EmprunterLivre(
    IN p_id_livre INT,
    IN p_id_utilisateur INT,
    IN p_duree_jours INT
)
BEGIN
    DECLARE v_exemplaires_disponibles INT;
    DECLARE v_limite_emprunts INT;
    DECLARE v_emprunts_actuels INT;
    
    -- Vérifier disponibilité
    SELECT exemplaires_disponibles INTO v_exemplaires_disponibles
    FROM livres WHERE id_livre = p_id_livre;
    
    -- Vérifier limite utilisateur
    SELECT limite_emprunts INTO v_limite_emprunts
    FROM utilisateurs WHERE id_utilisateur = p_id_utilisateur;
    
    SELECT COUNT(*) INTO v_emprunts_actuels
    FROM emprunts WHERE id_utilisateur = p_id_utilisateur AND statut_emprunt = 'En cours';
    
    IF v_exemplaires_disponibles > 0 AND v_emprunts_actuels < v_limite_emprunts THEN
        -- Créer l'emprunt
        INSERT INTO emprunts (id_livre, id_utilisateur, date_retour_prevue)
        VALUES (p_id_livre, p_id_utilisateur, DATE_ADD(CURRENT_DATE, INTERVAL p_duree_jours DAY));
        
        -- Mettre à jour le stock
        UPDATE livres 
        SET exemplaires_disponibles = exemplaires_disponibles - 1
        WHERE id_livre = p_id_livre;
        
        SELECT 'Emprunt créé avec succès' AS message;
    ELSE
        SELECT 'Emprunt impossible : livre non disponible ou limite atteinte' AS message;
    END IF;
END //

DELIMITER ;

-- =====================================================
-- TRIGGERS
-- =====================================================

DELIMITER //

-- Trigger : Mise à jour automatique du statut des emprunts en retard
CREATE TRIGGER tr_update_emprunt_retard
BEFORE UPDATE ON emprunts
FOR EACH ROW
BEGIN
    IF NEW.date_retour_effective IS NULL AND CURRENT_DATE > NEW.date_retour_prevue THEN
        SET NEW.statut_emprunt = 'En retard';
    END IF;
END //

DELIMITER ;


-- =====================================================
-- INDEX ADDITIONNELS POUR OPTIMISATION
-- =====================================================

-- Index composites pour recherches fréquentes
CREATE INDEX idx_livre_auteur_categorie ON livres(id_auteur, id_categorie);
CREATE INDEX idx_emprunt_dates ON emprunts(date_emprunt, date_retour_prevue);
CREATE INDEX idx_utilisateur_statut ON utilisateurs(statut, type_utilisateur);

-- =====================================================
-- COMMENTAIRES FINAUX
-- =====================================================
/*
Cette base de données bibliothécaire islamique inclut :

✅ TABLES PRINCIPALES :
- categories : Classification thématique
- auteurs : Savants et écrivains
- editeurs : Maisons d'édition
- livres : Catalogue principal
- utilisateurs : Lecteurs inscrits
- emprunts : Gestion des prêts
- reservations : Système de réservation
- amendes : Suivi des pénalités

✅ FONCTIONNALITÉS :
- Support complet Unicode/Arabe (utf8mb4)
- Index optimisés pour recherches
- Vues pratiques pour requêtes courantes
- Procédures stockées pour opérations complexes
- Triggers pour automatisation
- Contraintes d'intégrité référentielle

✅ PRÊT POUR :
- Interface web moderne
- Application mobile
- Système de recherche avancée
- Rapports et statistiques
- Intégration avec code-barres/RFID

Vous pouvez adapter ce script selon vos besoins spécifiques !
*/