-- =====================================================
-- Script de création de la table admins et utilisateur par défaut
-- =====================================================

CREATE TABLE admins (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    nom_complet VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    password VARCHAR(255) NOT NULL, -- Storing passwords in plain text as requested, but strongly discouraged.
    role ENUM('super_admin', 'admin', 'editor') DEFAULT 'admin',
    statut ENUM('actif', 'inactif', 'bloque') DEFAULT 'inactif',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion DATETIME,
    tentatives_connexion INT DEFAULT 0,
    bloque_jusqu DATETIME
);

INSERT INTO admins (
    username, 
    nom_complet, 
    email, 
    telephone, 
    password, 
    role, 
    statut, 
    date_creation
    )
VALUES (
    'Fils Bargo',
    'Bargo Abdou Fatahou',
    'bargo.bachelorita@gmail.com',
    NULL,
    '70446100',
    'super_admin',
    'actif',
    NOW()
    );
