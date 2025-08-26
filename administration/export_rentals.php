<?php
session_start();

// Vérifier si l'admin est connecté (sécurité)
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

// Configuration de la base de données - Assurez-vous que ces informations sont correctes
$host = 'localhost';
$dbname = 'bibliotheque_islamique';
$username = 'root';
$password = '70446100';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Récupérer toutes les données d'emprunts comme dans votre tableau de bord
try {
    $stmt = $pdo->prepare("
        SELECT
            e.id_emprunt,
            e.date_emprunt,
            e.date_retour_prevue,
            e.date_retour_effective,
            e.statut_emprunt,
            e.amende,
            e.remarques,
            e.nombre_renouvellements,
            l.titre AS book_title,
            l.titre_arabe AS book_title_arabic,
            l.isbn,
            l.emplacement,
            a.nom_complet AS author_name,
            c.nom_categorie AS category_name,
            CONCAT(u.nom, ' ', u.prenom) AS user_full_name,
            u.email AS user_email,
            u.telephone AS user_phone,
            u.type_utilisateur,
            CASE
                WHEN e.statut_emprunt = 'En cours' AND e.date_retour_prevue >= CURDATE() THEN DATEDIFF(e.date_retour_prevue, CURDATE())
                WHEN e.statut_emprunt = 'En cours' AND e.date_retour_prevue < CURDATE() THEN DATEDIFF(CURDATE(), e.date_retour_prevue) * -1
                ELSE 0
            END AS days_remaining,
            CASE
                WHEN e.statut_emprunt = 'En cours' AND e.date_retour_prevue < CURDATE() THEN ABS(DATEDIFF(e.date_retour_prevue, CURDATE()))
                WHEN e.statut_emprunt = 'En retard' THEN ABS(DATEDIFF(e.date_retour_prevue, CURDATE()))
                ELSE 0
            END AS days_overdue,
            CASE
                WHEN e.statut_emprunt = 'En cours' AND e.date_retour_prevue < CURDATE() THEN 'En retard'
                ELSE e.statut_emprunt
            END AS real_status
        FROM emprunts e
        JOIN livres l ON e.id_livre = l.id_livre
        LEFT JOIN auteurs a ON l.id_auteur = a.id_auteur
        LEFT JOIN categories c ON l.id_categorie = c.id_categorie
        JOIN utilisateurs u ON e.id_utilisateur = u.id_utilisateur
        ORDER BY
            CASE
                WHEN (e.statut_emprunt = 'En cours' AND e.date_retour_prevue < CURDATE()) OR e.statut_emprunt = 'En retard' THEN 1
                WHEN e.statut_emprunt = 'En cours' AND DATEDIFF(e.date_retour_prevue, CURDATE()) BETWEEN 0 AND 3 THEN 2
                WHEN e.statut_emprunt = 'En cours' THEN 3
                ELSE 4
            END,
            e.date_emprunt DESC
    ");
    $stmt->execute();
    $all_rentals_data = $stmt->fetchAll();
} catch (Exception $e) {
    die("Erreur lors de la récupération des emprunts pour l'exportation : " . $e->getMessage());
}

// Définir les en-têtes HTTP pour le téléchargement CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="emprunts_bibliotheque_' . date('Y-m-d') . '.csv"');

// Ouvrir le flux de sortie en écriture
$output = fopen('php://output', 'w');

// **AJOUT IMPORTANT : Écrire le BOM UTF-8**
// Cela aide Excel à interpréter correctement l'encodage du fichier
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Définir les en-têtes du CSV (les noms de colonnes que vous voulez voir dans le fichier)
$csv_headers = [
    'ID Emprunt',
    'Titre du Livre',
    'Auteur',
    'Catégorie',
    'Emprunteur',
    'Email Emprunteur',
    'Téléphone Emprunteur',
    'Type Utilisateur',
    'Date Emprunt',
    'Date Retour Prévue',
    'Date Retour Effective',
    'Statut Réel', // Utilise 'real_status' pour les retards dynamiques
    'Jours Restants/Retard',
    'Jours de Retard',
    'Amende',
    'Remarques',
    'Nb Renouvellements',
    'Emplacement Livre'
];
fputcsv($output, $csv_headers, ';'); // Écrit les en-têtes avec le point-virgule comme délimiteur

// Écrire les données des emprunts
foreach ($all_rentals_data as $row) {
    $rowData = [
        $row['id_emprunt'],
        $row['book_title'],
        $row['author_name'],
        $row['category_name'],
        $row['user_full_name'],
        $row['user_email'],
        $row['user_phone'],
        $row['type_utilisateur'],
        // **MODIFICATIONS ICI POUR LE FORMAT DE DATE**
        // Utiliser 'Y-m-d' pour la date seule, ou 'Y-m-d H:i' pour date et heure simplifiée
        date('Y-m-d', strtotime($row['date_emprunt'])), // Format Année-Mois-Jour pour meilleure compatibilité Excel
        date('Y-m-d', strtotime($row['date_retour_prevue'])),
        $row['date_retour_effective'] ? date('Y-m-d', strtotime($row['date_retour_effective'])) : 'N/A',
        $row['real_status'], // Utilise le statut calculé
        $row['days_remaining'],
        $row['days_overdue'],
        number_format($row['amende'], 2, '.', ''), // Format amende pour CSV
        $row['remarques'],
        $row['nombre_renouvellements'],
        $row['emplacement']
    ];
    fputcsv($output, $rowData, ';'); // Écrit chaque ligne de données
}

// Fermer le flux de sortie
fclose($output);

exit(); // Terminer le script après l'envoi du fichier
