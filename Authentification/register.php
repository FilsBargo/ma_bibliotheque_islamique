<?php
session_start();

// Configuration de la base de données
class Database
{
    private $host = 'localhost';
    private $db_name = 'bibliotheque_islamique';
    private $username = 'root';
    private $password = '70446100';
    private $conn;

    public function getConnection()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                )
            );
        } catch (PDOException $exception) {
            echo "Erreur de connexion: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// Fonctions utilitaires
function secureInput($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function displayMessage($type, $message)
{
    $alertClass = '';
    $icon = '';

    switch ($type) {
        case 'success':
            $alertClass = 'alert-success';
            $icon = '✅';
            break;
        case 'error':
            $alertClass = 'alert-danger';
            $icon = '❌';
            break;
        case 'warning':
            $alertClass = 'alert-warning';
            $icon = '⚠️';
            break;
        case 'info':
            $alertClass = 'alert-info';
            $icon = 'ℹ️';
            break;
    }

    return "<div class='alert {$alertClass} alert-dismissible fade show' role='alert'>
                <strong>{$icon}</strong> {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

$database = new Database();
$db = $database->getConnection();

$message = '';
$messageType = '';
$registrationSuccess = false;

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération et sécurisation des données
    $nom = secureInput($_POST['nom']);
    $prenom = secureInput($_POST['prenom']);
    $email = secureInput($_POST['email']);
    $telephone = secureInput($_POST['telephone']);
    $adresse = secureInput($_POST['adresse']);
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $type_utilisateur = $_POST['type_utilisateur'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation des données
    $errors = [];

    if (empty($nom) || empty($prenom)) {
        $errors[] = "Le nom et prénom sont obligatoires.";
    }

    if (!validateEmail($email)) {
        $errors[] = "Adresse email invalide.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    if (empty($type_utilisateur)) {
        $errors[] = "Veuillez sélectionner un type d'utilisateur.";
    }

    // Vérifier si l'email existe déjà
    if (empty($errors)) {
        $stmt = $db->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Cette adresse email est déjà utilisée.";
        }
    }

    // Insertion en base de données
    if (empty($errors)) {
        try {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare("
                INSERT INTO utilisateurs
                (nom, prenom, email, telephone, adresse, date_naissance, sexe, type_utilisateur, mot_de_passe)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $nom,
                $prenom,
                $email,
                $telephone,
                $adresse,
                $date_naissance,
                $sexe,
                $type_utilisateur,
                $password_hash
            ]);

            // Inscription réussie
            $message = "Félicitations ! Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.";
            $messageType = 'success';
            $registrationSuccess = true;
        } catch (PDOException $e) {
            $message = "Erreur lors de l'inscription : " . $e->getMessage();
            $messageType = 'error';
        }
    } else {
        $message = implode('<br>', $errors);
        $messageType = 'error';
    }
}

// Récupération des messages de session
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    $messageType = 'success';
    unset($_SESSION['success_message']);
} elseif (isset($_SESSION['error_message'])) {
    $message = $_SESSION['error_message'];
    $messageType = 'error';
    unset($_SESSION['error_message']);
}
?>

<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Bibliothèque Islamique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Pages des Styles/register.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="row g-0">
                <!-- Section Logo -->
                <div class="col-md-5">
                    <div class="logo-section">
                        <div class="logo">
                            <i class="fas fa-mosque"></i>
                        </div>
                        <div class="flex items-center space-x-2 cursor-pointer">
                            <h1 class="text-2xl font-bold">
                                Biblio<span class="text-yellow-300">Islam</span>
                            </h1>
                        </div>
                        <p class="mb-0">مكتبة إسلامية</p>
                        <div class="mt-4">
                            <p><i class="fas fa-book-open me-2"></i>Centre de Savoir</p>
                            <p><i class="fas fa-users me-2"></i>Communauté</p>
                            <p><i class="fas fa-graduation-cap me-2"></i>Éducation</p>
                        </div>
                    </div>
                </div>

                <!-- Section Formulaire -->
                <div class="col-md-7">
                    <div class="form-section">
                        <div class="islamic-pattern"></div>
                        <h3 class="mb-4">
                            <i class="fas fa-user-plus text-primary me-2"></i>
                            Créer un compte
                        </h3>

                        <!-- Affichage des messages -->
                        <?php if ($message && !$registrationSuccess): ?>
                            <?= displayMessage($messageType, $message) ?>
                        <?php endif; ?>

                        <form method="POST" action="" id="signupForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nom" name="nom"
                                            value="<?= isset($nom) ? htmlspecialchars($nom) : '' ?>" required>
                                        <label for="nom"><i class="fas fa-user me-2"></i>Nom *</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="prenom" name="prenom"
                                            value="<?= isset($prenom) ? htmlspecialchars($prenom) : '' ?>" required>
                                        <label for="prenom"><i class="fas fa-user me-2"></i>Prénom *</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
                                        <label for="email"><i class="fas fa-envelope me-2"></i>Email *</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="telephone" name="telephone"
                                            value="<?= isset($telephone) ? htmlspecialchars($telephone) : '' ?>">
                                        <label for="telephone"><i class="fas fa-phone me-2"></i>Téléphone</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <textarea class="form-control" id="adresse" name="adresse"
                                        style="height: 80px"><?= isset($adresse) ? htmlspecialchars($adresse) : '' ?></textarea>
                                    <label for="adresse"><i class="fas fa-map-marker-alt me-2"></i>Adresse</label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-floating">
                                        <input type="date" class="form-control" id="date_naissance"
                                            name="date_naissance"
                                            value="<?= isset($date_naissance) ? $date_naissance : '' ?>">
                                        <label for="date_naissance">Date de naissance</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-floating">
                                        <select class="form-select" id="sexe" name="sexe">
                                            <option value="">Choisir...</option>
                                            <option value="Masculin"
                                                <?= (isset($sexe) && $sexe == 'Masculin') ? 'selected' : '' ?>>Masculin
                                            </option>
                                            <option value="Féminin"
                                                <?= (isset($sexe) && $sexe == 'Féminin') ? 'selected' : '' ?>>Féminin
                                            </option>
                                        </select>
                                        <label for="sexe">Sexe</label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-floating">
                                        <select class="form-select" id="type_utilisateur" name="type_utilisateur"
                                            required>
                                            <option value="">Choisir...</option>
                                            <option value="Élève"
                                                <?= (isset($type_utilisateur) && $type_utilisateur == 'Élève') ? 'selected' : '' ?>>
                                                Élève</option>
                                            <option value="Étudiant"
                                                <?= (isset($type_utilisateur) && $type_utilisateur == 'Étudiant') ? 'selected' : '' ?>>
                                                Étudiant</option>
                                            <option value="Enseignant"
                                                <?= (isset($type_utilisateur) && $type_utilisateur == 'Enseignant') ? 'selected' : '' ?>>
                                                Enseignant</option>
                                            <option value="Chercheur"
                                                <?= (isset($type_utilisateur) && $type_utilisateur == 'Chercheur') ? 'selected' : '' ?>>
                                                Chercheur</option>
                                            <option value="Public"
                                                <?= (isset($type_utilisateur) && $type_utilisateur == 'Public') ? 'selected' : '' ?>>
                                                Public</option>
                                        </select>
                                        <label for="type_utilisateur">Type *</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="password" class="form-control" id="password" name="password"
                                            required>
                                        <label for="password"><i class="fas fa-lock me-2"></i>Mot de passe *</label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="password" class="form-control" id="confirm_password"
                                            name="confirm_password" required>
                                        <label for="confirm_password"><i class="fas fa-lock me-2"></i>Confirmer
                                            *</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                    <i class="fas fa-user-plus me-2"></i>Créer mon compte
                                </button>
                            </div>

                            <div class="text-center mt-3">
                                <p>Déjà inscrit ? <a href="login.php" class="text-primary fw-bold">Se connecter</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Vérifier si l'inscription a réussi et afficher le message
        <?php if ($registrationSuccess): ?>
            Swal.fire({
                icon: 'success',
                title: 'Inscription réussie !',
                text: '<?= $message ?>',
                confirmButtonText: 'Se connecter maintenant',
                confirmButtonColor: '#198754',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'login.php';
                }
            });
        <?php endif; ?>

        // Animation de chargement lors de la soumission
        document.getElementById('signupForm').addEventListener('submit', function() {
            const submitButton = document.getElementById('submitBtn');
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Création en cours...';
            submitButton.disabled = true;
        });

        // Validation des mots de passe en temps réel
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;

            if (password === confirmPassword && password.length >= 6) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });

        document.getElementById('password').addEventListener('input', function() {
            const confirmPassword = document.getElementById('confirm_password');
            if (this.value.length >= 6) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');

                // Revérifier la confirmation si elle a déjà été saisie
                if (confirmPassword.value) {
                    confirmPassword.dispatchEvent(new Event('input'));
                }
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });

        // Validation email
        document.getElementById('email').addEventListener('input', function() {
            if (this.validity.valid) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
    </script>
</body>

</html>