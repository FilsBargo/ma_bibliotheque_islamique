<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Configuration de la base de données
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

// Vérifier si un ID de location est fourni
if (!isset($_GET['rental_id']) || empty($_GET['rental_id'])) {
    $_SESSION['error_message'] = "ID de location manquant.";
    header('Location: my_rentals.php');
    exit();
}

$rentalId = $_GET['rental_id'];

// Récupérer les détails de la location
$stmt = $pdo->prepare("
    SELECT
        e.id_emprunt,
        e.date_emprunt,
        e.date_retour_prevue,
        e.statut_emprunt,
        e.amende,
        l.titre AS book_title,
        l.titre_arabe AS book_title_arabic,
        l.isbn,
        l.image AS image_url,
        l.description,
        a.nom_complet AS author_name,
        c.nom_categorie AS category_name,
        DATEDIFF(e.date_retour_prevue, CURDATE()) AS days_remaining,
        DATEDIFF(CURDATE(), e.date_retour_prevue) AS days_overdue
    FROM emprunts e
    JOIN livres l ON e.id_livre = l.id_livre
    LEFT JOIN auteurs a ON l.id_auteur = a.id_auteur
    LEFT JOIN categories c ON l.id_categorie = c.id_categorie
    WHERE e.id_emprunt = ? AND e.id_utilisateur = ? AND e.statut_emprunt IN ('En cours', 'En retard')
");
$stmt->execute([$rentalId, $userId]);
$rental = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rental) {
    $_SESSION['error_message'] = "Location introuvable ou déjà retournée.";
    header('Location: my_rentals.php');
    exit();
}

// Traitement du formulaire de retour
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_return'])) {
    try {
        $pdo->beginTransaction();

        // Calculer l'amende si le livre est en retard
        $amende = 0;
        $remarques = $_POST['remarques'] ?? '';
        $etat_livre = $_POST['etat_livre'] ?? 'Bon';

        if ($rental['days_overdue'] > 0) {
            // 500 FCFA par jour de retard
            $amende = $rental['days_overdue'] * 500;
        }

        // Amende supplémentaire selon l'état du livre
        if ($etat_livre === 'Abîmé') {
            $amende += 2000; // 2000 FCFA pour livre abîmé
        } elseif ($etat_livre === 'Très abîmé') {
            $amende += 5000; // 5000 FCFA pour livre très abîmé
        } elseif ($etat_livre === 'Perdu') {
            $amende += 15000; // 15000 FCFA pour livre perdu
        }

        // Mettre à jour le statut de location
        $stmt = $pdo->prepare("
            UPDATE emprunts 
            SET statut_emprunt = 'Rendu', 
                date_retour_effective = NOW(), 
                amende = ?,
                remarques = ?,
                etat_retour = ?
            WHERE id_emprunt = ? AND id_utilisateur = ?
        ");
        $stmt->execute([$amende, $remarques, $etat_livre, $rentalId, $userId]);

        // Mettre à jour la disponibilité du livre (sauf si perdu)
        if ($etat_livre !== 'Perdu') {
            $stmt = $pdo->prepare("
                UPDATE livres 
                SET exemplaires_disponibles = exemplaires_disponibles + 1 
                WHERE id_livre = (SELECT id_livre FROM emprunts WHERE id_emprunt = ?)
            ");
            $stmt->execute([$rentalId]);
        }

        $pdo->commit();

        // Message de succès
        $success_message = "Livre retourné avec succès !";
        if ($amende > 0) {
            $success_message .= " Une amende de {$amende} FCFA a été appliquée.";
        }
        $_SESSION['success_message'] = $success_message;

        header('Location: my_rentals.php');
        exit();
    } catch (Exception $e) {
        $pdo->rollback();
        $error_message = "Erreur lors du retour du livre : " . $e->getMessage();
    }
}

// Calcul des amendes potentielles
$potential_fine = 0;
if ($rental['days_overdue'] > 0) {
    $potential_fine = $rental['days_overdue'] * 500;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retour de Livre - BiblioIslam</title>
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
                    <a href="my_rentals.php"
                        class="bg-yellow-500 hover:bg-yellow-600 text-green-900 px-4 py-2 rounded-md font-medium transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Retour à mes locations
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <!-- Messages d'erreur -->
        <?php if (isset($error_message)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error_message) ?>
        </div>
        <?php endif; ?>

        <!-- Titre -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-undo mr-3 text-green-600"></i>Retour de Livre
            </h1>
            <p class="text-gray-600">Confirmez le retour de votre livre emprunté</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Informations du livre -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-book mr-2 text-blue-600"></i>Détails du Livre
                </h2>

                <div class="flex flex-col sm:flex-row">
                    <div class="sm:w-1/3 mb-4 sm:mb-0">
                        <img src="../assets/images/livres/<?= !empty($rental['image_url']) ? htmlspecialchars($rental['image_url']) : 'default.jpg' ?>"
                            alt="<?= htmlspecialchars($rental['book_title']) ?>"
                            class="w-full h-48 object-cover rounded-lg shadow-md">
                    </div>
                    <div class="sm:w-2/3 sm:pl-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">
                            <?= htmlspecialchars($rental['book_title']) ?>
                        </h3>
                        <?php if (!empty($rental['book_title_arabic'])): ?>
                        <p class="text-gray-600 mb-2 text-right" dir="rtl">
                            <?= htmlspecialchars($rental['book_title_arabic']) ?>
                        </p>
                        <?php endif; ?>

                        <div class="space-y-2 text-sm">
                            <p><strong>Auteur :</strong> <?= htmlspecialchars($rental['author_name']) ?></p>
                            <p><strong>Catégorie :</strong> <?= htmlspecialchars($rental['category_name']) ?></p>
                            <p><strong>ISBN :</strong> <?= htmlspecialchars($rental['isbn']) ?></p>
                        </div>

                        <?php if (!empty($rental['description'])): ?>
                        <div class="mt-3">
                            <p class="text-sm text-gray-600">
                                <?= htmlspecialchars(substr($rental['description'], 0, 150)) ?>
                                <?= strlen($rental['description']) > 150 ? '...' : '' ?>
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Informations de l'emprunt -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-calendar-alt mr-2 text-purple-600"></i>Informations de l'Emprunt
                </h2>

                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Date d'emprunt :</span>
                        <span
                            class="text-sm text-gray-900"><?= date('d/m/Y', strtotime($rental['date_emprunt'])) ?></span>
                    </div>

                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Date de retour prévue :</span>
                        <span
                            class="text-sm text-gray-900"><?= date('d/m/Y', strtotime($rental['date_retour_prevue'])) ?></span>
                    </div>

                    <div
                        class="flex justify-between items-center p-3 rounded-lg <?= $rental['days_remaining'] < 0 ? 'bg-red-50' : 'bg-green-50' ?>">
                        <span class="text-sm font-medium text-gray-700">Statut :</span>
                        <?php if ($rental['days_remaining'] < 0): ?>
                        <span class="text-sm font-medium text-red-700">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            En retard de <?= abs($rental['days_remaining']) ?> jour(s)
                        </span>
                        <?php else: ?>
                        <span class="text-sm font-medium text-green-700">
                            <i class="fas fa-check mr-1"></i>
                            <?= $rental['days_remaining'] ?> jour(s) restant(s)
                        </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($potential_fine > 0): ?>
                    <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                            <span class="text-sm font-medium text-red-700">Amende de retard</span>
                        </div>
                        <p class="text-sm text-red-600">
                            Une amende de <strong><?= $potential_fine ?> FCFA</strong> sera appliquée
                            (<?= $rental['days_overdue'] ?> jour(s) × 500 FCFA)
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Formulaire de retour -->
        <div class="bg-white rounded-lg shadow-lg p-6 mt-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">
                <i class="fas fa-clipboard-check mr-2 text-green-600"></i>Formulaire de Retour
            </h2>

            <form method="POST" onsubmit="return confirmReturn()">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- État du livre -->
                    <div>
                        <label for="etat_livre" class="block text-sm font-medium text-gray-700 mb-2">
                            État du livre <span class="text-red-500">*</span>
                        </label>
                        <select name="etat_livre" id="etat_livre" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            onchange="updateFine()">
                            <option value="Bon">Bon état</option>
                            <option value="Correct">État correct</option>
                            <option value="Abîmé">Abîmé (+2000 FCFA)</option>
                            <option value="Très abîmé">Très abîmé (+5000 FCFA)</option>
                            <option value="Perdu">Perdu (+15000 FCFA)</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">
                            Sélectionnez l'état actuel du livre
                        </p>
                    </div>

                    <!-- Amende totale -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Amende totale
                        </label>
                        <div class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg">
                            <span id="total_fine" class="font-bold text-lg text-red-600">
                                <?= $potential_fine ?> FCFA
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            Montant total à payer
                        </p>
                    </div>
                </div>

                <!-- Remarques -->
                <div class="mt-6">
                    <label for="remarques" class="block text-sm font-medium text-gray-700 mb-2">
                        Remarques ou commentaires
                    </label>
                    <textarea name="remarques" id="remarques" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        placeholder="Ajoutez des remarques concernant l'état du livre ou votre expérience de lecture..."></textarea>
                </div>

                <!-- Résumé du retour -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h3 class="font-medium text-blue-800 mb-2">
                        <i class="fas fa-info-circle mr-2"></i>Résumé du retour
                    </h3>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Livre: <strong><?= htmlspecialchars($rental['book_title']) ?></strong></li>
                        <li>• Date de retour: <strong><?= date('d/m/Y H:i') ?></strong></li>
                        <li id="fine_summary">• Amende: <strong><?= $potential_fine ?> FCFA</strong></li>
                        <li>• Le livre sera marqué comme retourné dans votre historique</li>
                    </ul>
                </div>

                <!-- Boutons d'action -->
                <div class="flex flex-col sm:flex-row gap-4 mt-8">
                    <button type="submit" name="confirm_return"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                        <i class="fas fa-check mr-2"></i>Confirmer le retour
                    </button>
                    <a href="my_rentals.php"
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium text-center transition-colors">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                </div>
            </form>
        </div>

        <!-- Informations sur les amendes -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-6">
            <h3 class="font-medium text-yellow-800 mb-2">
                <i class="fas fa-info-circle mr-2"></i>Barème des amendes
            </h3>
            <div class="text-sm text-yellow-700 grid grid-cols-1 md:grid-cols-2 gap-2">
                <p>• Retard: 500 FCFA par jour</p>
                <p>• Livre abîmé: +2000 FCFA</p>
                <p>• Livre très abîmé: +5000 FCFA</p>
                <p>• Livre perdu: +15000 FCFA</p>
            </div>
        </div>
    </div>

    <script>
    function updateFine() {
        const etatLivre = document.getElementById('etat_livre').value;
        const baseFine = <?= $potential_fine ?>;
        let additionalFine = 0;

        switch (etatLivre) {
            case 'Abîmé':
                additionalFine = 2000;
                break;
            case 'Très abîmé':
                additionalFine = 5000;
                break;
            case 'Perdu':
                additionalFine = 15000;
                break;
        }

        const totalFine = baseFine + additionalFine;
        document.getElementById('total_fine').textContent = totalFine + ' FCFA';
        document.getElementById('fine_summary').innerHTML = '• Amende: <strong>' + totalFine + ' FCFA</strong>';
    }

    function confirmReturn() {
        const etatLivre = document.getElementById('etat_livre').value;
        const totalFine = <?= $potential_fine ?> + getAdditionalFine(etatLivre);

        let message = "Êtes-vous sûr de vouloir retourner ce livre ?\n\n";
        message += "Livre: <?= htmlspecialchars($rental['book_title']) ?>\n";
        message += "État: " + etatLivre + "\n";

        if (totalFine > 0) {
            message += "Amende totale: " + totalFine + " FCFA\n";
        }

        message += "\nCette action est irréversible.";

        return confirm(message);
    }

    function getAdditionalFine(etat) {
        switch (etat) {
            case 'Abîmé':
                return 2000;
            case 'Très abîmé':
                return 5000;
            case 'Perdu':
                return 15000;
            default:
                return 0;
        }
    }
    </script>
</body>

</html>