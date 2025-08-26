<?php
session_start(); // Start the session at the very beginning

class Database
{
    private $host = 'localhost';
    private $db_name = 'bibliotheque_islamique';
    private $username = 'root';
    private $password = '70446100'; // Consider storing this more securely in production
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
            // Log the error securely in a production environment instead of echoing
            error_log("Database connection error: " . $exception->getMessage());
            echo "Erreur de connexion à la base de données. Veuillez réessayer plus tard."; // Generic message for user
            return null; // Return null if connection fails
        }
        return $this->conn;
    }
}

// Traitement du formulaire de connexion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Nettoyage et validation basique
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Veuillez remplir tous les champs.";
        header('Location: login.php'); // Redirect back to login page
        exit(); // Crucial: stop script execution after redirection
    } else {
        try {
            $database = new Database();
            $pdo = $database->getConnection();

            if ($pdo) { // Only proceed if connection was successful
                // Rechercher l'utilisateur dans la table utilisateurs
                $stmt = $pdo->prepare("SELECT id_utilisateur, mot_de_passe, nom, prenom, type_utilisateur FROM utilisateurs WHERE email = :email");
                $stmt->execute(['email' => $email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && password_verify($password, $user['mot_de_passe'])) {
                    // Connexion réussie
                    $_SESSION['user_id'] = $user['id_utilisateur'];
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_name'] = $user['nom'] . ' ' . $user['prenom'];
                    $_SESSION['user_type'] = $user['type_utilisateur'];
                    $_SESSION['logged_in'] = true;
                    $_SESSION['success_message'] = "Connexion réussie ! Bienvenue.";

                    // Redirection vers la page d'accueil (assuming index.php is in the parent directory as per your original second block's redirect, adjust if needed)
                    header('Location: ../index.php'); // Adjusted based on your original second block
                    exit(); // Crucial: stop script execution after redirection
                } else {
                    // Email ou mot de passe incorrect
                    $_SESSION['error_message'] = "Email ou mot de passe incorrect.";
                    header('Location: login.php'); // Redirect back to login page
                    exit(); // Crucial: stop script execution after redirection
                }
            } else {
                // Database connection failed, error already logged by getConnection()
                $_SESSION['error_message'] = "Une erreur est survenue lors de la connexion à la base de données.";
                header('Location: login.php'); // Redirect back to login page
                exit();
            }
        } catch (PDOException $e) {
            // Catch any PDO-specific errors during the query execution
            error_log("Login query error: " . $e->getMessage()); // Log error for debugging
            $_SESSION['error_message'] = "Une erreur inattendue est survenue. Veuillez réessayer.";
            header('Location: login.php'); // Redirect back to login page
            exit(); // Crucial
        }
    }
}

// Récupération des messages de session (only display if present)
$message = '';
$message_type = '';
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    $message_type = 'success';
    unset($_SESSION['success_message']);
} elseif (isset($_SESSION['error_message'])) {
    $message = $_SESSION['error_message'];
    $message_type = 'danger';
    unset($_SESSION['error_message']);
}
?>

<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Bibliothèque Islamique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Pages des Styles/login.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="row g-0 h-100">
                <div class="col-lg-5">
                    <div class="logo-section">
                        <div class="islamic-pattern"></div>
                        <div class="welcome-text">
                            <div class="logo">
                                <i class="fas fa-mosque"></i>
                            </div>
                            <h2 class="mb-3">مرحباً بكم</h2>
                            <h3>Bienvenue</h3>
                            <p class="lead mb-0">Bibliothèque Islamique</p>
                            <small class="d-block mt-2" style="opacity: 0.8;">مكتبة إسلامية شاملة</small>
                        </div>

                        <div class="features">
                            <div>
                                <i class="fas fa-book-open"></i>
                                <span>Accès à des milliers d'ouvrages islamiques</span>
                            </div>
                            <div>
                                <i class="fas fa-search"></i>
                                <span>Recherche avancée et filtres intelligents</span>
                            </div>
                            <div>
                                <i class="fas fa-bookmark"></i>
                                <span>Gestion personnalisée des emprunts</span>
                            </div>
                            <div>
                                <i class="fas fa-users"></i>
                                <span>Communauté de lecteurs passionnés</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="form-section">
                        <div class="text-center mb-5">
                            <h3>
                                <i class="fas fa-sign-in-alt text-primary me-3"></i>
                                Connexion à votre espace
                            </h3>
                            <p class="text-muted">Accédez à votre bibliothèque personnelle</p>
                        </div>

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($message) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" class="mt-4" id="loginForm">
                            <div class="form-floating mb-4">
                                <input type="email" class="form-control form-control-lg" id="email" name="email"
                                    placeholder="votre@email.com" required>
                                <label for="email">
                                    <i class="fas fa-envelope me-2"></i>Adresse email
                                </label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" class="form-control form-control-lg" id="password"
                                    name="password" placeholder="Mot de passe" required>
                                <label for="password">
                                    <i class="fas fa-lock me-2"></i>Mot de passe
                                </label>
                            </div>

                            <div class="row align-items-center mb-4">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                        <label class="form-check-label" for="remember">
                                            <i class="fas fa-heart me-1 text-primary"></i>
                                            Se souvenir de moi
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <a href="#" class="text-primary text-decoration-none" data-bs-toggle="modal"
                                        data-bs-target="#forgotPasswordModal">
                                        <i class="fas fa-key me-1"></i>
                                        Mot de passe oublié ?
                                    </a>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mb-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Se connecter
                                </button>
                            </div>

                            <div class="text-center">
                                <div class="border-top pt-4">
                                    <p class="mb-0">
                                        <span class="text-muted">Nouveau membre ?</span>
                                        <a href="register.php" class="text-primary fw-bold text-decoration-none ms-2">
                                            <i class="fas fa-user-plus me-1"></i>
                                            Créer un compte gratuitement
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="forgotPasswordModalLabel">
                        <i class="fas fa-key text-primary me-2"></i>
                        Récupération de mot de passe
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <p class="text-muted mb-4">
                        Saisissez votre adresse email pour recevoir un lien de réinitialisation.
                    </p>
                    <form>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="resetEmail" placeholder="votre@email.com"
                                required>
                            <label for="resetEmail">
                                <i class="fas fa-envelope me-2"></i>Adresse email
                            </label>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>
                                Envoyer le lien
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showLoadingOnSubmit() {
            const form = document.getElementById('loginForm');
            const submitButton = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function() {
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Connexion en cours...';
                submitButton.disabled = true;
            });
        }

        showLoadingOnSubmit();

        // Animation pour les champs de formulaire
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Validation en temps réel
        document.getElementById('email').addEventListener('input', function() {
            if (this.validity.valid) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });

        document.getElementById('password').addEventListener('input', function() {
            // This client-side validation is basic; server-side is crucial.
            // For login, you're primarily checking if the field is not empty.
            // Password strength rules are typically applied at registration.
            if (this.value.length > 0) { // Just checking if not empty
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