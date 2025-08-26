<?php
require 'config.php';

if (!isset($_GET['id_livre'])) {
    die("Livre non spécifié.");
}

$id_livre = (int)$_GET['id_livre'];

// Récupération du livre
$stmt = $pdo->prepare("SELECT 
    l.*, 
    a.nom_complet AS auteur, 
    a.nom_arabe AS auteur_arabe, 
    c.nom_categorie AS categorie, 
    c.nom_arabe AS categorie_arabe 
FROM livres l
LEFT JOIN auteurs a ON l.id_auteur = a.id_auteur
LEFT JOIN categories c ON l.id_categorie = c.id_categorie
WHERE l.id_livre = ?");
$stmt->execute([$id_livre]);
$livre = $stmt->fetch();

if (!$livre) {
    die("Livre introuvable.");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Confirmation de location</title>
    <style>
    body {
        font-family: sans-serif;
        padding: 40px;
        background-color: #f4f4f4;
    }

    .card {
        max-width: 700px;
        margin: auto;
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
    }

    .book-image-container {
        text-align: center;
        margin-bottom: 20px;
    }

    .book-image {
        max-width: 200px;
        max-height: 300px;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    }

    .no-image {
        width: 200px;
        height: 300px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 1.2em;
        margin: 0 auto;
        border: 2px dashed #dee2e6;
    }

    .details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 20px;
    }

    .details div {
        margin-bottom: 10px;
    }

    .label {
        font-weight: bold;
        color: #555;
    }

    .actions {
        text-align: center;
        margin-top: 30px;
    }

    .btn {
        background: #28a745;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        font-size: 1em;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn:hover {
        background: #218838;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        font-size: 1em;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        margin-right: 10px;
        transition: background 0.3s;
    }

    .btn-secondary:hover {
        background: #545b62;
    }
    </style>
</head>

<body>
    <div class="card">
        <h2>Confirmer la location du livre</h2>

        <div class="book-image-container">
            <?php if ($livre['image'] && file_exists("../assets/images/livres/" . $livre['image'])): ?>
            <img src="../assets/images/livres/<?= htmlspecialchars($livre['image']) ?>"
                alt="<?= htmlspecialchars($livre['titre']) ?>" class="book-image">
            <?php else: ?>
            <div class="no-image">
                📖<br>Image non<br>disponible
            </div>
            <?php endif; ?>
        </div>

        <div class="details">
            <div><span class="label">Titre :</span> <?= htmlspecialchars($livre['titre']) ?></div>
            <div><span class="label">Titre arabe :</span> <?= htmlspecialchars($livre['titre_arabe']) ?></div>
            <div><span class="label">Auteur :</span> <?= htmlspecialchars($livre['auteur']) ?></div>
            <div><span class="label">Auteur arabe :</span> <?= htmlspecialchars($livre['auteur_arabe']) ?></div>
            <div><span class="label">Catégorie :</span> <?= htmlspecialchars($livre['categorie']) ?></div>
            <div><span class="label">Pages :</span> <?= htmlspecialchars($livre['nombre_pages']) ?></div>
            <div><span class="label">Volumes :</span> <?= htmlspecialchars($livre['nombre_volumes']) ?></div>
            <div><span class="label">Exemplaires :</span> <?= htmlspecialchars($livre['exemplaires_disponibles']) ?>
            </div>
            <div><span class="label">Prix location :</span>
                <?= $livre['prix_location'] == 0 ? 'Gratuit' : number_format($livre['prix_location'], 0, ',', ' ') . ' FCFA' ?>
            </div>
            <div><span class="label">État :</span> <?= htmlspecialchars($livre['etat_livre']) ?></div>
            <div style="grid-column: span 2;"><span class="label">Résumé :</span>
                <?= htmlspecialchars($livre['resume']) ?></div>
        </div>

        <div class="actions">
            <a href="livres.php" class="btn-secondary">← Retour à la liste</a>
            <form method="POST" action="traitement_location.php" style="display: inline;">
                <input type="hidden" name="id_livre" value="<?= $livre['id_livre'] ?>">
                <button type="submit" class="btn">✅ Confirmer la location</button>
            </form>
        </div>
    </div>
</body>

</html>