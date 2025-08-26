<?php
// Version adaptée du code de connexion/inscription admin
session_start();

// Rediriger si déjà connecté
/*if (isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}*/

// Connexion à la base de données
$host = 'localhost';
$dbname = 'Bibliotheque_islamique'; // Ensure this matches your database name
$username = 'root';
$password = '70446100';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$error_message = '';
$success_message = '';
$debug_message = '';

// === FORMULAIRE DE CONNEXION ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $login_username = trim($_POST['username']);
    $login_password = $_POST['password'];

    $debug_message = "DEBUG: Tentative de connexion pour '$login_username'<br>";

    if (empty($login_username) || empty($login_password)) {
        $error_message = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$login_username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin) {
            $debug_message .= "DEBUG: Utilisateur trouvé - Statut: {$admin['statut']}<br>";

            // Check account status
            if ($admin['statut'] !== 'actif') {
                $error_message = "Compte inactif. Contactez l'administrateur système.";
            }
            // Check if account is temporarily blocked
            elseif ($admin['bloque_jusqu'] && strtotime($admin['bloque_jusqu']) > time()) {
                $error_message = "Compte temporairement bloqué. Réessayez plus tard.";
            }
            // Verify password (plain text comparison as per your table structure)
            elseif ($login_password === $admin['password']) {
                $debug_message .= "DEBUG: Mot de passe correct - Connexion réussie<br>";

                // Set session variables
                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['nom_complet'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['admin_email'] = $admin['email'];

                // Update last login and reset login attempts
                $pdo->prepare("UPDATE admins SET derniere_connexion = NOW(), tentatives_connexion = 0, bloque_jusqu = NULL WHERE id_admin = ?")
                    ->execute([$admin['id_admin']]);

                // Log the successful login
                $pdo->prepare("SELECT * FROM admins WHERE id_admin = ? AND USERNAME = ? AND password = ?")
                    ->execute([$admin['id_admin'], $admin['username'], $admin['password']]);

                header('Location: admin_dashboard.php');
                exit();
            } else {
                // Incorrect password logic: increment attempts and potentially block
                $tentatives = $admin['tentatives_connexion'] + 1;
                $bloque_jusqu = null;

                if ($tentatives >= 5) { // Assuming 5 failed attempts leads to a block
                    $bloque_jusqu = date('Y-m-d H:i:s', strtotime('+30 minutes')); // Block for 30 minutes
                    $error_message = "Trop de tentatives échouées. Compte bloqué pendant 30 minutes.";
                } else {
                    $error_message = "Nom d'utilisateur ou mot de passe incorrect. Tentative $tentatives/5.";
                }

                // Update login attempts and block time in the database
                $pdo->prepare("UPDATE admins SET tentatives_connexion = ?, bloque_jusqu = ? WHERE id_admin = ?")
                    ->execute([$tentatives, $bloque_jusqu, $admin['id_admin']]);
            }
        } else {
            $error_message = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}

// === FORMULAIRE D'INSCRIPTION ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $reg_username = trim($_POST['reg_username']);
    $reg_nom_complet = trim($_POST['reg_nom_complet']);
    $reg_email = trim($_POST['reg_email']);
    $reg_telephone = trim($_POST['reg_telephone']);
    $reg_password = $_POST['reg_password']; // Plain text password
    $reg_confirm_password = $_POST['reg_confirm_password'];

    if (empty($reg_username) || empty($reg_nom_complet) || empty($reg_email) || empty($reg_password)) {
        $error_message = "Veuillez remplir tous les champs obligatoires.";
    } elseif ($reg_password !== $reg_confirm_password) {
        $error_message = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($reg_password) < 8) {
        $error_message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        // Vérifier si l'utilisateur existe déjà
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = ? OR email = ?");
        $stmt->execute([$reg_username, $reg_email]);

        if ($stmt->fetchColumn() > 0) {
            $error_message = "Ce nom d'utilisateur ou cette adresse email est déjà utilisé.";
        } else {
            // Insert new admin with plain text password and 'inactif' status
            $stmt = $pdo->prepare("INSERT INTO admins (username, nom_complet, email, telephone, password, role, statut, date_creation) VALUES (?, ?, ?, ?, ?, 'admin', 'inactif', NOW())");

            if ($stmt->execute([$reg_username, $reg_nom_complet, $reg_email, $reg_telephone, $reg_password])) {
                $success_message = "Compte créé avec succès ! Votre compte est en attente d'activation par un administrateur.";
            } else {
                $error_message = "Erreur lors de la création du compte.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - BiblioIslam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* === Container Principal === */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            padding: 2rem;
        }

        /* === Carte de Connexion === */
        .auth-card {
            background: #0f1419;
            color: #f0c040;
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(240, 192, 64, 0.15);
            overflow: hidden;
            max-width: 1200px;
            width: 100%;
            height: auto;
            border: 1px solid rgba(240, 192, 64, 0.1);
        }

        /* === Section Gauche avec Motifs === */
        .logo-section {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: #f0c040;
            padding: 2rem;
            text-align: center;
            height: 100%;
            position: relative;
            border-right: 2px solid rgba(240, 192, 64, 0.2);
        }

        .logo-section .logo {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
            color: #ffd700;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
        }

        .logo-section .welcome-text h2 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #f0c040;
        }

        .logo-section .welcome-text h3 {
            font-size: 1.5rem;
            font-weight: 500;
            color: #e6b800;
        }

        .logo-section .features {
            margin-top: 2rem;
            text-align: left;
        }

        .logo-section .features div {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            color: #f0c040;
        }

        .logo-section .features i {
            margin-right: 10px;
            font-size: 1.2rem;
            color: #ffd700;
        }

        /* === Formulaire === */
        .form-section {
            padding: 3rem;
            position: relative;
            background: #0f1419;
        }

        .form-section .form-floating label {
            font-weight: 500;
            color: #b8860b;
        }

        .form-section .form-control {
            background-color: rgba(26, 26, 46, 0.8);
            border: 1px solid rgba(240, 192, 64, 0.3);
            color: #f0c040;
        }

        .form-section .form-control::placeholder {
            color: rgba(240, 192, 64, 0.6);
        }

        .form-section .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(240, 192, 64, 0.25);
            border-color: #f0c040;
            background-color: rgba(26, 26, 46, 0.9);
        }

        /* === Boutons === */
        .btn-lg {
            font-size: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            background: linear-gradient(135deg, #f0c040, #e6b800);
            border: none;
            color: #1a1a2e;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(240, 192, 64, 0.3);
        }

        .btn-lg:hover {
            background: linear-gradient(135deg, #ffd700, #f0c040);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(240, 192, 64, 0.4);
            color: #1a1a2e;
        }

        /* === Onglets === */
        .nav-tabs {
            border-bottom: 2px solid rgba(240, 192, 64, 0.2);
            margin-bottom: 2rem;
        }

        .nav-tabs .nav-link {
            color: rgba(240, 192, 64, 0.7);
            border: none;
            border-bottom: 2px solid transparent;
            background: transparent;
            font-weight: 600;
        }

        .nav-tabs .nav-link:hover {
            color: #f0c040;
            border-bottom-color: rgba(240, 192, 64, 0.5);
        }

        .nav-tabs .nav-link.active {
            color: #ffd700;
            border-bottom-color: #ffd700;
            background: transparent;
        }

        /* === Alertes === */
        .alert {
            font-size: 0.95rem;
            border-radius: 10px;
            background-color: rgba(26, 26, 46, 0.9);
            border-color: rgba(240, 192, 64, 0.3);
            color: #f0c040;
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border-color: rgba(220, 53, 69, 0.3);
            color: #ff6b6b;
        }

        .alert-success {
            background-color: rgba(25, 135, 84, 0.1);
            border-color: rgba(25, 135, 84, 0.3);
            color: #51cf66;
        }

        /* === Debug === */
        .debug-panel {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(26, 26, 46, 0.95);
            border: 1px solid rgba(240, 192, 64, 0.3);
            border-radius: 10px;
            padding: 1rem;
            max-width: 400px;
            color: #f0c040;
            font-size: 0.8rem;
            z-index: 1000;
        }

        /* === Responsive === */
        @media (max-width: 768px) {
            .auth-container {
                padding: 1rem;
            }

            .auth-card {
                margin: 1rem;
            }

            .logo-section,
            .form-section {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="row g-0">
                <!-- Section Gauche -->
                <div class="col-lg-5">
                    <div class="logo-section d-flex flex-column justify-content-center h-100">
                        <div class="logo">
                            <i class="fas fa-mosque"></i>
                        </div>
                        <div class="welcome-text">
                            <h2>BiblioIslam</h2>
                            <h3>Administration</h3>
                        </div>
                        <div class="features">
                            <div>
                                <i class="fas fa-shield-alt"></i>
                                <span>Accès sécurisé</span>
                            </div>
                            <div>
                                <i class="fas fa-users-cog"></i>
                                <span>Gestion des utilisateurs</span>
                            </div>
                            <div>
                                <i class="fas fa-book"></i>
                                <span>Gestion des livres</span>
                            </div>
                            <div>
                                <i class="fas fa-chart-bar"></i>
                                <span>Tableaux de bord</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Droite -->
                <div class="col-lg-7">
                    <div class="form-section">
                        <!-- Debug Panel -->
                        <?php if (!empty($debug_message) && $_SERVER['SERVER_NAME'] === 'localhost'): ?>
                            <div class="debug-panel">
                                <strong>Mode Debug:</strong><br>
                                <?= $debug_message ?>
                            </div>
                        <?php endif; ?>

                        <!-- Messages -->
                        <?php if ($success_message): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success_message) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($error_message): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error_message) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Onglets -->
                        <ul class="nav nav-tabs" id="authTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="login-tab" data-bs-toggle="tab"
                                    data-bs-target="#login" type="button" role="tab">
                                    <i class="fas fa-sign-in-alt me-2"></i>Connexion
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="register-tab" data-bs-toggle="tab"
                                    data-bs-target="#register" type="button" role="tab">
                                    <i class="fas fa-user-plus me-2"></i>Inscription
                                </button>
                            </li>
                        </ul>

                        <!-- Contenu des onglets -->
                        <div class="tab-content" id="authTabsContent">
                            <!-- Formulaire de connexion -->
                            <div class="tab-pane fade show active" id="login" role="tabpanel">
                                <form method="POST">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="username" name="username"
                                            placeholder="Nom d'utilisateur" required>
                                        <label for="username"><i class="fas fa-user me-2"></i>Nom d'utilisateur</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control" id="password" name="password"
                                            placeholder="Mot de passe" required>
                                        <label for="password"><i class="fas fa-lock me-2"></i>Mot de passe</label>
                                    </div>

                                    <button type="submit" name="login" class="btn btn-lg w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                    </button>
                                </form>
                            </div>

                            <!-- Formulaire d'inscription -->
                            <div class="tab-pane fade" id="register" role="tabpanel">
                                <form method="POST">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="reg_username"
                                                    name="reg_username" placeholder="Nom d'utilisateur" required>
                                                <label for="reg_username"><i class="fas fa-user me-2"></i>Nom
                                                    d'utilisateur *</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="reg_nom_complet"
                                                    name="reg_nom_complet" placeholder="Nom complet" required>
                                                <label for="reg_nom_complet"><i class="fas fa-id-card me-2"></i>Nom
                                                    complet *</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="email" class="form-control" id="reg_email" name="reg_email"
                                                    placeholder="Email" required>
                                                <label for="reg_email"><i class="fas fa-envelope me-2"></i>Adresse email
                                                    *</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="tel" class="form-control" id="reg_telephone"
                                                    name="reg_telephone" placeholder="Téléphone">
                                                <label for="reg_telephone"><i
                                                        class="fas fa-phone me-2"></i>Téléphone</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control" id="reg_password"
                                                    name="reg_password" placeholder="Mot de passe" required
                                                    minlength="8">
                                                <label for="reg_password"><i class="fas fa-lock me-2"></i>Mot de passe
                                                    *</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control" id="reg_confirm_password"
                                                    name="reg_confirm_password" placeholder="Confirmer mot de passe"
                                                    required>
                                                <label for="reg_confirm_password"><i
                                                        class="fas fa-lock me-2"></i>Confirmer mot de passe *</label>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" name="register" class="btn btn-lg w-100">
                                        <i class="fas fa-user-plus me-2"></i>Créer le compte
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Lien retour -->
                        <div class="text-center mt-4">
                            <a href="../index.php" class="text-decoration-none" style="color: #f0c040;">
                                <i class="fas fa-arrow-left me-2"></i>Retour au site
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validation du formulaire de création de compte
        document.getElementById('reg_confirm_password').addEventListener('input', function() {
            const password = document.getElementById('reg_password').value;
            const confirmPassword = this.value;

            if (password !== confirmPassword) {
                this.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>

</html>