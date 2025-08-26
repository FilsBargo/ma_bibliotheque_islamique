<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Connexion à la base de données
include('../db_connexion.php');
include('../traitement.php');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$messageType = '';

// Récupérer les informations actuelles de l'utilisateur
try {
    $user = [];
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header('Location: login.php');
        exit();
    }
} catch (PDOException $e) {
    $message = "Erreur lors de la récupération des données : " . $e->getMessage();
    $messageType = 'error';
}

// Traitement du formulaire de mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $code_postal = trim($_POST['code_postal'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? '';
    $bio = trim($_POST['bio'] ?? '');

    $errors = [];

    // Validation des champs
    if (empty($nom)) $errors[] = "Le nom est requis";
    if (empty($prenom)) $errors[] = "Le prénom est requis";
    if (empty($email)) $errors[] = "L'email est requis";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format d'email invalide";

    // Vérifier si l'email existe déjà (sauf pour l'utilisateur actuel)
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $errors[] = "Cet email est déjà utilisé par un autre compte";
            }
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la vérification de l'email";
        }
    }

    // Gestion de l'upload de photo
    $photo_path = $user['photo_profil']; // Garder l'ancienne photo par défaut

    if (isset($_FILES['photo_profil']) && $_FILES['photo_profil']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB

        $file_type = $_FILES['photo_profil']['type'];
        $file_size = $_FILES['photo_profil']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Type de fichier non autorisé. Utilisez JPG, PNG, GIF ou WebP";
        }

        if ($file_size > $max_size) {
            $errors[] = "La taille du fichier ne doit pas dépasser 5MB";
        }

        if (empty($errors)) {
            // Créer le dossier uploads s'il n'existe pas
            $upload_dir = 'uploads/profiles/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Générer un nom unique pour le fichier
            $file_extension = pathinfo($_FILES['photo_profil']['name'], PATHINFO_EXTENSION);
            $filename = 'profile_' . $user_id . '_' . time() . '.' . $file_extension;
            $target_path = $upload_dir . $filename;

            if (move_uploaded_file($_FILES['photo_profil']['tmp_name'], $target_path)) {
                // Supprimer l'ancienne photo si elle existe
                if ($user['photo_profil'] && file_exists($user['photo_profil'])) {
                    unlink($user['photo_profil']);
                }
                $photo_path = $target_path;
            } else {
                $errors[] = "Erreur lors du téléchargement de la photo";
            }
        }
    }

    // Gestion du changement de mot de passe
    $update_password = false;
    $new_password_hash = '';

    if (!empty($_POST['nouveau_mot_de_passe'])) {
        $ancien_mot_de_passe = $_POST['ancien_mot_de_passe'] ?? '';
        $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'];
        $confirmer_mot_de_passe = $_POST['confirmer_mot_de_passe'] ?? '';

        // Vérifier l'ancien mot de passe
        if (!password_verify($ancien_mot_de_passe, $user['mot_de_passe'])) {
            $errors[] = "L'ancien mot de passe est incorrect";
        }

        if (strlen($nouveau_mot_de_passe) < 6) {
            $errors[] = "Le nouveau mot de passe doit contenir au moins 6 caractères";
        }

        if ($nouveau_mot_de_passe !== $confirmer_mot_de_passe) {
            $errors[] = "La confirmation du mot de passe ne correspond pas";
        }

        if (empty($errors)) {
            $update_password = true;
            $new_password_hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
        }
    }

    // Mise à jour en base de données
    if (empty($errors)) {
        try {
            $sql = "UPDATE users SET 
                        nom = ?, 
                        prenom = ?, 
                        email = ?, 
                        telephone = ?, 
                        adresse = ?, 
                        ville = ?, 
                        code_postal = ?, 
                        date_naissance = ?, 
                        bio = ?, 
                        photo_profil = ?, 
                        date_modification = NOW()";

            $params = [$nom, $prenom, $email, $telephone, $adresse, $ville, $code_postal, $date_naissance, $bio, $photo_path];

            if ($update_password) {
                $sql .= ", mot_de_passe = ?";
                $params[] = $new_password_hash;
            }

            $sql .= " WHERE id = ?";
            $params[] = $user_id;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            // Mettre à jour les données de session
            $_SESSION['user_name'] = $prenom . ' ' . $nom;

            // Recharger les données utilisateur
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            $message = "Profil mis à jour avec succès !";
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = "Erreur lors de la mise à jour : " . $e->getMessage();
            $messageType = 'error';
        }
    } else {
        $message = implode('<br>', $errors);
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - BiblioIslam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../Styles/profils.css">
</head>

<body class="bg-gray-50">


    <div class="container mx-auto px-4 py-8">
        <!-- En-tête de la page -->
        <div class="hero-pattern bg-green-700 text-white rounded-lg p-8 mb-8">
            <div class="text-center">
                <i class="fas fa-user-edit text-5xl mb-4"></i>
                <h1 class="text-3xl font-bold mb-2">Mon Profil</h1>
                <p class="text-green-100">Gérez vos informations personnelles</p>
            </div>
        </div>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?>">
                <i class="fas fa-<?= $messageType === 'success' ? 'check-circle' : 'exclamation-triangle' ?> mr-2"></i>
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto">
            <!-- Photo de profil -->
            <div class="form-section text-center">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-camera mr-2"></i>Photo de Profil
                </h2>

                <div class="profile-photo-container mb-6">
                    <?php if ($user['photo_profil'] && file_exists($user['photo_profil'])): ?>
                        <img src="<?= htmlspecialchars($user['photo_profil']) ?>" alt="Photo de profil"
                            class="w-32 h-32 rounded-full object-cover border-4 border-green-500 mx-auto"
                            id="profile-preview">
                    <?php else: ?>
                        <div class="w-32 h-32 rounded-full bg-gray-300 border-4 border-green-500 mx-auto flex items-center justify-center"
                            id="profile-preview">
                            <i class="fas fa-user text-4xl text-gray-500"></i>
                        </div>
                    <?php endif; ?>

                    <div class="profile-photo-overlay" onclick="document.getElementById('photo-input').click()">
                        <i class="fas fa-camera text-white text-2xl"></i>
                    </div>
                </div>

                <input type="file" id="photo-input" name="photo_profil"
                    accept="image/jpeg,image/png,image/gif,image/webp" class="hidden" onchange="previewPhoto(this)">

                <button type="button" onclick="document.getElementById('photo-input').click()"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition-colors">
                    <i class="fas fa-upload mr-2"></i>Changer la photo
                </button>

                <p class="text-sm text-gray-500 mt-2">
                    Formats acceptés: JPG, PNG, GIF, WebP (max 5MB)
                </p>
            </div>

            <!-- Container principal -->
            <div class="max-w-5xl mx-auto p-8 bg-white shadow-xl rounded-2xl border border-gray-200">
                <form action="" method="POST" class="space-y-12 text-gray-700">

                    <!-- Informations personnelles -->
                    <section class="space-y-6">
                        <h2 class="text-3xl font-semibold text-blue-700 flex items-center">
                            <i class="fas fa-user mr-3 text-blue-600"></i>Informations Personnelles
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label for="prenom" class="block font-medium">Prénom *</label>
                                <input type="text" id="prenom" name="prenom"
                                    value="<?= htmlspecialchars($user['prenom']) ?>"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>
                            </div>

                            <div class="space-y-1">
                                <label for="nom" class="block font-medium">Nom *</label>
                                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>
                            </div>

                            <div class="space-y-1">
                                <label for="email" class="block font-medium">Email *</label>
                                <input type="email" id="email" name="email"
                                    value="<?= htmlspecialchars($user['email']) ?>"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>
                            </div>

                            <div class="space-y-1">
                                <label for="telephone" class="block font-medium">Téléphone</label>
                                <input type="tel" id="telephone" name="telephone"
                                    value="<?= htmlspecialchars($user['telephone'] ?? '') ?>"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div class="space-y-1 md:col-span-2">
                                <label for="date_naissance" class="block font-medium">Date de naissance</label>
                                <input type="date" id="date_naissance" name="date_naissance"
                                    value="<?= htmlspecialchars($user['date_naissance'] ?? '') ?>"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>
                    </section>

                    <!-- Adresse -->
                    <section class="space-y-6">
                        <h2 class="text-3xl font-semibold text-blue-700 flex items-center">
                            <i class="fas fa-map-marker-alt mr-3 text-blue-600"></i>Adresse
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-1 md:col-span-2">
                                <label for="adresse" class="block font-medium">Adresse</label>
                                <input type="text" id="adresse" name="adresse"
                                    value="<?= htmlspecialchars($user['adresse'] ?? '') ?>"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div class="space-y-1">
                                <label for="code_postal" class="block font-medium">Code postal</label>
                                <input type="text" id="code_postal" name="code_postal"
                                    value="<?= htmlspecialchars($user['code_postal'] ?? '') ?>"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div class="space-y-1 md:col-span-3">
                                <label for="ville" class="block font-medium">Ville</label>
                                <input type="text" id="ville" name="ville"
                                    value="<?= htmlspecialchars($user['ville'] ?? '') ?>"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>
                    </section>

                    <!-- Bio -->
                    <section class="space-y-6">
                        <h2 class="text-3xl font-semibold text-blue-700 flex items-center">
                            <i class="fas fa-quote-left mr-3 text-blue-600"></i>À propos de moi
                        </h2>

                        <div class="space-y-1">
                            <label for="bio" class="block font-medium">Biographie</label>
                            <textarea id="bio" name="bio" rows="4" placeholder="Présentez-vous en quelques mots..."
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                        </div>
                    </section>

                    <!-- Sécurité -->
                    <section class="space-y-6">
                        <h2 class="text-3xl font-semibold text-blue-700 flex items-center">
                            <i class="fas fa-lock mr-3 text-blue-600"></i>Sécurité
                        </h2>

                        <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
                            <p class="text-sm text-blue-800 flex items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                Laissez vide si vous ne souhaitez pas changer votre mot de passe.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-1">
                                <label for="ancien_mot_de_passe" class="block font-medium">Ancien mot de passe</label>
                                <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div class="space-y-1">
                                <label for="nouveau_mot_de_passe" class="block font-medium">Nouveau mot de passe</label>
                                <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div class="space-y-1">
                                <label for="confirmer_mot_de_passe" class="block font-medium">Confirmer le mot de
                                    passe</label>
                                <input type="password" id="confirmer_mot_de_passe" name="confirmer_mot_de_passe"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>
                    </section>

                    <!-- Boutons d'action -->
                    <div class="flex justify-center items-center space-x-4 pt-6">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium shadow transition duration-200">
                            <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                        </button>

                        <a href="../dashboard.php"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium shadow transition duration-200">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </a>
                    </div>
                </form>
            </div>



            <script>
                function previewPhoto(input) {
                    const preview = document.getElementById('profile-preview');

                    if (input.files && input.files[0]) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            if (preview.tagName === 'IMG') {
                                preview.src = e.target.result;
                            } else {
                                // Remplacer le div par une image
                                const newImg = document.createElement('img');
                                newImg.src = e.target.result;
                                newImg.alt = 'Photo de profil';
                                newImg.className =
                                    'w-32 h-32 rounded-full object-cover border-4 border-green-500 mx-auto';
                                newImg.id = 'profile-preview';

                                preview.parentNode.replaceChild(newImg, preview);
                            }
                        };

                        reader.readAsDataURL(input.files[0]);
                    }
                }

                // Validation côté client
                document.querySelector('form').addEventListener('submit', function(e) {
                    const nouveauMotDePasse = document.getElementById('nouveau_mot_de_passe').value;
                    const confirmerMotDePasse = document.getElementById('confirmer_mot_de_passe').value;
                    const ancienMotDePasse = document.getElementById('ancien_mot_de_passe').value;

                    if (nouveauMotDePasse && nouveauMotDePasse !== confirmerMotDePasse) {
                        e.preventDefault();
                        alert('La confirmation du mot de passe ne correspond pas');
                        return;
                    }

                    if (nouveauMotDePasse && !ancienMotDePasse) {
                        e.preventDefault();
                        alert('Veuillez saisir votre ancien mot de passe');
                        return;
                    }

                    if (nouveauMotDePasse && nouveauMotDePasse.length < 6) {
                        e.preventDefault();
                        alert('Le nouveau mot de passe doit contenir au moins 6 caractères');
                        return;
                    }
                });
            </script>
</body>

</html>