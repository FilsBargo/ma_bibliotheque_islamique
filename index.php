<?php
// Assurez-vous que la session est démarrée
session_start();

$userName = "Cher Lecteur"; // Valeur par défaut
if (isset($_SESSION['user_name']) && !empty($_SESSION['user_name'])) {
  $userName = htmlspecialchars($_SESSION['user_name']); // Protéger contre les attaques XSS
}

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

// Récupération des 4 premiers auteurs avec le nombre de leurs œuvres
$requete_auteurs_populaires = "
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
    LIMIT 4
";

$stmt_auteurs = $pdo->prepare($requete_auteurs_populaires);
$stmt_auteurs->execute();
$auteurs_populaires = $stmt_auteurs->fetchAll(PDO::FETCH_ASSOC);

// Récupération des livres avec filtres (MODIFIÉ POUR AFFICHER SEULEMENT 4 LIVRES)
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

$sql .= " ORDER BY l.date_acquisition DESC, l.titre ASC LIMIT 4"; // AJOUT DE LIMIT 4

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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bibliothèque Islamique - Location de Livres</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="Pages des Styles/index.css" />
</head>

<body class="bg-gray-50">
  <!-- Header avec navigation -->
  <?php
  include 'Pages/header.php';
  ?>

  <section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4 text-center">
      <h1 class="text-5xl font-extrabold text-green-800 mb-6">Bienvenue, <span id="username-display">Cher
          Lecteur</span> !</h1>

      <p class="text-xl text-gray-700 mb-10">
        Plongez dans les trésors du savoir islamique. Que votre quête de connaissance soit bénie.
      </p>

      <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Découvrez nos ouvrages récents ou populaires</h2>
        <a href="Pages/livres.php" class="text-green-700 font-medium hover:underline"
          onclick="showPage('books')">Voir tous les livres</a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      </div>
    </div>
  </section>

  <!-- Catégories -->
  <section class="py-12 bg-white">
    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">
        Catégories de Livres
      </h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-green-50 p-6 rounded-lg text-center hover:bg-green-100 transition cursor-pointer"
          onclick="showPage('books')">
          <i class="fas fa-quran text-4xl text-green-700 mb-4"></i>
          <h3 class="font-bold text-lg">Coran & Tafsir</h3>
          <p class="text-gray-600 mt-2">120 livres</p>
        </div>
        <div class="bg-green-50 p-6 rounded-lg text-center hover:bg-green-100 transition cursor-pointer"
          onclick="showPage('books')">
          <i class="fas fa-hands-praying text-4xl text-green-700 mb-4"></i>
          <h3 class="font-bold text-lg">Hadith</h3>
          <p class="text-gray-600 mt-2">85 livres</p>
        </div>
        <div class="bg-green-50 p-6 rounded-lg text-center hover:bg-green-100 transition cursor-pointer"
          onclick="showPage('books')">
          <i class="fas fa-mosque text-4xl text-green-700 mb-4"></i>
          <h3 class="font-bold text-lg">Fiqh</h3>
          <p class="text-gray-600 mt-2">64 livres</p>
        </div>
        <div class="bg-green-50 p-6 rounded-lg text-center hover:bg-green-100 transition cursor-pointer"
          onclick="showPage('books')">
          <i class="fas fa-heart text-4xl text-green-700 mb-4"></i>
          <h3 class="font-bold text-lg">Spiritualité</h3>
          <p class="text-gray-600 mt-2">72 livres</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Grille des 4 premiers livres -->
  <style>
    .books-grid {
      display: flex;
      /* Active Flexbox sur le conteneur */
      flex-wrap: wrap;
      /* Permet aux éléments de passer à la ligne si l'espace est insuffisant */
      gap: 20px;
      /* Ajoute un espace entre les cartes de livre */
      justify-content: center;
      /* Centre les cartes horizontalement */
      padding: 20px;
      /* Ajoute un peu de rembourrage autour de la grille */
    }

    .book-card {
      flex: 0 0 calc(25% - 20px);
      /* Chaque carte prend environ 25% de la largeur, en tenant compte du gap */
      max-width: calc(25% - 20px);
      /* Assure que la largeur ne dépasse pas 25% moins le gap */
      box-sizing: border-box;
      /* Inclut le padding et la bordure dans la largeur totale */
      /* Ajoutez ici d'autres styles pour vos cartes de livre (bordure, ombre, etc.) */
      border: 1px solid #eee;
      border-radius: 8px;
      overflow: hidden;
      text-align: center;
      padding-bottom: 15px;
      /* Pour un peu d'espace en bas */
    }

    .book-image img {
      max-width: 100%;
      /* S'assure que l'image ne dépasse pas la largeur de son conteneur */
      height: 200px;
      /* Hauteur fixe pour les images, ajustez si besoin */
      object-fit: cover;
      /* Recadre l'image si nécessaire pour remplir la zone */
      border-bottom: 1px solid #eee;
      margin-bottom: 10px;
    }

    /* Styles pour les autres éléments de la carte (optionnel, mais recommandé) */
    .book-content {
      padding: 0 15px;
    }

    .book-title {
      font-size: 1.2em;
      margin-top: 10px;
      height: 3em;
      /* Limite la hauteur du titre pour éviter qu'il ne pousse trop la carte */
      overflow: hidden;
      /* Cache le texte qui dépasse */
      text-overflow: ellipsis;
      /* Ajoute des points de suspension si le texte est tronqué */
    }

    .book-author,
    .book-category,
    .book-price {
      font-size: 0.9em;
      color: #555;
      margin-bottom: 5px;
    }

    .book-title-ar {
      font-size: 1.1em;
      margin-bottom: 5px;
      color: #666;
    }

    .book-status {
      margin: 10px 0;
    }

    .status-badge {
      padding: 5px 10px;
      border-radius: 5px;
      font-weight: bold;
    }

    .status-disponible {
      background-color: #d4edda;
      color: #155724;
    }

    .status-emprunte {
      background-color: #f8d7da;
      color: #721c24;
    }

    .btn-rent {
      background-color: #007bff;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1em;
      margin-top: 10px;
      transition: background-color 0.3s ease;
    }

    .btn-rent:hover:not(:disabled) {
      background-color: #0056b3;
    }

    .btn-rent:disabled {
      background-color: #cccccc;
      cursor: not-allowed;
    }

    /* Media Queries pour la responsivité */
    @media (max-width: 1200px) {
      .book-card {
        flex: 0 0 calc(33.33% - 20px);
        max-width: calc(33.33% - 20px);
      }
    }

    @media (max-width: 768px) {
      .book-card {
        flex: 0 0 calc(50% - 20px);
        max-width: calc(50% - 20px);
      }
    }

    @media (max-width: 480px) {
      .book-card {
        flex: 0 0 100%;
        max-width: 100%;
      }
    }

    .btn-rent {
      background-color: #007bff;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1em;
      margin-top: 10px;
      transition: background-color 0.3s ease;
    }

    .btn-rent:hover:not(:disabled) {
      background-color: #0056b3;
    }

    .btn-rent:disabled {
      background-color: #cccccc;
      cursor: not-allowed;
    }

    /* Nouveaux styles pour la section "voir plus" */
    .voir-plus-section {
      text-align: center;
      /* Centre le bouton */
      margin: 30px 0;
      /* Ajoute de l'espace au-dessus et en dessous */
    }

    .btn-voir-plus {
      display: inline-block;
      /* Permet d'appliquer padding et margin comme un bloc, mais il reste en ligne */
      background-color: #28a745;
      /* Couleur verte pour le bouton */
      color: white;
      padding: 12px 25px;
      text-decoration: none;
      /* Supprime le soulignement du lien */
      border-radius: 5px;
      font-size: 1.1em;
      transition: background-color 0.3s ease, transform 0.2s ease;
      /* Ajoute une transition douce */
    }

    .btn-voir-plus:hover {
      background-color: #218838;
      /* Couleur plus foncée au survol */
      transform: translateY(-2px);
      /* Effet de léger soulèvement */
    }
  </style>

  <div class="books-grid">
    <?php foreach ($livres as $livre): ?>
      <div class="book-card">
        <div class="book-image">
          <?php if ($livre['image'] && file_exists("assets/images/livres/" . $livre['image'])): ?>
            <img src="assets/images/livres/<?= htmlspecialchars($livre['image']) ?>"
              alt="<?= htmlspecialchars($livre['titre']) ?>" />
          <?php else: ?>
            📖 Image non disponible
          <?php endif; ?>
        </div>

        <div class="book-content">
          <h3 class="book-title" title="<?= htmlspecialchars($livre['titre']) ?>">
            <?= htmlspecialchars($livre['titre']) ?>
          </h3>

          <?php if ($livre['titre_arabe']): ?>
            <div class="book-title-ar"><?= htmlspecialchars($livre['titre_arabe']) ?></div>
          <?php endif; ?>

          <div class="book-author">👤 <?= htmlspecialchars($livre['auteur']) ?></div>

          <span class="book-category">
            <?= htmlspecialchars($livre['categorie']) ?>
          </span>

          <div class="book-price">
            <?= $livre['prix_location'] == 0 ? 'Gratuit' : number_format($livre['prix_location'], 0, ',', ' ') . ' FCFA' ?>
          </div>

          <div class="book-status">
            <span
              class="status-badge <?= $livre['statut'] === 'Disponible' ? 'status-disponible' : 'status-emprunte' ?>">
              <?= $livre['statut'] === 'Disponible' ? '✅ Disponible' : '❌ Emprunté' ?>
            </span>
          </div>

          <form method="POST">
            <input type="hidden" name="action" value="louer" />
            <input type="hidden" name="id_livre" value="<?= $livre['id_livre'] ?>" />
            <button type="submit" class="btn-rent"
              <?= ($livre['exemplaires_disponibles'] <= 0 || $livre['statut'] !== 'Disponible') ? 'disabled' : '' ?>>
              📚 Louer ce livre
            </button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Bouton Voir Plus des auteurs -->
  <div class="voir-plus-section">
    <a href="Pages/livres.php" class="btn-voir-plus">
      📖 Découvrir tous nos livres
    </a>
  </div>
  </section>
  </div>
  <style>
    .centered-heading {
      margin-left: auto;
      margin-right: auto;
    }


    .flex {
      display: flex;
    }
  </style>

  <!-- Les quelques Auteurs Populaires-->
  <section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800 centered-heading">
          Quelques Auteurs
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($auteurs_populaires as $auteur): ?>
          <div
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
            <!-- Image de l'auteur -->
            <div class="bg-gradient-to-br from-green-600 to-green-800 p-6 text-center">
              <div
                class="w-20 h-20 mx-auto mb-4 bg-white rounded-full flex items-center justify-center overflow-hidden">
                <?php if (!empty($auteur['image']) && file_exists("assets/images/auteurs/" . $auteur['image'])): ?>
                  <img src="assets/images/auteurs/<?= htmlspecialchars($auteur['image']) ?>"
                    alt="<?= htmlspecialchars($auteur['nom_complet']) ?>"
                    class="w-full h-full object-cover">
                <?php else: ?>
                  <span class="text-2xl text-gray-400">👤</span>
                <?php endif; ?>
              </div>
              <h3 class="text-white font-bold text-lg mb-1"><?= htmlspecialchars($auteur['nom_complet']) ?>
              </h3>
              <?php if (!empty($auteur['nom_arabe'])): ?>
                <p class="text-green-100 text-sm" dir="rtl"><?= htmlspecialchars($auteur['nom_arabe']) ?></p>
              <?php endif; ?>
              <?php if (!empty($auteur['titre_honorifique'])): ?>
                <span class="inline-block bg-green-500 text-white px-2 py-1 rounded-full text-xs mt-2">
                  <?= htmlspecialchars($auteur['titre_honorifique']) ?>
                </span>
              <?php endif; ?>
            </div>

            <!-- Informations de l'auteur -->
            <div class="p-4">
              <?php if (!empty($auteur['specialite'])): ?>
                <div class="mb-3">
                  <span class="text-sm text-gray-600 font-medium">Spécialités:</span>
                  <p class="text-sm text-gray-700 mt-1"><?= htmlspecialchars($auteur['specialite']) ?></p>
                </div>
              <?php endif; ?>

              <?php if (!empty($auteur['date_naissance']) || !empty($auteur['date_deces'])): ?>
                <div class="mb-3">
                  <span class="text-sm text-gray-600 font-medium">Période:</span>
                  <p class="text-sm text-gray-700">
                    <?= !empty($auteur['date_naissance']) ? htmlspecialchars($auteur['date_naissance']) : '?' ?>
                    -
                    <?= !empty($auteur['date_deces']) ? htmlspecialchars($auteur['date_deces']) : 'Vivant' ?>
                  </p>
                </div>
              <?php endif; ?>

              <?php if (!empty($auteur['lieu_naissance'])): ?>
                <div class="mb-3">
                  <span class="text-sm text-gray-600 font-medium">Lieu:</span>
                  <p class="text-sm text-gray-700"><?= htmlspecialchars($auteur['lieu_naissance']) ?></p>
                </div>
              <?php endif; ?>

              <!-- Nombre d'œuvres -->
              <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-gray-600">
                  📚 <?= $auteur['nombre_oeuvres'] ?> œuvre<?= $auteur['nombre_oeuvres'] > 1 ? 's' : '' ?>
                </span>
              </div>

              <!-- Biographie courte -->
              <?php if (!empty($auteur['biographie'])): ?>
                <div class="mb-4">
                  <p class="text-sm text-gray-700 line-clamp-3">
                    <?= htmlspecialchars(substr($auteur['biographie'], 0, 120)) ?>
                    <?= strlen($auteur['biographie']) > 120 ? '...' : '' ?>
                  </p>
                </div>
              <?php endif; ?>

              <!-- Bouton pour voir les œuvres -->
              <a href="Pages/livres.php?id=<?= $auteur['id_auteur'] ?>"
                class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition-colors duration-300 text-center block text-sm font-medium">
                Voir les œuvres
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Message si aucun auteur trouvé -->
      <?php if (empty($auteurs_populaires)): ?>
        <div class="text-center py-8">
          <p class="text-gray-600">Aucun auteur trouvé pour le moment.</p>
        </div>
      <?php endif; ?>
      <div class="authors-button-container">
        <a href="Pages/auteurs.php" class="btn-decouvrir-auteurs">
          👤 Découvrir tous nos Auteurs
        </a>
      </div>

      <style>
        /* Styles pour le conteneur du bouton */
        .authors-button-container {
          text-align: center;
          /* Centre le contenu en ligne (comme le bouton inline-block) */
          margin-top: 30px;
          /* Ajoute un peu d'espace au-dessus si nécessaire */
          margin-bottom: 30px;
          /* Ajoute un peu d'espace en dessous si nécessaire */
        }

        /* Styles pour transformer le lien en bouton (inchangés pour le centrage interne) */
        .btn-decouvrir-auteurs {
          display: inline-block;
          /* Permet d'être centré par text-align sur le parent */
          /* Retirez align-items et justify-content d'ici, ils ne sont pas utiles pour inline-block */
          background-color: #28a745;
          color: white;
          padding: 12px 25px;
          text-decoration: none;
          border-radius: 5px;
          font-size: 1.1em;
          font-weight: bold;
          transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-decouvrir-auteurs:hover {
          background-color: #218838;
          transform: translateY(-2px);
        }
      </style>
    </div>
  </section>

  <!-- Comment ça marche -->
  <section class="py-12 bg-white">
    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">
        Comment louer un livre ?
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center">
          <div class="bg-green-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-search text-green-700 text-2xl"></i>
          </div>
          <h3 class="font-bold text-lg mb-2">1. Trouvez votre livre</h3>
          <p class="text-gray-600">
            Parcourez notre collection ou utilisez notre moteur de recherche
            pour trouver le livre qui vous intéresse.
          </p>
        </div>
        <div class="text-center">
          <div class="bg-green-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-calendar-check text-green-700 text-2xl"></i>
          </div>
          <h3 class="font-bold text-lg mb-2">2. Choisissez la durée</h3>
          <p class="text-gray-600">
            Sélectionnez la durée de location (1 à 4 semaines) et complétez
            votre réservation.
          </p>
        </div>
        <div class="text-center">
          <div class="bg-green-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-book-open text-green-700 text-2xl"></i>
          </div>
          <h3 class="font-bold text-lg mb-2">3. Recevez et lisez</h3>
          <p class="text-gray-600">
            Nous vous envoyons le livre par courrier ou vous pouvez le
            récupérer dans notre bibliothèque.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Témoignages -->
  <section class="py-12 bg-gray-100">
    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">
        Ce que disent nos lecteurs
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-lg shadow">
          <div class="flex items-center mb-4">
            <img src="assets/images/commentaires/traore.png" alt="Photo de profil"
              class="w-12 h-12 rounded-full mr-4" />
            <div>
              <h4 class="font-bold">Traoré Wodian</h4>
              <div class="flex text-yellow-400">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>
          </div>
          <p class="text-gray-600">
            "J'ai pu accéder à des livres rares que je ne trouvais nulle
            part ailleurs. Le service est excellent et les livres sont en
            parfait état."
          </p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
          <div class="flex items-center mb-4">
            <img src="assets/images/commentaires/Oumar.jpg" alt="Photo de profil"
              class="w-12 h-12 rounded-full mr-4" />
            <div>
              <h4 class="font-bold">Bamba Oumar</h4>
              <div class="flex text-yellow-400">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
            </div>
          </div>
          <p class="text-gray-600">
            "En tant qu'étudiant en sciences islamiques, cette bibliothèque
            m'a été d'une grande aide. Les prix de location sont très
            raisonnables."
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-16 bg-green-700 text-white">
    <div class="container mx-auto px-4 text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-6">
        Prêt à approfondir votre connaissance ?
      </h2>
      <p class="text-xl mb-8 max-w-2xl mx-auto">
        Rejoignez notre communauté de lecteurs et accédez à des centaines de
        livres islamiques.
      </p>
      <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
        <a href="newsletter.php"
          class="bg-yellow-500 hover:bg-yellow-600 text-green-900 font-bold px-6 py-3 rounded-lg transition">S'inscrire
          maintenant</a>
        <a href="savoir_plus.php"
          class="bg-transparent hover:bg-green-800 border-2 border-white text-white font-bold px-6 py-3 rounded-lg transition">En
          savoir plus</a>
      </div>
    </div>
  </section>
  </div>

  <!-- Page Livres -->
  <div id="books" class="page">
    <section class="py-12 bg-white">
      <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-12 text-gray-800">
          Notre Collection de Livres
        </h1>

        <!-- Filtres -->
        <div class="bg-gray-100 p-4 rounded-lg mb-8">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="w-full md:w-1/3">
              <label class="block text-gray-700 mb-2">Recherche</label>
              <div class="relative">
                <input type="text" placeholder="Titre, auteur, ISBN..."
                  class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500" />
                <button class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500">
                  <i class="fas fa-search"></i>
                </button>
              </div>
            </div>
            <div class="w-full md:w-1/3">
              <label class="block text-gray-700 mb-2">Catégorie</label>
              <select
                class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500">
                <option>Toutes les catégories</option>
                <option>Coran & Tafsir</option>
                <option>Hadith</option>
                <option>Fiqh</option>
                <option>Spiritualité</option>
                <option>Histoire Islamique</option>
              </select>
            </div>
            <div class="w-full md:w-1/3">
              <label class="block text-gray-700 mb-2">Disponibilité</label>
              <select
                class="w-full px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500">
                <option>Tous</option>
                <option>Disponibles</option>
                <option>Loués</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- Page Locations -->
  <div id="rentals" class="page">
    <section class="py-12 bg-white">
      <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-12 text-gray-800">
          Gestion des Locations
        </h1>

        <!-- Onglets -->
        <div class="flex border-b border-gray-200 mb-8">
          <button class="py-2 px-4 font-medium text-green-700 border-b-2 border-green-700">
            Locations en cours
          </button>
          <button class="py-2 px-4 font-medium text-gray-500 hover:text-green-700">
            Historique
          </button>
        </div>

        <!-- Liste des locations -->
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white">
            <thead class="bg-gray-100">
              <tr>
                <th class="py-3 px-4 text-left text-gray-700">Livre</th>
                <th class="py-3 px-4 text-left text-gray-700">
                  Date de location
                </th>
                <th class="py-3 px-4 text-left text-gray-700">
                  Date de retour
                </th>
                <th class="py-3 px-4 text-left text-gray-700">Statut</th>
                <th class="py-3 px-4 text-left text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Location 1 -->
              <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="py-4 px-4">
                  <div class="flex items-center">
                    <img src="https://m.media-amazon.com/images/I/51+AEy1q1VL._SY425_.jpg"
                      alt="Les Jardins des Vertueux" class="w-12 h-16 object-cover mr-4" />
                    <div>
                      <h4 class="font-medium">Les Jardins des Vertueux</h4>
                      <p class="text-gray-600 text-sm">Al-Nawawi</p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4">15/06/2023</td>
                <td class="py-4 px-4">29/06/2023</td>
                <td class="py-4 px-4">
                  <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-medium">En
                    cours</span>
                </td>
                <td class="py-4 px-4">
                  <button class="text-green-700 hover:text-green-900 mr-3">
                    <i class="fas fa-eye"></i>
                  </button>
                  <button class="text-yellow-600 hover:text-yellow-800 mr-3">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </td>
              </tr>

              <!-- Location 2 -->
              <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="py-4 px-4">
                  <div class="flex items-center">
                    <img src="https://m.media-amazon.com/images/I/41QnOZcQ0BL._SY425_.jpg"
                      alt="La Vie du Prophète Muhammad" class="w-12 h-16 object-cover mr-4" />
                    <div>
                      <h4 class="font-medium">La Vie du Prophète Muhammad</h4>
                      <p class="text-gray-600 text-sm">Ibn Kathir</p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4">01/06/2023</td>
                <td class="py-4 px-4">15/06/2023</td>
                <td class="py-4 px-4">
                  <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-medium">À
                    retourner</span>
                </td>
                <td class="py-4 px-4">
                  <button class="text-green-700 hover:text-green-900 mr-3">
                    <i class="fas fa-eye"></i>
                  </button>
                  <button class="text-yellow-600 hover:text-yellow-800 mr-3">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </td>
              </tr>

              <!-- Location 3 -->
              <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="py-4 px-4">
                  <div class="flex items-center">
                    <img src="https://m.media-amazon.com/images/I/51Jd6Kq9XGL._SY425_.jpg"
                      alt="Le Noble Coran" class="w-12 h-16 object-cover mr-4" />
                    <div>
                      <h4 class="font-medium">Le Noble Coran</h4>
                      <p class="text-gray-600 text-sm">
                        Traduction Hamidullah
                      </p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4">20/05/2023</td>
                <td class="py-4 px-4">03/06/2023</td>
                <td class="py-4 px-4">
                  <span
                    class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-medium">Retard</span>
                </td>
                <td class="py-4 px-4">
                  <button class="text-green-700 hover:text-green-900 mr-3">
                    <i class="fas fa-eye"></i>
                  </button>
                  <button class="text-yellow-600 hover:text-yellow-800 mr-3">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Bouton d'ajout -->
        <div class="mt-8">
          <button class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded flex items-center">
            <i class="fas fa-plus mr-2"></i> Nouvelle location
          </button>
        </div>
      </div>
    </section>
  </div>

  <!-- Page Contact -->
  <div id="contact" class="page">
    <section class="py-12 bg-white">
      <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-12 text-gray-800">
          Contactez-nous
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
          <!-- Formulaire de contact -->
          <div>
            <form class="space-y-6">
              <div>
                <label for="name" class="block text-gray-700 mb-2">Votre nom</label>
                <input type="text" id="name"
                  class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-500" />
              </div>
              <div>
                <label for="email" class="block text-gray-700 mb-2">Votre email</label>
                <input type="email" id="email"
                  class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-500" />
              </div>
              <div>
                <label for="subject" class="block text-gray-700 mb-2">Sujet</label>
                <select id="subject"
                  class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-500">
                  <option>Sélectionnez un sujet</option>
                  <option>Question sur un livre</option>
                  <option>Problème de location</option>
                  <option>Suggestion</option>
                  <option>Autre</option>
                </select>
              </div>
              <div>
                <label for="message" class="block text-gray-700 mb-2">Votre message</label>
                <textarea id="message" rows="5"
                  class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
              </div>
              <div>
                <button type="submit"
                  class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg transition w-full">
                  Envoyer le message
                </button>
              </div>
            </form>
          </div>

          <!-- Informations de contact -->
          <div>
            <div class="bg-gray-100 p-8 rounded-lg">
              <h3 class="text-xl font-bold mb-6 text-gray-800">
                Nos coordonnées
              </h3>

              <div class="space-y-6">
                <div class="flex items-start">
                  <div class="bg-green-100 p-3 rounded-full mr-4">
                    <i class="fas fa-map-marker-alt text-green-700"></i>
                  </div>
                  <div>
                    <h4 class="font-medium text-gray-800">Adresse</h4>
                    <p class="text-gray-600">
                      123 Rue de la Mosquée, 75015 Paris, France
                    </p>
                  </div>
                </div>

                <div class="flex items-start">
                  <div class="bg-green-100 p-3 rounded-full mr-4">
                    <i class="fas fa-phone-alt text-green-700"></i>
                  </div>
                  <div>
                    <h4 class="font-medium text-gray-800">Téléphone</h4>
                    <p class="text-gray-600">+33 1 23 45 67 89</p>
                    <p class="text-gray-600">+33 6 12 34 56 78 (WhatsApp)</p>
                  </div>
                </div>

                <div class="flex items-start">
                  <div class="bg-green-100 p-3 rounded-full mr-4">
                    <i class="fas fa-envelope text-green-700"></i>
                  </div>
                  <div>
                    <h4 class="font-medium text-gray-800">Email</h4>
                    <p class="text-gray-600">contact@biblioislam.fr</p>
                    <p class="text-gray-600">support@biblioislam.fr</p>
                  </div>
                </div>

                <div class="flex items-start">
                  <div class="bg-green-100 p-3 rounded-full mr-4">
                    <i class="fas fa-clock text-green-700"></i>
                  </div>
                  <div>
                    <h4 class="font-medium text-gray-800">
                      Horaires d'ouverture
                    </h4>
                    <p class="text-gray-600">Lundi - Vendredi: 9h - 18h</p>
                    <p class="text-gray-600">Samedi: 10h - 16h</p>
                    <p class="text-gray-600">Dimanche: Fermé</p>
                  </div>
                </div>
              </div>

              <div class="mt-8">
                <h4 class="font-medium text-gray-800 mb-4">
                  Suivez-nous sur les réseaux sociaux
                </h4>
                <div class="flex space-x-4">
                  <a href="#"
                    class="bg-green-700 text-white p-3 rounded-full hover:bg-green-800 transition">
                    <i class="fab fa-facebook-f"></i>
                  </a>
                  <a href="#"
                    class="bg-green-700 text-white p-3 rounded-full hover:bg-green-800 transition">
                    <i class="fab fa-twitter"></i>
                  </a>
                  <a href="#"
                    class="bg-green-700 text-white p-3 rounded-full hover:bg-green-800 transition">
                    <i class="fab fa-instagram"></i>
                  </a>
                  <a href="#"
                    class="bg-green-700 text-white p-3 rounded-full hover:bg-green-800 transition">
                    <i class="fab fa-youtube"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Carte -->
        <div class="mt-12 bg-gray-100 rounded-lg overflow-hidden">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9916256937595!2d2.292292615638578!3d48.858370079287475!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e2964e34e2d%3A0x8ddca9ee380ef7e0!2sTour%20Eiffel!5e0!3m2!1sfr!2sfr!4v1623255838130!5m2!1sfr!2sfr"
            width="100%" height="450" style="border: 0" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <?php
  include 'Pages/footer.php';
  ?>

  <script>
    // Menu mobile
    const mobileMenuButton = document.getElementById("mobile-menu-button");
    const mobileMenu = document.getElementById("mobile-menu");

    mobileMenuButton.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });

    // Animation pour les cartes de livre
    const bookCards = document.querySelectorAll(".book-card");
    const authorCards = document.querySelectorAll(".author-card");

    bookCards.forEach((card) => {
      card.addEventListener("mouseenter", () => {
        card.style.transition = "transform 0.3s ease, box-shadow 0.3s ease";
      });
    });

    authorCards.forEach((card) => {
      card.addEventListener("mouseenter", () => {
        card.style.transition = "transform 0.3s ease, box-shadow 0.3s ease";
      });
    });

    // Gestion des pages
    function showPage(pageId) {
      // Masquer toutes les pages
      document.querySelectorAll(".page").forEach((page) => {
        page.classList.remove("active");
      });

      // Afficher la page demandée
      document.getElementById(pageId).classList.add("active");

      // Mettre à jour la navigation active
      document.querySelectorAll(".nav-link").forEach((link) => {
        link.classList.remove("active");
      });

      // Trouver le lien correspondant à la page et l'activer
      document.querySelectorAll(".nav-link").forEach((link) => {
        if (link.textContent.trim() === "Accueil" && pageId === "home") {
          link.classList.add("active");
        } else if (
          link.textContent.trim() === "Livres" &&
          pageId === "books"
        ) {
          link.classList.add("active");
        } else if (
          link.textContent.trim() === "Auteurs" &&
          pageId === "authors"
        ) {
          link.classList.add("active");
        } else if (
          link.textContent.trim() === "Locations" &&
          pageId === "rentals"
        ) {
          link.classList.add("active");
        } else if (
          link.textContent.trim() === "Contact" &&
          pageId === "contact"
        ) {
          link.classList.add("active");
        }
      });

      // Fermer le menu mobile si ouvert
      mobileMenu.classList.add("hidden");

      // Scroll vers le haut
      window.scrollTo(0, 0);
    }
  </script>
</body>

</html>