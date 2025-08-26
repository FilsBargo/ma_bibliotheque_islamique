<?php
// config.php - Configuration de la base de données
$host = 'localhost';
$dbname = 'bibliotheque_islamique'; // Remplacez par le nom de votre base
$username = 'root'; // Remplacez par votre nom d'utilisateur
$password = '70446100'; // Remplacez par votre mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Traitement de la location

if (isset($_POST['action'], $_POST['id_livre']) && $_POST['action'] === 'louer') {
    $id_livre = (int)$_POST['id_livre'];

    // Vérifier si le livre est disponible
    $stmt = $pdo->prepare("SELECT exemplaires_disponibles, statut FROM livres WHERE id_livre = ?");
    $stmt->execute([$id_livre]);
    $livre = $stmt->fetch();

    if ($livre && $livre['exemplaires_disponibles'] > 0 && $livre['statut'] === 'Disponible') {
        // Réduire le nombre d'exemplaires disponibles
        $stmt = $pdo->prepare("UPDATE livres SET exemplaires_disponibles = exemplaires_disponibles - 1 WHERE id_livre = ?");
        $stmt->execute([$id_livre]);

        // Si plus d'exemplaires, changer le statut
        if ($livre['exemplaires_disponibles'] == 1) {
            $stmt = $pdo->prepare("UPDATE livres SET statut = 'Emprunté' WHERE id_livre = ?");
            $stmt->execute([$id_livre]);
        }

        $message = "Livre loué avec succès !";
        $message_type = "success";
    } else {
        $message = "Ce livre n'est pas disponible pour la location.";
        $message_type = "error";
    }
}


// Récupération des livres avec filtres
$filter_categorie = $_GET['categorie'] ?? '';
$search = $_GET['search'] ?? '';

$sql = "SELECT 
    l.id_livre,
    l.titre,
    l.titre_arabe,
    l.nombre_pages,
    l.nombre_volumes,
    l.exemplaires_disponibles,
    l.prix_location,
    l.etat_livre,
    l.resume,
    l.mots_cles,
    l.statut,
    l.image,
    a.nom_complet AS auteur,
    a.nom_arabe AS auteur_arabe,
    c.nom_categorie AS categorie,
    c.nom_arabe AS categorie_arabe
FROM livres l
LEFT JOIN auteurs a ON l.id_auteur = a.id_auteur
LEFT JOIN categories c ON l.id_categorie = c.id_categorie";

$conditions = [];
$params = [];

if ($filter_categorie) {
    $conditions[] = "c.nom_categorie = ?";
    $params[] = $filter_categorie;
}

if ($search) {
    $conditions[] = "(l.titre LIKE ? OR l.titre_arabe LIKE ? OR a.nom_complet LIKE ? OR l.mots_cles LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
}

if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY l.date_acquisition DESC, l.titre ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$livres = $stmt->fetchAll();

// Récupération des catégories pour le filtre
$stmt = $pdo->query("SELECT DISTINCT nom_categorie FROM categories ORDER BY nom_categorie");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque Islamique - Location de Livres</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .filters {
            padding: 20px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9em;
        }

        .filter-group select,
        .filter-group input {
            padding: 8px 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            background: white;
            transition: border-color 0.3s;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-filter {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
            margin-top: 20px;
        }

        .btn-filter:hover {
            background: #5a6fd8;
        }

        .message {
            margin: 20px 30px;
            padding: 15px;
            border-radius: 8px;
            font-weight: 600;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            padding: 30px;
        }

        .book-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e9ecef;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .book-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: 1.2em;
            position: relative;
            overflow: hidden;
        }

        .book-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-content {
            padding: 20px;
        }

        .book-title {
            font-size: 1.3em;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
            line-height: 1.3;
        }

        .book-title-ar {
            font-size: 1.1em;
            color: #6c757d;
            margin-bottom: 10px;
            font-family: 'Amiri', serif;
            direction: rtl;
            text-align: right;
        }

        .book-author {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .book-category {
            background: #e3f2fd;
            color: #1976d2;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }

        .book-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 0.9em;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #f1f3f4;
        }

        .info-label {
            color: #6c757d;
            font-weight: 600;
        }

        .info-value {
            color: #2c3e50;
            font-weight: 500;
        }

        .book-resume {
            color: #495057;
            font-size: 0.9em;
            line-height: 1.5;
            margin-bottom: 15px;
            max-height: 60px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .book-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .status-disponible {
            background: #d4edda;
            color: #155724;
        }

        .status-emprunte {
            background: #f8d7da;
            color: #721c24;
        }

        .book-price {
            font-size: 1.2em;
            font-weight: 700;
            color: #28a745;
        }

        .btn-rent {
            width: 100%;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-rent:hover:not(:disabled) {
            background: linear-gradient(135deg, #218838 0%, #1c7a6b 100%);
            transform: translateY(-2px);
        }

        .btn-rent:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }

        .no-books {
            text-align: center;
            padding: 60px 30px;
            color: #6c757d;
        }

        .no-books h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .books-grid {
                grid-template-columns: 1fr;
                padding: 20px;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-mosque text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold">
                Biblio<span class="text-yellow-300">Islam</span>
            </h1>
            <p>مكتبة إسلامية - Location de Livres Religieux</p>
        </div>

        <!-- Filtres -->
        <form method="GET" class="filters">
            <div class="filter-group">
                <label for="categorie">Catégorie</label>
                <select name="categorie" id="categorie">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['nom_categorie']) ?>"
                            <?= $filter_categorie === $cat['nom_categorie'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['nom_categorie']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="search">Rechercher</label>
                <input type="text" name="search" id="search" placeholder="Titre, auteur, mots-clés..."
                    value="<?= htmlspecialchars($search) ?>">
            </div>

            <button type="submit" class="btn-filter">🔍 Filtrer</button>
        </form>

        <!-- Messages -->
        <?php if (isset($message)): ?>
            <div class="message <?= $message_type ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Liste des livres -->
        <?php if (empty($livres)): ?>
            <div class="no-books">
                <h3>📚 Aucun livre trouvé</h3>
                <p>Essayez de modifier vos critères de recherche.</p>
            </div>
        <?php else: ?>
            <div class="books-grid">
                <?php foreach ($livres as $livre): ?>
                    <div class="book-card">
                        <div class="book-image">
                            <?php if ($livre['image'] && file_exists("../assets/images/livres/" . $livre['image'])): ?>
                                <img src="../assets/images/livres/<?= htmlspecialchars($livre['image']) ?>"
                                    alt="<?= htmlspecialchars($livre['titre']) ?>">
                            <?php else: ?>
                                📖 Image non disponible
                            <?php endif; ?>
                        </div>

                        <div class="book-content">
                            <h3 class="book-title"><?= htmlspecialchars($livre['titre']) ?></h3>
                            <?php if ($livre['titre_arabe']): ?>
                                <div class="book-title-ar"><?= htmlspecialchars($livre['titre_arabe']) ?></div>
                            <?php endif; ?>

                            <div class="book-author">
                                👤 <?= htmlspecialchars($livre['auteur']) ?>
                            </div>

                            <span class="book-category">
                                <?= htmlspecialchars($livre['categorie']) ?>
                            </span>

                            <div class="book-info">
                                <div class="info-item">
                                    <span class="info-label">Pages:</span>
                                    <span class="info-value"><?= $livre['nombre_pages'] ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Volumes:</span>
                                    <span class="info-value"><?= $livre['nombre_volumes'] ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Disponibles:</span>
                                    <span class="info-value"><?= $livre['exemplaires_disponibles'] ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">État:</span>
                                    <span class="info-value"><?= htmlspecialchars($livre['etat_livre']) ?></span>
                                </div>
                            </div>

                            <?php if ($livre['resume']): ?>
                                <div class="book-resume">
                                    <?= htmlspecialchars(substr($livre['resume'], 0, 150)) ?>...
                                </div>
                            <?php endif; ?>

                            <div class="book-status">
                                <span
                                    class="status-badge <?= $livre['statut'] === 'Disponible' ? 'status-disponible' : 'status-emprunte' ?>">
                                    <?= $livre['statut'] === 'Disponible' ? '✅ Disponible' : '❌ Emprunté' ?>
                                </span>

                                <div class="book-price">
                                    <?= $livre['prix_location'] == 0 ? 'Gratuit' : number_format($livre['prix_location'], 0, ',', ' ') . ' FCFA' ?>
                                </div>
                            </div>

                            <form method="GET" action="confirmation.php">
                                <input type="hidden" name="id_livre" value="<?= $livre['id_livre'] ?>">
                                <button type="submit" class="btn-rent"
                                    <?= ($livre['exemplaires_disponibles'] <= 0 || $livre['statut'] !== 'Disponible') ? 'disabled' : '' ?>>
                                    📚 Louer
                                </button>
                            </form>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Animation d'apparition des cartes
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.book-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s, transform 0.5s';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Confirmation avant location
        document.querySelectorAll('form').forEach(form => {
            if (form.querySelector('input[name="action"][value="louer"]')) {
                form.addEventListener('submit', function(e) {
                    const titre = this.closest('.book-card').querySelector('.book-title').textContent;
                    if (!confirm(Êtes - vous sûr de vouloir louer "${titre}" ? )) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
</body>

</html>