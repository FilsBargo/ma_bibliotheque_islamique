-- =============================================================================
-- INSERTION COMPLÈTE : Les différentes auteurs de livres par categorie
-- =============================================================================

--  INSERTION DE L''AUTEUR Hafiz ibn Ahmad al-Hakami
INSERT IGNORE INTO auteurs (
    nom_complet,
    nom_arabe,
    kunya,
    nisba,
    date_naissance,
    date_deces,
    lieu_naissance,
    lieu_deces,
    specialite,
    biographie,
    titre_honorifique
) VALUES (
    'Hafiz ibn Ahmad al-Hakami',
    'حافظ بن أحمد الحكمي',
    'أبو بكر',
    'الحكمي السلمي',
    '1342 H (1924)',
    '1377 H (1958)',
    'As-Sulayil, Arabie Saoudite',
    'As-Sulayil, Arabie Saoudite',
    'Aqida, Fiqh, Tafsir, Hadith',
    'Savant saoudien reconnu pour ses contributions dans le domaine de la croyance islamique. Élève du grand savant Sheikh Abdullah ibn Humaid. Auteur de plusieurs ouvrages fondamentaux en matière d''Aqida, notamment "Maârij al-Qaboul" et "La croyance du musulman".',
    'Cheikh'
);

--  INSERTION DE L'AUTEUR - Imam An-Nawawi
INSERT IGNORE INTO auteurs (
    nom_complet,
    nom_arabe,
    kunya,
    nisba,
    date_naissance,
    date_deces,
    lieu_naissance,
    lieu_deces,
    specialite,
    biographie,
    titre_honorifique
) VALUES (
    'Yahya ibn Sharaf an-Nawawi',
    'يحيى بن شرف النووي',
    'أبو زكريا',
    'النووي الدمشقي الشافعي',
    '631 H (1233)',
    '676 H (1277)',
    'Nawa, Syrie',
    'Nawa, Syrie',
    'Hadith, Fiqh Shafi''i, Tafsir, Langue arabe',
    'Grand savant syrien du 7ème siècle de l''Hégire, l''un des plus grands spécialistes du hadith et du fiqh shafi''i. Auteur de nombreux ouvrages de référence dont "Riyad as-Salihin", "Sharh Sahih Muslim", et "Al-Minhaj". Reconnu pour sa piété, son ascétisme et sa vaste érudition.',
    'Imam'
);


-- INSERTION DE L'AUTEUR - Collective (Comité des grands savants)
INSERT IGNORE INTO auteurs (
    nom_complet,
    nom_arabe,
    kunya,
    nisba,
    date_naissance,
    date_deces,
    lieu_naissance,
    lieu_deces,
    specialite,
    biographie,
    titre_honorifique
) VALUES (
    'Comité des Grands Savants d''Arabie Saoudite',
    'لجنة كبار العلماء بالمملكة العربية السعودية',
    '',
    '',
    '',
    '',
    'Arabie Saoudite',
    '',
    'Fiqh, Fatwa, Sciences islamiques',
    'Institution officielle regroupant les plus grands savants d''Arabie Saoudite, chargée d''émettre des avis juridiques (fatawa) et de produire des ouvrages de référence en sciences islamiques. Reconnue pour ses travaux collectifs de haute qualité scientifique.',
    'Comité'
);


-- AUTEUR - Ibn Kathir (pour Tafsir Ibn Kathir)
INSERT IGNORE INTO auteurs (
    nom_complet,
    nom_arabe,
    kunya,
    nisba,
    date_naissance,
    date_deces,
    lieu_naissance,
    lieu_deces,
    specialite,
    biographie,
    titre_honorifique
) VALUES (
    'Ismail ibn Umar ibn Kathir',
    'إسماعيل بن عمر بن كثير',
    'أبو الفداء',
    'القرشي البصري الدمشقي',
    '701 H (1301)',
    '774 H (1373)',
    'Bosra, Syrie',
    'Damas, Syrie',
    'Tafsir, Hadith, Histoire, Fiqh',
    'Grand exégète et historien syrien, élève d''Ibn Taymiyya. Auteur du célèbre "Tafsir al-Quran al-Azim" et de "Al-Bidaya wa an-Nihaya". Reconnu pour sa méthodologie rigoureuse dans l''interprétation coranique.',
    'Imam'
);

-- AUTEUR - Muhammad al-Bukhari
INSERT IGNORE INTO auteurs (
    nom_complet,
    nom_arabe,
    kunya,
    nisba,
    date_naissance,
    date_deces,
    lieu_naissance,
    lieu_deces,
    specialite,
    biographie,
    titre_honorifique
) VALUES (
    'Muhammad ibn Ismail al-Bukhari',
    'محمد بن إسماعيل البخاري',
    'أبو عبد الله',
    'البخاري الجعفي',
    '194 H (810)',
    '256 H (870)',
    'Boukhara, Ouzbékistan',
    'Khartank, Ouzbékistan',
    'Hadith, Sciences du hadith',
    'Le plus grand compilateur de hadiths de l''Islam. Son recueil "Sahih al-Bukhari" est considéré comme le livre le plus authentique après le Coran. Il a voyagé dans tout le monde musulman pour collecter et vérifier les hadiths.',
    'Imam'
);

-- AUTEUR - Muslim ibn al-Hajjaj
INSERT IGNORE INTO auteurs (
    nom_complet,
    nom_arabe,
    kunya,
    nisba,
    date_naissance,
    date_deces,
    lieu_naissance,
    lieu_deces,
    specialite,
    biographie,
    titre_honorifique
) VALUES (
    'Muslim ibn al-Hajjaj an-Naysaburi',
    'مسلم بن الحجاج النيسابوري',
    'أبو الحسن',
    'القشيري النيسابوري',
    '206 H (821)',
    '261 H (875)',
    'Naysabur, Iran',
    'Naysabur, Iran',
    'Hadith, Sciences du hadith',
    'Grand muhaddith, compilateur du "Sahih Muslim", deuxième recueil de hadiths le plus authentique après Sahih al-Bukhari. Reconnu pour sa méthode rigoureuse de classification et de vérification des hadiths.',
    'Imam'
);

-- AUTEUR - Abu Dawud
INSERT IGNORE INTO auteurs (
    nom_complet,
    nom_arabe,
    kunya,
    nisba,
    date_naissance,
    date_deces,
    lieu_naissance,
    lieu_deces,
    specialite,
    biographie,
    titre_honorifique
) VALUES (
    'Sulayman ibn al-Ash''ath as-Sijistani',
    'سليمان بن الأشعث السجستاني',
    'أبو داود',
    'السجستاني الأزدي',
    '202 H (817)',
    '275 H (889)',
    'Sijistan, Afghanistan',
    'Bassora, Irak',
    'Hadith, Fiqh',
    'Compilateur du "Sunan Abi Dawud", l''un des six livres canoniques de hadiths. Spécialisé dans les hadiths juridiques, son œuvre est une référence majeure pour le fiqh islamique.',
    'Imam'
);

-- AUTEUR - Traducteur du Coran (Collectif/Complexe du Roi Fahd)
INSERT IGNORE INTO auteurs (
    nom_complet,
    nom_arabe,
    kunya,
    nisba,
    date_naissance,
    date_deces,
    lieu_naissance,
    lieu_deces,
    specialite,
    biographie,
    titre_honorifique
) VALUES (
    'Complexe du Roi Fahd pour l''Impression du Saint Coran',
    'مجمع الملك فهد لطباعة المصحف الشريف',
    '',
    '',
    '1403 H (1983)',
    '',
    'Médine, Arabie Saoudite',
    '',
    'Impression et traduction du Coran',
    'Institution saoudienne de référence pour l''impression et la traduction du Saint Coran. Produit des traductions de haute qualité dans de nombreuses langues, distribuées gratuitement dans le monde entier.',
    'Institution'
);

-- ============================================
-- VÉRIFICATION DES INSERTIONS
-- ============================================

-- Vérifier les catégories ajoutées
SELECT * FROM categories WHERE nom_categorie IN ('Hadith', 'Fiqh (Jurisprudence)');

-- Vérifier les auteurs ajoutés
SELECT * FROM auteurs WHERE nom_complet IN ('Yahya ibn Sharaf an-Nawawi', 'Comité des Grands Savants d''Arabie Saoudite');

-- Vérifier les livres ajoutés
SELECT 
    l.titre,
    l.titre_arabe,
    a.nom_complet as auteur,
    c.nom_categorie as categorie,
    l.statut
FROM livres l
JOIN auteurs a ON l.id_auteur = a.id_auteur
JOIN categories c ON l.id_categorie = c.id_categorie
WHERE l.titre IN ('Riyad as-Salihin (Les Jardins des Vertueux)', 'Al-Fiqh al-Muyassar (Le Fiqh Simplifié)');





-- =============================================================================
-- GESTION DES IMAGES - STRUCTURE RECOMMANDÉE
-- =============================================================================

-- Créez les dossiers suivants dans votre projet web :
-- /assets/images/livres/
-- ├── covers/
-- │   └── croyance-musulman-hakami.jpg (400x600px recommandé)
-- ├── thumbnails/
-- │   └── croyance-musulman-hakami-thumb.jpg (150x225px)
-- └── previews/
--     └── croyance-musulman-hakami-preview.jpg (800x600px pour aperçu)

-- =============================================================================
-- VÉRIFICATION DES INSERTIONS
-- =============================================================================

-- Vérifier l''insertion de l''auteur
SELECT 
    id_auteur,
    nom_complet,
    nom_arabe,
    titre_honorifique,
    specialite
FROM auteurs 
WHERE nom_complet LIKE '%Hakami%';

-- Vérifier l''insertion de la catégorie
SELECT 
    id_categorie,
    nom_categorie,
    nom_arabe,
    description
FROM categories 
WHERE nom_categorie = 'Aqida (Croyance)';

-- Vérifier l''insertion du livre
SELECT 
    l.id_livre,
    l.titre,
    l.titre_arabe,
    a.nom_complet AS auteur,
    c.nom_categorie AS categorie,
    l.langue,
    l.statut,
    l.image
FROM livres l
LEFT JOIN auteurs a ON l.id_auteur = a.id_auteur
LEFT JOIN categories c ON l.id_categorie = c.id_categorie
WHERE l.titre LIKE '%croyance%musulman%';



-- Ajouter le champ image à la table auteurs si il n'existe pas déjà
ALTER TABLE auteurs ADD COLUMN image VARCHAR(255) AFTER biographie;

UPDATE auteurs SET image = 'hafiz-al-hakami.jpg' WHERE nom_complet = 'Hafiz ibn Ahmad al-Hakami';
UPDATE auteurs SET image = 'imam-nawawi.jpg' WHERE nom_complet = 'Yahya ibn Sharaf an-Nawawi';
UPDATE auteurs SET image = 'comite-savants.jpg' WHERE nom_complet = 'Comité des Grands Savants d\'Arabie Saoudite';
UPDATE auteurs SET image = 'ibn-kathir.jpg' WHERE nom_complet = 'Ismail ibn Umar ibn Kathir';
UPDATE auteurs SET image = 'imam-bukhari.jpg' WHERE nom_complet = 'Muhammad ibn Ismail al-Bukhari';
UPDATE auteurs SET image = 'imam-muslim.jpg' WHERE nom_complet = 'Muslim ibn al-Hajjaj an-Naysaburi';
UPDATE auteurs SET image = 'abu-dawud.jpg' WHERE nom_complet = 'Sulayman ibn al-Ash\'ath as-Sijistani';
UPDATE auteurs SET image = 'complexe-roi-fahd.jpg' WHERE nom_complet = 'Complexe du Roi Fahd pour l\'Impression du Saint Coran';