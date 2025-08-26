-- =============================================================================
-- INSERTION COMPLÈTE : Les différentes catégories de livres
-- =============================================================================

-- CATÉGORIE Aqida
INSERT IGNORE INTO categories (
    nom_categorie,
    nom_arabe,
    description
) VALUES (
    'Aqida (Croyance)',
    'العقيدة',
    'Ouvrages traitant des fondements de la croyance islamique, de la théologie et des principes de la foi'
);

--  CATÉGORIE HADITH
INSERT IGNORE INTO categories (
    nom_categorie,
    nom_arabe,
    description
) VALUES (
    'Hadith',
    'الحديث',
    'Recueils de traditions prophétiques, commentaires de hadiths et sciences du hadith'
);

-- CATÉGORIE FIQH
INSERT IGNORE INTO categories (
    nom_categorie,
    nom_arabe,
    description
) VALUES (
    'Fiqh (Jurisprudence)',
    'الفقه',
    'Ouvrages de jurisprudence islamique traitant des règles et des pratiques religieuses'
);



-- CATÉGORIE CORAN
INSERT IGNORE INTO categories (
    nom_categorie,
    nom_arabe,
    description
) VALUES (
    'Coran et Tafsir',
    'القرآن والتفسير',
    'Saint Coran, traductions, commentaires et sciences coraniques'
);