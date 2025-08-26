<?php
// Configuration de la base de données
$serveur = "localhost";
$utilisateur = "root"; // Modifier selon votre configuration
$motdepasse = "70446100"; // Modifier selon votre configuration
$basededonnees = "bibliotheque_islamique"; // Modifier selon votre nom de base

try {
    $pdo = new PDO("mysql:host=$serveur;dbname=$basededonnees;charset=utf8", $utilisateur, $motdepasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupération des auteurs avec le nombre de leurs œuvres (requête corrigée)
$requete = "
    SELECT 
        a.id_auteur,
        a.nom_complet,
        a.nom_arabe,
        a.kunya,
        a.titre_honorifique,
        a.specialite,
        a.lieu_naissance,
        a.date_naissance,
        a.date_deces,
        a.biographie,
        a.image,
        COALESCE(livre_count.nombre_oeuvres, 0) as nombre_oeuvres
    FROM auteurs a
    LEFT JOIN (
        SELECT 
            id_auteur, 
            COUNT(DISTINCT id_livre) as nombre_oeuvres
        FROM livres 
        GROUP BY id_auteur
    ) livre_count ON a.id_auteur = livre_count.id_auteur
    ORDER BY a.nom_complet
";

$stmt = $pdo->prepare($requete);
$stmt->execute();
$auteurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auteurs - Bibliothèque Islamique</title>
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
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .auteurs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .auteur-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .auteur-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .auteur-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid white;
            margin: 0 auto 15px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #2c3e50;
            overflow: hidden;
        }

        .auteur-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .nom-complet {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .nom-arabe {
            font-size: 1.1rem;
            opacity: 0.9;
            font-family: 'Arial Unicode MS', 'Tahoma', sans-serif;
            direction: rtl;
        }

        .titre-honorifique {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 10px;
            display: inline-block;
        }

        .card-body {
            padding: 25px;
        }

        .info-row {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: #3498db;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-weight: bold;
            color: #2c3e50;
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        .info-value {
            color: #666;
            font-size: 0.95rem;
        }

        .specialites {
            background: linear-gradient(135deg, #e8f4f8 0%, #f1f8fc 100%);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .specialites-titre {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .specialites-liste {
            color: #555;
            line-height: 1.5;
        }

        .biographie {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #3498db;
        }

        .biographie-titre {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .biographie-texte {
            color: #555;
            line-height: 1.6;
            text-align: justify;
        }

        .card-footer {
            padding: 20px 25px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nombre-oeuvres {
            color: #666;
            font-size: 0.95rem;
        }

        .btn-oeuvres {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-oeuvres:hover {
            background: linear-gradient(135deg, #2980b9 0%, #1f6391 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
        }

        .stats-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: center;
            gap: 40px;
            color: white;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .auteurs-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 2rem;
            }

            .stats-container {
                flex-direction: column;
                gap: 20px;
            }
        }

        .no-image {
            font-size: 2.5rem;
            color: #bdc3c7;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>📚 Bibliothèque des Auteurs Islamiques</h1>
            <p>Découvrez les grands savants et leurs contributions à la science islamique</p>
        </div>

        <div class="stats-container">
            <div class="stat-item">
                <span class="stat-number"><?= count($auteurs) ?></span>
                <span class="stat-label">Auteurs</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?= array_sum(array_column($auteurs, 'nombre_oeuvres')) ?></span>
                <span class="stat-label">Œuvres Totales</span>
            </div>
        </div>

        <div class="auteurs-grid">
            <?php foreach ($auteurs as $auteur): ?>
                <div class="auteur-card">
                    <div class="card-header">
                        <div class="auteur-image">
                            <?php if (!empty($auteur['image']) && file_exists("../assets/images/auteurs/" . $auteur['image'])): ?>
                                <img src="../assets/images/auteurs/<?= htmlspecialchars($auteur['image']) ?>"
                                    alt="<?= htmlspecialchars($auteur['nom_complet']) ?>">
                            <?php else: ?>
                                <span class="no-image">👤</span>
                            <?php endif; ?>
                        </div>
                        <div class="nom-complet"><?= htmlspecialchars($auteur['nom_complet']) ?></div>
                        <?php if (!empty($auteur['nom_arabe'])): ?>
                            <div class="nom-arabe"><?= htmlspecialchars($auteur['nom_arabe']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($auteur['titre_honorifique'])): ?>
                            <span class="titre-honorifique"><?= htmlspecialchars($auteur['titre_honorifique']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="card-body">
                        <?php if (!empty($auteur['kunya'])): ?>
                            <div class="info-row">
                                <div class="info-icon">كُ</div>
                                <div class="info-content">
                                    <div class="info-label">Kunya</div>
                                    <div class="info-value"><?= htmlspecialchars($auteur['kunya']) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($auteur['date_naissance']) || !empty($auteur['date_deces'])): ?>
                            <div class="info-row">
                                <div class="info-icon">📅</div>
                                <div class="info-content">
                                    <div class="info-label">Période</div>
                                    <div class="info-value">
                                        <?= !empty($auteur['date_naissance']) ? htmlspecialchars($auteur['date_naissance']) : '?' ?>
                                        -
                                        <?= !empty($auteur['date_deces']) ? htmlspecialchars($auteur['date_deces']) : 'Vivant' ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($auteur['lieu_naissance'])): ?>
                            <div class="info-row">
                                <div class="info-icon">🏛</div>
                                <div class="info-content">
                                    <div class="info-label">Lieu de naissance</div>
                                    <div class="info-value"><?= htmlspecialchars($auteur['lieu_naissance']) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($auteur['specialite'])): ?>
                            <div class="specialites">
                                <div class="specialites-titre">🎓 Spécialités</div>
                                <div class="specialites-liste"><?= htmlspecialchars($auteur['specialite']) ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($auteur['biographie'])): ?>
                            <div class="biographie">
                                <div class="biographie-titre">📖 Biographie</div>
                                <div class="biographie-texte"><?= nl2br(htmlspecialchars($auteur['biographie'])) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer">
                        <div class="nombre-oeuvres">
                            📚 <?= $auteur['nombre_oeuvres'] ?> œuvre<?= $auteur['nombre_oeuvres'] > 1 ? 's' : '' ?>
                        </div>
                        <a href="livres.php?id=<?= $auteur['id_auteur'] ?>" class="btn-oeuvres">
                            <span>Voir les œuvres</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>