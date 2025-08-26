-- =============================================================================
-- INSERTION COMPLÈTE : Les différentes livres par categorie
-- =============================================================================

-- INSERTION DU LIVRE La croyance du musulman
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'La croyance du musulman',
    'عقيدة المؤمن',
    (SELECT id_auteur FROM auteurs WHERE nom_complet = 'Hafiz ibn Ahmad al-Hakami' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Aqida (Croyance)' LIMIT 1),
    'Français',
    128, -- À ajuster selon votre édition
    1,
    1,
    1,
    0.00, -- Prix de location, à définir selon vos tarifs
    'Excellent',
    'Ouvrage de référence présentant les fondements essentiels de la croyance islamique selon la compréhension des Salafs as-Salih. Ce livre expose de manière claire et méthodique les piliers de la foi, les attributs d''Allah, la prophétie, l''au-delà, et les questions fondamentales de l''Aqida.',
    'aqida, croyance, foi, islam, tawhid, prophète, jour dernier, anges, livres révélés, destin, salafs',
    'Section A - Rayon 1 - Étagère 2', -- À adapter selon votre système de classement
    CURDATE(),
    'Disponible',
    'croyance-musulman-hakami.jpg' -- Nom de l''image de couverture
);


-- INSERTION DU LIVRE RIYAD AS-SALIHIN
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'Riyad as-Salihin (Les Jardins des Vertueux)',
    'رياض الصالحين',
    (SELECT id_auteur FROM auteurs WHERE nom_complet = 'Yahya ibn Sharaf an-Nawawi' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Hadith' LIMIT 1),
    'Français',
    896,
    1,
    2,
    2,
    500,
    'Très bon',
    'Recueil célèbre de hadiths authentiques classés par thèmes, couvrant tous les aspects de la vie du musulman : adoration, comportement, morale, relations sociales. Chaque chapitre commence par des versets coraniques suivis de hadiths pertinents. Ouvrage de référence pour l''éducation spirituelle et morale.',
    'hadith, sunna, prophète, morale, comportement, adoration, spiritualité, nawawi, jardins vertueux',
    'Section B - Rayon 3 - Étagère 1',
    CURDATE(),
    'Disponible',
    'riyad-salihin-nawawi.jpg'
);

--  INSERTION DU LIVRE AL-FIQH AL-MUYASSAR
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'Al-Fiqh al-Muyassar (Le Fiqh Simplifié)',
    'الفقه الميسر',
    (SELECT id_auteur FROM auteurs WHERE nom_complet = 'Comité des Grands Savants d''Arabie Saoudite' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Fiqh (Jurisprudence)' LIMIT 1),
    'Français',
    544,
    1,
    3,
    3,
    1000,
    'Excellent',
    'Manuel complet de jurisprudence islamique présentant de manière claire et simplifiée les règles du fiqh selon l''école hanbalite. Couvre tous les chapitres essentiels : purification, prière, zakat, jeûne, hajj, transactions, mariage, divorce, héritages, etc. Ouvrage de référence pour l''apprentissage du fiqh.',
    'fiqh, jurisprudence, islam, hanbalite, prière, zakat, hajj, mariage, transactions, héritages',
    'Section C - Rayon 2 - Étagère 3',
    CURDATE(),
    'Disponible',
    'fiqh-muyassar.jpg'
);

-- =============================================================================
-- INSERTION DES 6 NOUVEAUX LIVRES
-- =============================================================================

-- LIVRE 1: Le Saint Coran (Traduction française)
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'Le Saint Coran - Traduction française',
    'القرآن الكريم - ترجمة فرنسية',
    (SELECT id_auteur FROM auteurs WHERE nom_complet LIKE '%Complexe du Roi Fahd%' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Coran et Tafsir' LIMIT 1),
    'Français',
    604,
    1,
    5,
    5,
    1000,
    'Excellent',
    'Traduction française officielle du Saint Coran avec le texte arabe en regard. Édition de référence du Complexe du Roi Fahd de Médine, incluant une introduction aux sciences coraniques et des notes explicatives essentielles.',
    'coran, quran, traduction, islam, révélation, médine, roi fahd, arabe, français',
    'Section A - Rayon 1 - Étagère 1',
    CURDATE(),
    'Disponible',
    'coran-traduction-francaise.jpg'
);

-- LIVRE 2: Tafsir Ibn Kathir (Commentaire du Coran)
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'Tafsir Ibn Kathir - Commentaire du Coran (Abrégé)',
    'تفسير ابن كثير المختصر',
    (SELECT id_auteur FROM auteurs WHERE nom_complet LIKE '%Ibn Kathir%' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Coran et Tafsir' LIMIT 1),
    'Français',
    1248,
    2,
    3,
    3,
    1500,
    'Excellent',
    'Version abrégée du célèbre commentaire coranique d''Ibn Kathir. Explication méthodique et accessible du Coran basée sur le Coran lui-même, les hadiths authentiques et les dires des Compagnons. Référence incontournable en matière de tafsir.',
    'tafsir, ibn kathir, commentaire, coran, exégèse, hadith, compagnons, interprétation',
    'Section A - Rayon 2 - Étagère 1',
    CURDATE(),
    'Disponible',
    'tafsir-ibn-kathir.jpg'
);

-- LIVRE 3: Sahih al-Bukhari
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'Sahih al-Bukhari - Les Hadiths Authentiques',
    'صحيح البخاري',
    (SELECT id_auteur FROM auteurs WHERE nom_complet LIKE '%Bukhari%' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Hadith' LIMIT 1),
    'Français',
    1876,
    3,
    2,
    2,
    2000,
    'Excellent',
    'Le recueil de hadiths le plus authentique après le Coran. Compilation rigoureuse de 7275 hadiths authentiques du Prophète Muhammad (paix et bénédictions sur lui), organisés par thèmes juridiques et pratiques. Référence absolue en sciences du hadith.',
    'sahih bukhari, hadith, prophète, sunna, authenticité, tradition, islam, muhammad',
    'Section B - Rayon 1 - Étagère 1',
    CURDATE(),
    'Disponible',
    'sahih-bukhari.jpg'
);

-- LIVRE 4: Sahih Muslim
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'Sahih Muslim - Recueil de Hadiths Authentiques',
    'صحيح مسلم',
    (SELECT id_auteur FROM auteurs WHERE nom_complet LIKE '%Muslim%' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Hadith' LIMIT 1),
    'Français',
    1654,
    2,
    2,
    1,
    1800,
    'Bon',
    'Deuxième recueil de hadiths le plus authentique après Sahih al-Bukhari. Contient environ 3000 hadiths uniques, organisés selon une méthode particulière privilégiant la cohérence thématique. Complément indispensable au Sahih al-Bukhari.',
    'sahih muslim, hadith, naysabur, authenticité, tradition prophétique, sunna, fiqh',
    'Section B - Rayon 1 - Étagère 2',
    CURDATE(),
    'Emprunté',
    'sahih-muslim.jpg'
);

-- LIVRE 5: Sunan Abi Dawud
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'Sunan Abi Dawud - Hadiths Juridiques',
    'سنن أبي داود',
    (SELECT id_auteur FROM auteurs WHERE nom_complet LIKE '%Sulayman ibn al-Ash''ath%' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Hadith' LIMIT 1),
    'Français',
    1432,
    2,
    1,
    1,
    1600,
    'Bon',
    'L''un des six livres canoniques de hadiths, spécialisé dans les hadiths juridiques. Contient environ 4800 hadiths relatifs au fiqh, organisés selon les chapitres de jurisprudence. Référence majeure pour les questions de droit islamique.',
    'sunan abi dawud, hadith juridique, fiqh, droit islamique, jurisprudence, sijistan',
    'Section B - Rayon 2 - Étagère 1',
    CURDATE(),
    'Disponible',
    'sunan-abi-dawud.jpg'
);

-- LIVRE 6: Le Noble Coran (Édition bilingue arabe-français)
INSERT INTO livres (
    titre,
    titre_arabe,
    id_auteur,
    id_categorie,
    langue,
    nombre_pages,
    nombre_volumes,
    nombre_exemplaires,
    exemplaires_disponibles,
    prix_location,
    etat_livre,
    resume,
    mots_cles,
    emplacement,
    date_acquisition,
    statut,
    image
) VALUES (
    'Le Noble Coran - Édition bilingue arabe-français',
    'القرآن الكريم - طبعة ثنائية اللغة',
    (SELECT id_auteur FROM auteurs WHERE nom_complet LIKE '%Complexe du Roi Fahd%' LIMIT 1),
    (SELECT id_categorie FROM categories WHERE nom_categorie = 'Coran et Tafsir' LIMIT 1),
    'Français',
    856,
    1,
    4,
    4,
    0,
    'Excellent',
    'Édition bilingue de luxe du Saint Coran avec texte arabe original et traduction française en regard. Calligraphie soignée, impression de haute qualité avec couverture rigide. Inclut un index thématique et des cartes historiques.',
    'coran, noble, bilingue, arabe, français, calligraphie, médine, édition de luxe',
    'Section A - Rayon 1 - Étagère 3',
    CURDATE(),
    'Disponible',
    'noble-coran-bilingue.jpg'
);

-- =============================================================================
-- VÉRIFICATION DES INSERTIONS
-- =============================================================================

-- Vérifier les nouvelles catégories
SELECT * FROM categories WHERE nom_categorie = 'Coran et Tafsir';

-- Vérifier les nouveaux auteurs
SELECT 
    id_auteur,
    nom_complet,
    nom_arabe,
    titre_honorifique,
    specialite
FROM auteurs 
WHERE nom_complet IN (
    'Ismail ibn Umar ibn Kathir',
    'Muhammad ibn Ismail al-Bukhari', 
    'Muslim ibn al-Hajjaj an-Naysaburi',
    'Sulayman ibn al-Ash''ath as-Sijistani',
    'Complexe du Roi Fahd pour l''Impression du Saint Coran'
);

-- Vérifier tous les livres (anciens + nouveaux)
SELECT 
    l.id_livre,
    l.titre,
    a.nom_complet AS auteur,
    c.nom_categorie AS categorie,
    l.prix_location,
    l.statut,
    l.exemplaires_disponibles,
    l.image
FROM livres l
LEFT JOIN auteurs a ON l.id_auteur = a.id_auteur
LEFT JOIN categories c ON l.id_categorie = c.id_categorie
ORDER BY l.date_acquisition DESC, l.titre ASC;

-- Statistiques par catégorie
SELECT 
    c.nom_categorie,
    c.nom_arabe,
    COUNT(l.id_livre) as nombre_livres,
    SUM(l.exemplaires_disponibles) as total_exemplaires_disponibles
FROM categories c
LEFT JOIN livres l ON c.id_categorie = l.id_categorie
GROUP BY c.id_categorie, c.nom_categorie, c.nom_arabe
ORDER BY nombre_livres DESC;

-- =============================================================================
-- LISTE DES IMAGES À CRÉER
-- =============================================================================

/*
IMAGES À AJOUTER DANS LE DOSSIER images/ :

1. coran-traduction-francaise.jpg     - Couverture du Coran traduction française
2. tafsir-ibn-kathir.jpg              - Couverture du Tafsir Ibn Kathir
3. sahih-bukhari.jpg                  - Couverture du Sahih al-Bukhari  
4. sahih-muslim.jpg                   - Couverture du Sahih Muslim
5. sunan-abi-dawud.jpg               - Couverture des Sunan Abi Dawud
6. noble-coran-bilingue.jpg          - Couverture du Noble Coran bilingue

DIMENSIONS RECOMMANDÉES :
- 400x600px pour les couvertures principales
- Format JPG, qualité 85-90%
- Noms exacts comme indiqués ci-dessus
*/