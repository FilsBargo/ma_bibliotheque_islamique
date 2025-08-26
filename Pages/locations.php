<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Configuration de la base de données (à adapter selon votre configuration)
$host = 'localhost';
$dbname = 'Bibliotheque_islamique';
$username = 'root';
$password = '70446100';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Utilisateur';

// Récupérer les messages de session
$success_message = $_SESSION['success_message'] ?? null;
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Fonction pour traiter les actions (retour de livre, renouvellement)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'return_book':
                $rentalId = $_POST['rental_id'];
                try {
                    $pdo->beginTransaction();

                    // Mettre à jour le statut de location
                    $stmt = $pdo->prepare("UPDATE emprunts SET statut_emprunt = 'Rendu', date_retour_effective = NOW() WHERE id_emprunt = ? AND id_utilisateur = ?");
                    $stmt->execute([$rentalId, $userId]);

                    // Mettre à jour la disponibilité du livre
                    $stmt = $pdo->prepare("UPDATE livres SET exemplaires_disponibles = exemplaires_disponibles + 1 WHERE id_livre = (SELECT id_livre FROM emprunts WHERE id_emprunt = ?)");
                    $stmt->execute([$rentalId]);

                    $pdo->commit();
                    $success_message = "Livre retourné avec succès !";
                } catch (Exception $e) {
                    $pdo->rollback();
                    $error_message = "Erreur lors du retour du livre.";
                }
                break;

            case 'extend_rental':
                $rentalId = $_POST['rental_id'];
                try {
                    // Prolonger la location de 14 jours
                    $stmt = $pdo->prepare("UPDATE emprunts SET date_retour_prevue = DATE_ADD(date_retour_prevue, INTERVAL 14 DAY) WHERE id_emprunt = ? AND id_utilisateur = ?");
                    $stmt->execute([$rentalId, $userId]);

                    $success_message = "Location prolongée de 14 jours !";
                } catch (Exception $e) {
                    $error_message = "Erreur lors de la prolongation.";
                }
                break;
        }
    }
}

// Récupérer les locations de l'utilisateur
$stmt = $pdo->prepare("
    SELECT
        e.id_emprunt,
        e.date_emprunt,
        e.date_retour_prevue,
        e.date_retour_effective,
        e.statut_emprunt,
        e.amende,
        e.remarques,
        l.titre AS book_title,
        l.titre_arabe AS book_title_arabic,
        a.nom_complet AS author_name,
        l.isbn,
        l.image AS image_url,
        c.nom_categorie AS category_name,
        DATEDIFF(e.date_retour_prevue, CURDATE()) AS days_remaining
    FROM emprunts e
    JOIN livres l ON e.id_livre = l.id_livre
    LEFT JOIN auteurs a ON l.id_auteur = a.id_auteur
    LEFT JOIN categories c ON l.id_categorie = c.id_categorie
    WHERE e.id_utilisateur = ?
    ORDER BY e.date_emprunt DESC
");
$stmt->execute([$userId]);
$rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Separate rentals by status
$activeRentals = array_filter($rentals, function ($rental) {
    return in_array($rental['statut_emprunt'], ['En cours', 'En retard']);
});

$returnedRentals = array_filter($rentals, function ($rental) {
    return $rental['statut_emprunt'] === 'Rendu';
});

$overdueRentals = array_filter($activeRentals, function ($rental) {
    return $rental['days_remaining'] < 0;
});

// Mettre à jour automatiquement le statut des livres en retard
if (!empty($overdueRentals)) {
    $overdueIds = array_column($overdueRentals, 'id_emprunt');
    $placeholders = str_repeat('?,', count($overdueIds) - 1) . '?';
    $stmt = $pdo->prepare("UPDATE emprunts SET statut_emprunt = 'En retard' WHERE id_emprunt IN ($placeholders) AND statut_emprunt = 'En cours'");
    $stmt->execute($overdueIds);
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Locations - BiblioIslam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    .gradient-bg {
        background: linear-gradient(135deg, #065f46 0%, #059669 100%);
    }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-green-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <a href="../index.php" class="flex items-center space-x-2 hover:text-yellow-300">
                        <i class="fas fa-mosque text-2xl"></i>
                        <h1 class="text-2xl font-bold">Biblio<span class="text-yellow-300">Islam</span></h1>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">Bienvenue, <?= htmlspecialchars($userName) ?></span>
                    <a href="../index.php"
                        class="bg-yellow-500 hover:bg-yellow-600 text-green-900 px-4 py-2 rounded-md font-medium transition-colors">
                        <i class="fas fa-home mr-2"></i>Retour à l'accueil
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <!-- Messages de succès/erreur -->
        <?php if ($success_message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($success_message) ?>
        </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error_message) ?>
        </div>
        <?php endif; ?>

        <!-- Titre et statistiques -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                <i class="fas fa-book-reader mr-3 text-green-600"></i>Mes Locations
            </h1>

            <!-- Statistiques rapides -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-book text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Locations actives</p>
                            <p class="text-2xl font-bold text-gray-800"><?= count($activeRentals) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">En retard</p>
                            <p class="text-2xl font-bold text-gray-800"><?= count($overdueRentals) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Livres rendus</p>
                            <p class="text-2xl font-bold text-gray-800"><?= count($returnedRentals) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-history text-purple-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Total locations</p>
                            <p class="text-2xl font-bold text-gray-800"><?= count($rentals) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglets -->
        <div class="mb-6">
            <nav class="flex space-x-8">
                <button onclick="showTab('active')" id="tab-active"
                    class="tab-button active border-b-2 border-green-600 text-green-600 pb-2 font-medium">
                    Locations actives (<?= count($activeRentals) ?>)
                </button>
                <button onclick="showTab('overdue')" id="tab-overdue"
                    class="tab-button text-gray-500 hover:text-gray-700 pb-2 font-medium">
                    En retard (<?= count($overdueRentals) ?>)
                </button>
                <button onclick="showTab('returned')" id="tab-returned"
                    class="tab-button text-gray-500 hover:text-gray-700 pb-2 font-medium">
                    Historique (<?= count($returnedRentals) ?>)
                </button>
            </nav>
        </div>

        <!-- Contenu des onglets -->

        <!-- Locations actives -->
        <div id="content-active" class="tab-content">
            <?php if (empty($activeRentals)): ?>
            <div class="text-center py-12">
                <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucune location active</h3>
                <p class="text-gray-500 mb-4">Vous n'avez actuellement aucun livre emprunté.</p>
                <a href="../index.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                    Découvrir nos livres
                </a>
            </div>
            <?php else: ?>
            <div class="grid gap-6">
                <?php foreach ($activeRentals as $rental): ?>
                <div
                    class="bg-white rounded-lg shadow-md p-6 border-l-4 <?= $rental['days_remaining'] < 0 ? 'border-red-500' : ($rental['days_remaining'] <= 3 ? 'border-yellow-500' : 'border-green-500') ?>">
                    <div class="flex flex-col md:flex-row">
                        <div class="md:w-1/4 mb-4 md:mb-0">
                            <img src="../assets/images/livres/<?= !empty($rental['image_url']) ? htmlspecialchars($rental['image_url']) : 'default.jpg' ?>"
                                alt="<?= htmlspecialchars($rental['book_title']) ?>"
                                class="w-full h-48 object-cover rounded-lg">
                        </div>
                        <div class="md:w-3/4 md:pl-6">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800 mb-1">
                                        <?= htmlspecialchars($rental['book_title']) ?>
                                    </h3>
                                    <?php if (!empty($rental['book_title_arabic'])): ?>
                                    <p class="text-gray-600 mb-1 text-right" dir="rtl">
                                        <?= htmlspecialchars($rental['book_title_arabic']) ?>
                                    </p>
                                    <?php endif; ?>
                                    <p class="text-gray-600 mb-2">par <?= htmlspecialchars($rental['author_name']) ?>
                                    </p>
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                        <?= htmlspecialchars($rental['category_name']) ?>
                                    </span>
                                </div>
                                <div class="text-right">
                                    <?php if ($rental['days_remaining'] < 0): ?>
                                    <span class="bg-red-100 text-red-800 text-sm px-3 py-1 rounded-full font-medium">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        En retard de <?= abs($rental['days_remaining']) ?> jour(s)
                                    </span>
                                    <?php elseif ($rental['days_remaining'] <= 3): ?>
                                    <span
                                        class="bg-yellow-100 text-yellow-800 text-sm px-3 py-1 rounded-full font-medium">
                                        <i class="fas fa-clock mr-1"></i>
                                        <?= $rental['days_remaining'] ?> jour(s) restant(s)
                                    </span>
                                    <?php else: ?>
                                    <span
                                        class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full font-medium">
                                        <i class="fas fa-check mr-1"></i>
                                        <?= $rental['days_remaining'] ?> jour(s) restant(s)
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-4">
                                <div>
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    <strong>Emprunté le :</strong>
                                    <?= date('d/m/Y', strtotime($rental['date_emprunt'])) ?>
                                </div>
                                <div>
                                    <i class="fas fa-calendar-times mr-2"></i>
                                    <strong>À rendre le :</strong>
                                    <?= date('d/m/Y', strtotime($rental['date_retour_prevue'])) ?>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="return_book">
                                    <input type="hidden" name="rental_id" value="<?= $rental['id_emprunt'] ?>">
                                    <button type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm"
                                        onclick="return confirm('Êtes-vous sûr de vouloir retourner ce livre ?')">
                                        <i class="fas fa-undo mr-2"></i>Retourner le livre
                                    </button>
                                </form>

                                <?php if ($rental['days_remaining'] > 0): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="extend_rental">
                                    <input type="hidden" name="rental_id" value="<?= $rental['id_emprunt'] ?>">
                                    <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                                        <i class="fas fa-plus mr-2"></i>Prolonger (14 jours)
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Locations en retard -->
        <div id="content-overdue" class="tab-content hidden">
            <?php if (empty($overdueRentals)): ?>
            <div class="text-center py-12">
                <i class="fas fa-smile text-6xl text-green-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucune location en retard</h3>
                <p class="text-gray-500">Félicitations ! Vous êtes à jour avec vos retours.</p>
            </div>
            <?php else: ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-red-600 mr-3"></i>
                    <div>
                        <h3 class="text-red-800 font-semibold">Attention - Livres en retard</h3>
                        <p class="text-red-700 text-sm">Vous avez <?= count($overdueRentals) ?> livre(s) en retard.
                            Veuillez les retourner rapidement.</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-6">
                <?php foreach ($overdueRentals as $rental): ?>
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                    <div class="flex flex-col md:flex-row">
                        <div class="md:w-1/4 mb-4 md:mb-0">
                            <img src="../assets/images/livres/<?= !empty($rental['image_url']) ? htmlspecialchars($rental['image_url']) : 'default.jpg' ?>"
                                alt="<?= htmlspecialchars($rental['book_title']) ?>"
                                class="w-full h-48 object-cover rounded-lg">
                        </div>
                        <div class="md:w-3/4 md:pl-6">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800 mb-1">
                                        <?= htmlspecialchars($rental['book_title']) ?>
                                    </h3>
                                    <?php if (!empty($rental['book_title_arabic'])): ?>
                                    <p class="text-gray-600 mb-1 text-right" dir="rtl">
                                        <?= htmlspecialchars($rental['book_title_arabic']) ?>
                                    </p>
                                    <?php endif; ?>
                                    <p class="text-gray-600 mb-2">par <?= htmlspecialchars($rental['author_name']) ?>
                                    </p>
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                        <?= htmlspecialchars($rental['category_name']) ?>
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="bg-red-100 text-red-800 text-sm px-3 py-1 rounded-full font-medium">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        En retard de <?= abs($rental['days_remaining']) ?> jour(s)
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-4">
                                <div>
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    <strong>Emprunté le :</strong>
                                    <?= date('d/m/Y', strtotime($rental['date_emprunt'])) ?>
                                </div>
                                <div>
                                    <i class="fas fa-calendar-times mr-2"></i>
                                    <strong>À rendre le :</strong>
                                    <?= date('d/m/Y', strtotime($rental['date_retour_prevue'])) ?>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="return_book">
                                    <input type="hidden" name="rental_id" value="<?= $rental['id_emprunt'] ?>">
                                    <button type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm"
                                        onclick="return confirm('Êtes-vous sûr de vouloir retourner ce livre ?')">
                                        <i class="fas fa-undo mr-2"></i>Retourner le livre
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Historique des locations -->
        <div id="content-returned" class="tab-content hidden">
            <?php if (empty($returnedRentals)): ?>
            <div class="text-center py-12">
                <i class="fas fa-history text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucun historique</h3>
                <p class="text-gray-500">Vous n'avez pas encore retourné de livres.</p>
            </div>
            <?php else: ?>
            <div class="grid gap-4">
                <?php foreach ($returnedRentals as $rental): ?>
                <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-gray-300">
                    <div class="flex items-center">
                        <img src="../assets/images/livres/<?= !empty($rental['image_url']) ? htmlspecialchars($rental['image_url']) : 'default.jpg' ?>"
                            alt="<?= htmlspecialchars($rental['book_title']) ?>"
                            class="w-16 h-20 object-cover rounded mr-4">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800"><?= htmlspecialchars($rental['book_title']) ?></h4>
                            <p class="text-sm text-gray-600">par <?= htmlspecialchars($rental['author_name']) ?></p>
                            <p class="text-xs text-gray-500">
                                Emprunté le <?= date('d/m/Y', strtotime($rental['date_emprunt'])) ?> -
                                Retourné le <?= date('d/m/Y', strtotime($rental['date_retour_effective'])) ?>
                            </p>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                            <?= htmlspecialchars($rental['statut_emprunt']) ?>
                        </span>
                        <?php if ($rental['amende'] > 0): ?>
                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full ml-2">
                            Amende : <?= htmlspecialchars($rental['amende']) ?> FCFA
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($rental['remarques'])): ?>
                        <div class="ml-4 text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            <?= htmlspecialchars($rental['remarques']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
    // Fonction pour afficher l'onglet sélectionné
    function showTab(tabName) {
        const tabs = document.querySelectorAll('.tab-content');
        const buttons = document.querySelectorAll('.tab-button');

        tabs.forEach(tab => {
            tab.classList.add('hidden');
        });

        buttons.forEach(button => {
            button.classList.remove('active', 'border-green-600', 'text-green-600');
            button.classList.add('text-gray-500', 'hover:text-gray-700');
        });

        document.getElementById(`content-${tabName}`).classList.remove('hidden');
        document.getElementById(`tab-${tabName}`).classList.add('active', 'border-green-600', 'text-green-600');
    }

    // Afficher l'onglet actif par défaut
    showTab('active');
    </script>
</body>

</html>