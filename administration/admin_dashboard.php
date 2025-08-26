<?php
session_start();

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

// Configuration de la base de données
$host = 'localhost';
$dbname = 'bibliotheque_islamique';
$username = 'root';
$password = '70446100';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Variables administrateur
$adminId = $_SESSION['admin_id'] ?? 1;
$adminName = $_SESSION['admin_name'] ?? 'Administrateur';
$adminRole = $_SESSION['admin_role'] ?? 'Super Admin';

// Messages de session
$success_message = $_SESSION['success_message'] ?? null;
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Traitement des actions administrateur
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_rental_status':
                $rentalId = (int)$_POST['rental_id'];
                $newStatus = $_POST['new_status'];
                $remarks = $_POST['remarks'] ?? '';

                try {
                    $pdo->beginTransaction();

                    // Mettre à jour le statut de l'emprunt
                    $stmt = $pdo->prepare("UPDATE emprunts SET statut_emprunt = ?, remarques = ? WHERE id_emprunt = ?");
                    $stmt->execute([$newStatus, $remarks, $rentalId]);

                    // Si c'est un retour, mettre à jour la disponibilité du livre
                    if ($newStatus === 'Retourné') {
                        $stmt = $pdo->prepare("UPDATE emprunts SET date_retour_effective = NOW() WHERE id_emprunt = ?");
                        $stmt->execute([$rentalId]);

                        $stmt = $pdo->prepare("UPDATE livres SET exemplaires_disponibles = exemplaires_disponibles + 1 WHERE id_livre = (SELECT id_livre FROM emprunts WHERE id_emprunt = ?)");
                        $stmt->execute([$rentalId]);
                    }

                    $pdo->commit();

                    // Log de l'activité (si table admin_logs existe)
                    try {
                        $stmt = $pdo->prepare("INSERT INTO admin_logs (id_admin, action, description, ip_address, user_agent, date_action) VALUES (?, 'modification_emprunt', ?, ?, ?, NOW())");
                        $stmt->execute([$adminId, "Modification statut emprunt #$rentalId vers $newStatus", $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);
                    } catch (Exception $e) {
                        // Table admin_logs n'existe pas encore, ignorer
                    }

                    $_SESSION['success_message'] = "Statut de l'emprunt mis à jour avec succès.";
                } catch (Exception $e) {
                    $pdo->rollback();
                    $_SESSION['error_message'] = "Erreur lors de la mise à jour du statut : " . $e->getMessage();
                }
                break;

            case 'add_fine':
                $rentalId = (int)$_POST['rental_id'];
                $fineAmount = (float)$_POST['fine_amount'];
                $fineReason = $_POST['fine_reason'] ?? '';

                try {
                    $stmt = $pdo->prepare("UPDATE emprunts SET amende = ?, remarques = CONCAT(IFNULL(remarques, ''), ' | Amende: ', ?) WHERE id_emprunt = ?");
                    $stmt->execute([$fineAmount, $fineReason, $rentalId]);

                    // Log de l'activité
                    try {
                        $stmt = $pdo->prepare("INSERT INTO admin_logs (id_admin, action, description, ip_address, user_agent, date_action) VALUES (?, 'ajout_amende', ?, ?, ?, NOW())");
                        $stmt->execute([$adminId, "Ajout amende de {$fineAmount}F pour emprunt #$rentalId", $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);
                    } catch (Exception $e) {
                        // Ignorer si table n'existe pas
                    }

                    $_SESSION['success_message'] = "Amende ajoutée avec succès.";
                } catch (Exception $e) {
                    $_SESSION['error_message'] = "Erreur lors de l'ajout de l'amende : " . $e->getMessage();
                }
                break;

            case 'extend_rental':
                $rentalId = (int)$_POST['rental_id'];
                $extensionDays = (int)$_POST['extension_days'];

                try {
                    $stmt = $pdo->prepare("UPDATE emprunts SET date_retour_prevue = DATE_ADD(date_retour_prevue, INTERVAL ? DAY), nombre_renouvellements = nombre_renouvellements + 1 WHERE id_emprunt = ?");
                    $stmt->execute([$extensionDays, $rentalId]);

                    $_SESSION['success_message'] = "Emprunt prolongé de $extensionDays jours.";
                } catch (Exception $e) {
                    $_SESSION['error_message'] = "Erreur lors de la prolongation : " . $e->getMessage();
                }
                break;
        }

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Récupérer les statistiques avec gestion d'erreurs
$stats = [];

try {
    // Statistiques générales
    $stmt = $pdo->query("SELECT COUNT(*) as total_emprunts FROM emprunts");
    $stats['total_emprunts'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) as emprunts_actifs FROM emprunts WHERE statut_emprunt IN ('En cours', 'En retard')");
    $stats['emprunts_actifs'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) as emprunts_retard FROM emprunts WHERE statut_emprunt = 'En retard' OR (statut_emprunt = 'En cours' AND date_retour_prevue < CURDATE())");
    $stats['emprunts_retard'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) as emprunts_rendus FROM emprunts WHERE statut_emprunt = 'Retourné'");
    $stats['emprunts_rendus'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(DISTINCT id_utilisateur) as utilisateurs_actifs FROM emprunts WHERE statut_emprunt IN ('En cours', 'En retard')");
    $stats['utilisateurs_actifs'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COALESCE(SUM(amende), 0) as total_amendes FROM emprunts WHERE amende > 0");
    $stats['total_amendes'] = $stmt->fetchColumn();

    // Statistiques par catégorie
    $stmt = $pdo->query("
        SELECT c.nom_categorie, COUNT(e.id_emprunt) as nombre_emprunts
        FROM emprunts e
        JOIN livres l ON e.id_livre = l.id_livre
        LEFT JOIN categories c ON l.id_categorie = c.id_categorie
        GROUP BY c.id_categorie, c.nom_categorie
        ORDER BY nombre_emprunts DESC
        LIMIT 5
    ");
    $stats['categories_populaires'] = $stmt->fetchAll();
} catch (Exception $e) {
    $error_message = "Erreur lors du calcul des statistiques : " . $e->getMessage();
    $stats = array_fill_keys(['total_emprunts', 'emprunts_actifs', 'emprunts_retard', 'emprunts_rendus', 'utilisateurs_actifs', 'total_amendes'], 0);
}

// Récupérer tous les emprunts avec détails complets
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
            l.image AS image_filename, -- Renommé pour plus de clarté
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
    $all_rentals = $stmt->fetchAll();
} catch (Exception $e) {
    $error_message = "Erreur lors de la récupération des emprunts : " . $e->getMessage();
    $all_rentals = [];
}

// Séparer les emprunts par statut réel
$active_rentals = array_filter($all_rentals, function ($rental) {
    return $rental['real_status'] === 'En cours';
});

$overdue_rentals = array_filter($all_rentals, function ($rental) {
    return $rental['real_status'] === 'En retard';
});

$returned_rentals = array_filter($all_rentals, function ($rental) {
    return $rental['statut_emprunt'] === 'Retourné';
});

$lost_rentals = array_filter($all_rentals, function ($rental) {
    return $rental['statut_emprunt'] === 'Perdu';
});

// Mettre à jour automatiquement le statut des livres en retard (après avoir récupéré $all_rentals et filtré $overdue_rentals)
// Note: Cette mise à jour ne se verra pas immédiatement sur le dashboard sans rechargement, car elle a lieu après la récupération des données pour l'affichage.
// Pour une mise à jour immédiate, vous devriez re-fetch les $all_rentals après cette opération, ou mieux,
// faire cette mise à jour dans un cron job ou avant de récupérer les données pour le dashboard.
// Pour l'instant, je le laisse ici car il était dans votre code, mais c'est une considération de design.
if (!empty($overdue_rentals)) { // Utilise $overdue_rentals qui vient de $all_rentals fraîchement récupérés
    $overdueIds = array_column($overdue_rentals, 'id_emprunt');
    // Éviter l'erreur si $overdueIds est vide
    if (!empty($overdueIds)) {
        $placeholders = str_repeat('?,', count($overdueIds) - 1) . '?';
        try {
            $stmt = $pdo->prepare("UPDATE emprunts SET statut_emprunt = 'En retard' WHERE id_emprunt IN ($placeholders) AND statut_emprunt = 'En cours'");
            $stmt->execute($overdueIds);
        } catch (Exception $e) {
            // Gérer l'erreur de mise à jour si nécessaire
            error_log("Erreur lors de la mise à jour des statuts 'En retard': " . $e->getMessage());
        }
    }
}


// Récupérer les activités récentes (si la table existe)
$recent_activities = [];
try {
    $stmt = $pdo->prepare("
        SELECT 
            al.action,
            al.description,
            al.date_action,
            'Admin' as admin_name
        FROM admin_logs al
        ORDER BY al.date_action DESC
        LIMIT 10
    ");
    $stmt->execute();
    $recent_activities = $stmt->fetchAll();
} catch (Exception $e) {
    // Table admin_logs n'existe pas encore
    $recent_activities = [];
}

// Fonction utilitaire pour formater les images
function getBookImage($imageFilename)
{
    // Si le nom du fichier est vide ou null
    if (empty($imageFilename)) {
        return 'https://via.placeholder.com/100x150/4A5568/FFFFFF?text=Livre'; // Image par défaut
    }

    // Le chemin relatif depuis la racine du document web vers le dossier des images
    // Assurez-vous que ce chemin est CORRECT par rapport à l'emplacement de vos images
    // Par exemple, si votre dossier "assets" est à la racine de votre site, et que ce fichier PHP est aussi à la racine,
    // alors le chemin relatif sera bien /assets/images/livres/
    // Si votre fichier PHP est dans un sous-dossier, disons 'admin/', et 'assets' est à la racine,
    // alors le chemin serait '/assets/images/livres/' (chemin absolu par rapport à la racine du site)
    // ou '../assets/images/livres/' (chemin relatif à 'admin/')
    // Je préfère le chemin absolu / pour la robustesse.
    return '/assets/images/livres/' . htmlspecialchars($imageFilename);
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BiblioIslam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>

<body class="bg-gray-50 min-h-screen">

    <?php include 'admin_header.php'; ?>

    <?php if ($success_message): ?>
        <div
            class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2 animate-pulse">
            <i class="fas fa-check-circle"></i>
            <span><?= htmlspecialchars($success_message) ?></span>
        </div>
        <script>
            setTimeout(() => document.querySelector('.bg-green-500').remove(), 5000);
        </script>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div
            class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= htmlspecialchars($error_message) ?></span>
        </div>
        <script>
            setTimeout(() => document.querySelector('.bg-red-500').remove(), 7000);
        </script>
    <?php endif; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Emprunts</p>
                        <p class="text-3xl font-bold text-gray-900"><?= number_format($stats['total_emprunts']) ?></p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-book text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Emprunts Actifs</p>
                        <p class="text-3xl font-bold text-green-600"><?= number_format($stats['emprunts_actifs']) ?></p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-clock text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">En Retard</p>
                        <p class="text-3xl font-bold text-red-600"><?= number_format($stats['emprunts_retard']) ?></p>
                    </div>
                    <div class="p-3 bg-red-100 rounded-full">
                        <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Retournés</p>
                        <p class="text-3xl font-bold text-purple-600"><?= number_format($stats['emprunts_rendus']) ?>
                        </p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-full">
                        <i class="fas fa-check-circle text-purple-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Utilisateurs Actifs</p>
                        <p class="text-3xl font-bold text-yellow-600">
                            <?= number_format($stats['utilisateurs_actifs']) ?></p>
                    </div>
                    <div class="p-3 bg-yellow-100 rounded-full">
                        <i class="fas fa-users text-yellow-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Amendes</p>
                        <p class="text-3xl font-bold text-orange-600"><?= number_format($stats['total_amendes']) ?><span
                                class="text-sm">F</span></p>
                    </div>
                    <div class="p-3 bg-orange-100 rounded-full">
                        <i class="fas fa-money-bill-wave text-orange-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6">
                    <button
                        class="tab-button py-4 px-2 border-b-2 border-green-600 text-green-600 font-semibold transition-colors"
                        data-tab="active">
                        <i class="fas fa-clock mr-2"></i>
                        Emprunts Actifs
                        <span
                            class="ml-2 bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded-full"><?= count($active_rentals) ?></span>
                    </button>
                    <button
                        class="tab-button py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-red-600 font-semibold transition-colors"
                        data-tab="overdue">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        En Retard
                        <span
                            class="ml-2 bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded-full"><?= count($overdue_rentals) ?></span>
                    </button>
                    <button
                        class="tab-button py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-purple-600 font-semibold transition-colors"
                        data-tab="returned">
                        <i class="fas fa-check-circle mr-2"></i>
                        Retournés
                        <span
                            class="ml-2 bg-purple-100 text-purple-800 text-xs font-bold px-2 py-1 rounded-full"><?= count($returned_rentals) ?></span>
                    </button>
                    <button
                        class="tab-button py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-600 font-semibold transition-colors"
                        data-tab="lost">
                        <i class="fas fa-search mr-2"></i>
                        Perdus
                        <span
                            class="ml-2 bg-gray-100 text-gray-800 text-xs font-bold px-2 py-1 rounded-full"><?= count($lost_rentals) ?></span>
                    </button>
                    <button
                        class="tab-button py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-blue-600 font-semibold transition-colors"
                        data-tab="statistics">
                        <i class="fas fa-chart-bar mr-2"></i>
                        Statistiques
                    </button>
                </nav>
            </div>

            <div class="p-6 border-b border-gray-100">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="relative flex-1 max-w-md">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="searchInput" placeholder="Rechercher par nom, livre, ISBN..."
                            class="search-box block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div class="flex items-center space-x-3">
                        <select id="filterStatus"
                            class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">Tous les statuts</option>
                            <option value="En cours">En cours</option>
                            <option value="En retard">En retard</option>
                            <option value="Retourné">Retourné</option>
                            <option value="Perdu">Perdu</option>
                        </select>
                        <a href="export_rentals.php"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors flex items-center space-x-2 no-underline">
                            <i class="fas fa-download"></i>
                            <span>Exporter CSV</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div id="active" class="tab-content active">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Emprunts Actifs</h3>
                        <div class="text-sm text-gray-500">
                            <?= count($active_rentals) ?> emprunt(s) en cours
                        </div>
                    </div>

                    <?php if (empty($active_rentals)): ?>
                        <div class="text-center py-12">
                            <i class="fas fa-book-open text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg">Aucun emprunt actif pour le moment</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Livre</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Emprunteur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Dates</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Statut</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Amende</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Remarques</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Renouvellements</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($active_rentals as $rental): // Utilisez $active_rentals ici 
                                    ?>
                                        <tr
                                            class="<?= $rental['days_remaining'] <= 3 && $rental['days_remaining'] >= 0 ? 'bg-yellow-50' : '' ?>">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center space-x-4">
                                                    <img src="../assets/images/livres/<?= getBookImage($rental['image_filename']) ?>"
                                                        alt="<?= htmlspecialchars($rental['book_title']) ?>"
                                                        class="h-10 w-10 object-cover rounded-full">
                                                    <div>
                                                        <h4 class="text-sm font-semibold text-gray-900">
                                                            <?= htmlspecialchars($rental['book_title']) ?></h4>
                                                        <p class="text-xs text-gray-500">
                                                            <?= htmlspecialchars($rental['book_title_arabic']) ?></p>
                                                        <p class="text-xs text-gray-400">ISBN:
                                                            <?= htmlspecialchars($rental['isbn']) ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <p class="text-sm font-semibold text-gray-900">
                                                    <?= htmlspecialchars($rental['user_full_name']) ?></p>
                                                <p class="text-xs text-gray-500"><?= htmlspecialchars($rental['user_email']) ?>
                                                </p>
                                                <p class="text-xs text-gray-400"><?= htmlspecialchars($rental['user_phone']) ?>
                                                </p>
                                                <p class="text-xs text-gray-400">
                                                    <?= htmlspecialchars($rental['type_utilisateur']) ?></p>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <p class="text-sm text-gray-600">Emprunté le
                                                    <?= date('d/m/Y', strtotime($rental['date_emprunt'])) ?></p>
                                                <p class="text-sm text-gray-600">Retour prévu le
                                                    <?= date('d/m/Y', strtotime($rental['date_retour_prevue'])) ?></p>
                                                <?php if ($rental['date_retour_effective']): ?>
                                                    <p class="text-sm text-gray-500">Retour effectué le
                                                        <?= date('d/m/Y', strtotime($rental['date_retour_effective'])) ?></p>
                                                <?php endif; ?>
                                                <?php if ($rental['days_remaining'] < 0): ?>
                                                    <p class="text-sm text-red-600">
                                                        <strong>En retard de <?= abs($rental['days_remaining']) ?> jour(s)</strong>
                                                    </p>
                                                <?php elseif ($rental['days_remaining'] <= 3 && $rental['days_remaining'] > 0): ?>
                                                    <p class="text-sm text-orange-500">
                                                        <strong>Reste <?= $rental['days_remaining'] ?> jour(s)</strong>
                                                    </p>
                                                <?php else: ?>
                                                    <p class="text-sm text-green-600">
                                                        Reste <?= $rental['days_remaining'] ?> jour(s)</p>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span
                                                    class="status-badge status-<?= strtolower(str_replace(' ', '-', $rental['real_status'])) ?>">
                                                    <?= htmlspecialchars($rental['real_status']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?= number_format($rental['amende'], 2) ?> F
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= !empty($rental['remarques']) ? htmlspecialchars($rental['remarques']) : 'N/A' ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= $rental['nombre_renouvellements'] ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex flex-col space-y-2">
                                                    <button
                                                        onclick="openUpdateStatusModal(<?= $rental['id_emprunt'] ?>, '<?= htmlspecialchars($rental['statut_emprunt']) ?>', '<?= htmlspecialchars($rental['remarques']) ?>')"
                                                        class="text-blue-600 hover:text-blue-900 font-bold py-1 px-3 rounded-md border border-blue-600 hover:bg-blue-50 transition duration-300">
                                                        Modifier Statut
                                                    </button>
                                                    <button
                                                        onclick="openAddFineModal(<?= $rental['id_emprunt'] ?>, '<?= htmlspecialchars($rental['user_full_name']) ?>', '<?= htmlspecialchars($rental['book_title']) ?>')"
                                                        class="text-orange-600 hover:text-orange-900 font-bold py-1 px-3 rounded-md border border-orange-600 hover:bg-orange-50 transition duration-300">
                                                        Ajouter Amende
                                                    </button>
                                                    <?php if ($rental['statut_emprunt'] === 'En cours' || $rental['statut_emprunt'] === 'En retard'): ?>
                                                        <button
                                                            onclick="openExtendRentalModal(<?= $rental['id_emprunt'] ?>, '<?= htmlspecialchars($rental['user_full_name']) ?>', '<?= htmlspecialchars($rental['book_title']) ?>')"
                                                            class="text-green-600 hover:text-green-900 font-bold py-1 px-3 rounded-md border border-green-600 hover:bg-green-50 transition duration-300">
                                                            Prolonger
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <div id="overdue" class="tab-content hidden">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Emprunts En Retard</h3>
                        <div class="text-sm text-gray-500">
                            <?= count($overdue_rentals) ?> emprunt(s) en retard
                        </div>
                    </div>
                    <?php if (empty($overdue_rentals)): ?>
                        <div class="text-center py-12">
                            <i class="fas fa-frown text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg">Aucun emprunt en retard pour le moment. Tout est en ordre !</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Livre</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Emprunteur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Dates</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Statut</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Amende</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Remarques</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Renouvellements</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($overdue_rentals as $rental): ?>
                                        <tr class="bg-red-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center space-x-4">
                                                    <img src="<?= getBookImage($rental['image_filename']) ?>"
                                                        alt="<?= htmlspecialchars($rental['book_title']) ?>"
                                                        class="h-10 w-10 object-cover rounded-full">
                                                    <div>
                                                        <h4 class="text-sm font-semibold text-gray-900">
                                                            <?= htmlspecialchars($rental['book_title']) ?></h4>
                                                        <p class="text-xs text-gray-500">
                                                            <?= htmlspecialchars($rental['book_title_arabic']) ?></p>
                                                        <p class="text-xs text-gray-400">ISBN:
                                                            <?= htmlspecialchars($rental['isbn']) ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <p class="text-sm font-semibold text-gray-900">
                                                    <?= htmlspecialchars($rental['user_full_name']) ?></p>
                                                <p class="text-xs text-gray-500"><?= htmlspecialchars($rental['user_email']) ?>
                                                </p>
                                                <p class="text-xs text-gray-400"><?= htmlspecialchars($rental['user_phone']) ?>
                                                </p>
                                                <p class="text-xs text-gray-400">
                                                    <?= htmlspecialchars($rental['type_utilisateur']) ?></p>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <p class="text-sm text-gray-600">Emprunté le
                                                    <?= date('d/m/Y', strtotime($rental['date_emprunt'])) ?></p>
                                                <p class="text-sm text-gray-600">Retour prévu le
                                                    <?= date('d/m/Y', strtotime($rental['date_retour_prevue'])) ?></p>
                                                <p class="text-sm text-red-600">
                                                    <strong>En retard de <?= $rental['days_overdue'] ?> jour(s)</strong>
                                                </p>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="status-badge status-en-retard">
                                                    <?= htmlspecialchars($rental['real_status']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?= number_format($rental['amende'], 2) ?> F
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= !empty($rental['remarques']) ? htmlspecialchars($rental['remarques']) : 'N/A' ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= $rental['nombre_renouvellements'] ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex flex-col space-y-2">
                                                    <button
                                                        onclick="openUpdateStatusModal(<?= $rental['id_emprunt'] ?>, '<?= htmlspecialchars($rental['statut_emprunt']) ?>', '<?= htmlspecialchars($rental['remarques']) ?>')"
                                                        class="text-blue-600 hover:text-blue-900 font-bold py-1 px-3 rounded-md border border-blue-600 hover:bg-blue-50 transition duration-300">
                                                        Modifier Statut
                                                    </button>
                                                    <button
                                                        onclick="openAddFineModal(<?= $rental['id_emprunt'] ?>, '<?= htmlspecialchars($rental['user_full_name']) ?>', '<?= htmlspecialchars($rental['book_title']) ?>')"
                                                        class="text-orange-600 hover:text-orange-900 font-bold py-1 px-3 rounded-md border border-orange-600 hover:bg-orange-50 transition duration-300">
                                                        Ajouter Amende
                                                    </button>
                                                    <button
                                                        onclick="openExtendRentalModal(<?= $rental['id_emprunt'] ?>, '<?= htmlspecialchars($rental['user_full_name']) ?>', '<?= htmlspecialchars($rental['book_title']) ?>')"
                                                        class="text-green-600 hover:text-green-900 font-bold py-1 px-3 rounded-md border border-green-600 hover:bg-green-50 transition duration-300">
                                                        Prolonger
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <div id="returned" class="tab-content hidden">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Emprunts Retournés</h3>
                        <div class="text-sm text-gray-500">
                            <?= count($returned_rentals) ?> emprunt(s) retourné(s)
                        </div>
                    </div>
                    <?php if (empty($returned_rentals)): ?>
                        <div class="text-center py-12">
                            <i class="fas fa-undo-alt text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg">Aucun emprunt retourné enregistré.</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Livre</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Emprunteur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Dates</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Statut</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Amende</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Remarques</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Renouvellements</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($returned_rentals as $rental): ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center space-x-4">
                                                    <img src="<?= getBookImage($rental['image_filename']) ?>"
                                                        alt="<?= htmlspecialchars($rental['book_title']) ?>"
                                                        class="h-10 w-10 object-cover rounded-full">
                                                    <div>
                                                        <h4 class="text-sm font-semibold text-gray-900">
                                                            <?= htmlspecialchars($rental['book_title']) ?></h4>
                                                        <p class="text-xs text-gray-500">
                                                            <?= htmlspecialchars($rental['book_title_arabic']) ?></p>
                                                        <p class="text-xs text-gray-400">ISBN:
                                                            <?= htmlspecialchars($rental['isbn']) ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <p class="text-sm font-semibold text-gray-900">
                                                    <?= htmlspecialchars($rental['user_full_name']) ?></p>
                                                <p class="text-xs text-gray-500"><?= htmlspecialchars($rental['user_email']) ?>
                                                </p>
                                                <p class="text-xs text-gray-400"><?= htmlspecialchars($rental['user_phone']) ?>
                                                </p>
                                                <p class="text-xs text-gray-400">
                                                    <?= htmlspecialchars($rental['type_utilisateur']) ?></p>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <p class="text-sm text-gray-600">Emprunté le
                                                    <?= date('d/m/Y', strtotime($rental['date_emprunt'])) ?></p>
                                                <p class="text-sm text-gray-600">Retour prévu le
                                                    <?= date('d/m/Y', strtotime($rental['date_retour_prevue'])) ?></p>
                                                <p class="text-sm text-gray-500">Retour effectué le
                                                    <?= date('d/m/Y', strtotime($rental['date_retour_effective'])) ?></p>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="status-badge status-retourne">
                                                    <?= htmlspecialchars($rental['real_status']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?= number_format($rental['amende'], 2) ?> F
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= !empty($rental['remarques']) ? htmlspecialchars($rental['remarques']) : 'N/A' ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= $rental['nombre_renouvellements'] ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <div id="lost" class="tab-content hidden">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Emprunts Perdus</h3>
                        <div class="text-sm text-gray-500">
                            <?= count($lost_rentals) ?> emprunt(s) marqué(s) comme perdu(s)
                        </div>
                    </div>
                    <?php if (empty($lost_rentals)): ?>
                        <div class="text-center py-12">
                            <i class="fas fa-question-circle text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg">Aucun emprunt marqué comme perdu.</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Livre</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Emprunteur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Dates</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Statut</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Amende</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Remarques</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Renouvellements</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($lost_rentals as $rental): ?>
                                        <tr class="bg-gray-100">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center space-x-4">
                                                    <img src="<?= getBookImage($rental['image_filename']) ?>"
                                                        alt="<?= htmlspecialchars($rental['book_title']) ?>"
                                                        class="h-10 w-10 object-cover rounded-full">
                                                    <div>
                                                        <h4 class="text-sm font-semibold text-gray-900">
                                                            <?= htmlspecialchars($rental['book_title']) ?></h4>
                                                        <p class="text-xs text-gray-500">
                                                            <?= htmlspecialchars($rental['book_title_arabic']) ?></p>
                                                        <p class="text-xs text-gray-400">ISBN:
                                                            <?= htmlspecialchars($rental['isbn']) ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <p class="text-sm font-semibold text-gray-900">
                                                    <?= htmlspecialchars($rental['user_full_name']) ?></p>
                                                <p class="text-xs text-gray-500"><?= htmlspecialchars($rental['user_email']) ?>
                                                </p>
                                                <p class="text-xs text-gray-400"><?= htmlspecialchars($rental['user_phone']) ?>
                                                </p>
                                                <p class="text-xs text-gray-400">
                                                    <?= htmlspecialchars($rental['type_utilisateur']) ?></p>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <p class="text-sm text-gray-600">Emprunté le
                                                    <?= date('d/m/Y', strtotime($rental['date_emprunt'])) ?></p>
                                                <p class="text-sm text-gray-600">Retour prévu le
                                                    <?= date('d/m/Y', strtotime($rental['date_retour_prevue'])) ?></p>
                                                <?php if ($rental['date_retour_effective']): ?>
                                                    <p class="text-sm text-gray-500">Retour effectué le
                                                        <?= date('d/m/Y', strtotime($rental['date_retour_effective'])) ?></p>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="status-badge status-perdu">
                                                    <?= htmlspecialchars($rental['real_status']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?= number_format($rental['amende'], 2) ?> F
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= !empty($rental['remarques']) ? htmlspecialchars($rental['remarques']) : 'N/A' ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= $rental['nombre_renouvellements'] ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <div id="statistics" class="tab-content hidden">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Statistiques Détaillées</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Emprunts par Catégorie (Top 5)</h4>
                            <?php if (empty($stats['categories_populaires'])): ?>
                                <p class="text-gray-500">Aucune donnée de catégorie disponible.</p>
                            <?php else: ?>
                                <ul class="list-disc list-inside text-gray-700 space-y-2">
                                    <?php foreach ($stats['categories_populaires'] as $category): ?>
                                        <li class="flex justify-between items-center bg-gray-50 p-3 rounded-md">
                                            <span><?= htmlspecialchars($category['nom_categorie'] ?? 'Non catégorisé') ?></span>
                                            <span class="font-bold text-blue-700"><?= $category['nombre_emprunts'] ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>

                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Activités Récentes des Administrateurs
                            </h4>
                            <?php if (empty($recent_activities)): ?>
                                <p class="text-gray-500">Aucune activité récente enregistrée.</p>
                            <?php else: ?>
                                <ul class="space-y-4">
                                    <?php foreach ($recent_activities as $activity): ?>
                                        <li class="bg-gray-50 p-4 rounded-md shadow-sm border border-gray-100">
                                            <p class="text-sm font-semibold text-gray-900">
                                                <?= htmlspecialchars($activity['action']) ?></p>
                                            <p class="text-xs text-gray-600"><?= htmlspecialchars($activity['description']) ?>
                                            </p>
                                            <p class="text-xs text-gray-400 mt-1">
                                                <i class="far fa-clock mr-1"></i>
                                                <?= date('d/m/Y H:i', strtotime($activity['date_action'])) ?>
                                            </p>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="updateStatusModal"
        class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md">
            <h3 class="text-xl font-bold mb-4">Modifier le Statut de l'Emprunt</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="update_rental_status">
                <input type="hidden" id="modalRentalId" name="rental_id">

                <div class="mb-4">
                    <label for="newStatus" class="block text-gray-700 text-sm font-bold mb-2">Nouveau Statut:</label>
                    <select id="newStatus" name="new_status"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required>
                        <option value="En cours">En cours</option>
                        <option value="Retourné">Retourné</option>
                        <option value="En retard">En retard</option>
                        <option value="Perdu">Perdu</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="remarks" class="block text-gray-700 text-sm font-bold mb-2">Remarques:</label>
                    <textarea id="remarks" name="remarks" rows="3"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                </div>
                <div class="flex items-center justify-between">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Mettre à jour
                    </button>
                    <button type="button" onclick="closeUpdateStatusModal()"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="addFineModal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md">
            <h3 class="text-xl font-bold mb-4">Ajouter une Amende</h3>
            <p class="text-gray-700 mb-4">Pour : <span id="fineUserName" class="font-semibold"></span> - <span
                    id="fineBookTitle" class="font-semibold"></span></p>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add_fine">
                <input type="hidden" id="fineRentalId" name="rental_id">

                <div class="mb-4">
                    <label for="fineAmount" class="block text-gray-700 text-sm font-bold mb-2">Montant de
                        l'amende (F):</label>
                    <input type="number" step="0.01" id="fineAmount" name="fine_amount"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required min="0">
                </div>
                <div class="mb-6">
                    <label for="fineReason" class="block text-gray-700 text-sm font-bold mb-2">Raison de
                        l'amende:</label>
                    <textarea id="fineReason" name="fine_reason" rows="3"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                </div>
                <div class="flex items-center justify-between">
                    <button type="submit"
                        class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Ajouter l'amende
                    </button>
                    <button type="button" onclick="closeAddFineModal()"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="extendRentalModal"
        class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md">
            <h3 class="text-xl font-bold mb-4">Prolonger l'Emprunt</h3>
            <p class="text-gray-700 mb-4">Pour : <span id="extendUserName" class="font-semibold"></span> - <span
                    id="extendBookTitle" class="font-semibold"></span></p>
            <form method="POST" action="">
                <input type="hidden" name="action" value="extend_rental">
                <input type="hidden" id="extendRentalId" name="rental_id">

                <div class="mb-4">
                    <label for="extensionDays" class="block text-gray-700 text-sm font-bold mb-2">Nombre de jours à
                        prolonger:</label>
                    <input type="number" id="extensionDays" name="extension_days"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required min="1" value="7">
                </div>
                <div class="flex items-center justify-between">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Prolonger l'emprunt
                    </button>
                    <button type="button" onclick="closeExtendRentalModal()"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const tab = button.dataset.tab;

                    tabButtons.forEach(btn => {
                        btn.classList.remove('border-green-600', 'text-green-600');
                        btn.classList.add('border-transparent', 'text-gray-500');
                        // Reset hover classes for other tabs
                        btn.classList.remove('hover:text-red-600', 'hover:text-purple-600',
                            'hover:text-gray-600', 'hover:text-blue-600');

                        // Apply specific hover based on original data-tab
                        if (btn.dataset.tab === 'active') btn.classList.add(
                            'hover:text-green-600');
                        else if (btn.dataset.tab === 'overdue') btn.classList.add(
                            'hover:text-red-600');
                        else if (btn.dataset.tab === 'returned') btn.classList.add(
                            'hover:text-purple-600');
                        else if (btn.dataset.tab === 'lost') btn.classList.add(
                            'hover:text-gray-600');
                        else if (btn.dataset.tab === 'statistics') btn.classList.add(
                            'hover:text-blue-600');
                    });


                    button.classList.add('border-green-600', 'text-green-600');
                    button.classList.remove('border-transparent', 'text-gray-500');

                    tabContents.forEach(content => {
                        content.classList.add('hidden');
                    });

                    document.getElementById(tab).classList.remove('hidden');
                });
            });

            // Initial active tab setup
            const initialTab = document.querySelector('.tab-button[data-tab="active"]');
            if (initialTab) {
                initialTab.click();
            }

            // Search and Filter functionality
            const searchInput = document.getElementById('searchInput');
            const filterStatus = document.getElementById('filterStatus');

            function applyFilters() {
                const searchValue = searchInput.value.toLowerCase();
                const statusValue = filterStatus.value.toLowerCase();

                document.querySelectorAll('.tab-content table tbody tr').forEach(row => {
                    const bookTitle = row.querySelector('h4').textContent.toLowerCase();
                    const userName = row.querySelector('td:nth-child(2) p:first-child').textContent
                        .toLowerCase();
                    const isbn = row.querySelector('td:nth-child(1) p:nth-child(3)').textContent
                        .toLowerCase();
                    const status = row.querySelector('.status-badge').textContent.trim().toLowerCase();

                    const matchesSearch = bookTitle.includes(searchValue) ||
                        userName.includes(searchValue) ||
                        isbn.includes(searchValue);
                    const matchesStatus = statusValue === '' || status === statusValue ||
                        (statusValue === 'en cours' && status.includes('en cours')) ||
                        (statusValue === 'en retard' && status.includes(
                            'en retard')); // Adjust for "real_status" if needed

                    if (matchesSearch && matchesStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            searchInput.addEventListener('keyup', applyFilters);
            filterStatus.addEventListener('change', applyFilters);
        });


        // Modals
        function openUpdateStatusModal(rentalId, currentStatus, remarks) {
            document.getElementById('modalRentalId').value = rentalId;
            document.getElementById('newStatus').value = currentStatus;
            document.getElementById('remarks').value = remarks;
            document.getElementById('updateStatusModal').classList.remove('hidden');
        }

        function closeUpdateStatusModal() {
            document.getElementById('updateStatusModal').classList.add('hidden');
        }

        function openAddFineModal(rentalId, userName, bookTitle) {
            document.getElementById('fineRentalId').value = rentalId;
            document.getElementById('fineUserName').textContent = userName;
            document.getElementById('fineBookTitle').textContent = bookTitle;
            document.getElementById('addFineModal').classList.remove('hidden');
        }

        function closeAddFineModal() {
            document.getElementById('addFineModal').classList.add('hidden');
        }

        function openExtendRentalModal(rentalId, userName, bookTitle) {
            document.getElementById('extendRentalId').value = rentalId;
            document.getElementById('extendUserName').textContent = userName;
            document.getElementById('extendBookTitle').textContent = bookTitle;
            document.getElementById('extendRentalModal').classList.remove('hidden');
        }

        function closeExtendRentalModal() {
            document.getElementById('extendRentalModal').classList.add('hidden');
        }

        // Export data functionality (basic example)
        function exportData() {
            alert('La fonction d\'exportation sera implémentée ici. Vous pouvez générer un CSV ou PDF.');
            // Implement actual data export logic (e.g., fetch data, format, and trigger download)
        }
    </script>
</body>

</html>