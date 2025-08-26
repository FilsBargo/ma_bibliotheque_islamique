<?php
session_start();

// Vérifier si l'utilisateur est bien connecté
$isLoggedIn = isset($_SESSION['user_id']);
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';

// Si une demande de déconnexion est confirmée
if (isset($_POST['confirm_logout'])) {
    // Sauvegarder certaines informations pour le message de confirmation
    $loggedOutUser = $userName;

    // Détruire toutes les variables de session
    $_SESSION = array();

    // Détruire le cookie de session si il existe
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // Détruire la session
    session_destroy();

    // Rediriger vers la page d'accueil avec un message de confirmation
    header('Location: index.php?logout_success=1');
    exit();
}

// Si l'utilisateur n'est pas connecté, rediriger vers la page de connexion
if (!$isLoggedIn) {
    header('Location: login.php?error=not_logged_in');
    exit();
}

// Générer un token CSRF pour sécuriser la déconnexion
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Si c'est une demande GET simple, afficher la page de confirmation
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déconnexion - BiblioIslam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero-pattern {
            background-image: linear-gradient(45deg, rgba(0, 0, 0, 0.1) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(0, 0, 0, 0.1) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(0, 0, 0, 0.1) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(0, 0, 0, 0.1) 75%);
            background-size: 20px 20px;
            background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
        }

        .logout-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-logout {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.3);
        }

        .btn-cancel {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(107, 114, 128, 0.3);
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .countdown {
            font-weight: bold;
            color: #dc2626;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-green-50 to-green-100 min-h-screen">
    <!-- Header simplifié -->
    <header class="bg-green-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="logo">
                        <i class="fas fa-mosque"></i>
                    </div>
                    <h1 class="text-2xl font-bold">
                        Biblio<span class="text-yellow-300">Islam</span>
                    </h1>
                </div>
                <nav>
                    <a href="../index.php" class="hover:text-yellow-300 font-medium mr-4">
                        <i class="fas fa-home mr-2"></i>Accueil
                    </a>
                    <a href="locations.php" class="hover:text-yellow-300 font-medium">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-md mx-auto">
            <!-- Carte de déconnexion -->
            <div class="logout-card rounded-2xl shadow-2xl p-8 text-center fade-in">
                <!-- Icône et titre -->
                <div class="mb-6">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-sign-out-alt text-3xl text-red-600"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">Déconnexion</h1>
                    <p class="text-gray-600">Voulez-vous vraiment vous déconnecter ?</p>
                </div>

                <!-- Informations utilisateur -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-center space-x-2 text-green-800">
                        <i class="fas fa-user-circle text-lg"></i>
                        <span class="font-medium"><?= htmlspecialchars($userName) ?></span>
                    </div>
                    <p class="text-sm text-green-600 mt-1">Connecté actuellement</p>
                </div>

                <!-- Message d'information -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start space-x-2 text-blue-800">
                        <i class="fas fa-info-circle text-lg mt-1"></i>
                        <div class="text-sm text-left">
                            <p class="font-medium mb-1">Après déconnexion :</p>
                            <ul class="text-xs space-y-1">
                                <li>• Votre session sera fermée</li>
                                <li>• Vous devrez vous reconnecter</li>
                                <li>• Vos données restent sauvegardées</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de déconnexion -->
                <form method="POST" id="logout-form">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="flex flex-col space-y-3">
                        <!-- Bouton de déconnexion -->
                        <button type="submit" name="confirm_logout" value="1"
                            class="btn-logout text-white px-6 py-3 rounded-lg font-semibold flex items-center justify-center space-x-2"
                            id="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Confirmer la déconnexion</span>
                        </button>

                        <!-- Bouton d'annulation -->
                        <a href="dashboard.php"
                            class="btn-cancel text-white px-6 py-3 rounded-lg font-semibold flex items-center justify-center space-x-2 no-underline">
                            <i class="fas fa-times"></i>
                            <span>Annuler</span>
                        </a>
                    </div>
                </form>

                <!-- Liens rapides -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-500 mb-3">Ou continuer vers :</p>
                    <div class="flex justify-center space-x-4 text-sm">
                        <a href="../index.php" class="text-green-600 hover:text-green-700 font-medium">
                            <i class="fas fa-home mr-1"></i>Accueil
                        </a>
                        <a href="profils.php" class="text-green-600 hover:text-green-700 font-medium">
                            <i class="fas fa-user mr-1"></i>Mon Profil
                        </a>
                        <a href="locations.php" class="text-green-600 hover:text-green-700 font-medium">
                            <i class="fas fa-book mr-1"></i>Livres
                        </a>
                    </div>
                </div>
            </div>

            <!-- Message de sécurité -->
            <div class="mt-6 text-center">
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <div class="flex items-center justify-center space-x-2 text-yellow-800">
                        <i class="fas fa-shield-alt text-sm"></i>
                        <p class="text-xs">
                            Pour votre sécurité, fermez votre navigateur après déconnexion
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    include 'footer.php';
    ?>


    <!-- Overlay de chargement -->
    <div id="loading-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 text-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-600 mx-auto mb-4"></div>
            <p class="text-gray-600">Déconnexion en cours...</p>
        </div>
    </div>

    <script>
        // Gestion du formulaire de déconnexion
        document.getElementById('logout-form').addEventListener('submit', function(e) {
            // Afficher l'overlay de chargement
            document.getElementById('loading-overlay').classList.remove('hidden');

            // Désactiver le bouton pour éviter les double-clics
            const logoutBtn = document.getElementById('logout-btn');
            logoutBtn.disabled = true;
            logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Déconnexion...';
        });

        // Confirmation supplémentaire au clic (optionnel)
        document.getElementById('logout-btn').addEventListener('click', function(e) {
            const confirmLogout = confirm('Êtes-vous sûr de vouloir vous déconnecter ?');
            if (!confirmLogout) {
                e.preventDefault();
                return false;
            }
        });

        // Effet de countdown visuel (optionnel)
        let countdownActive = false;

        function startCountdown() {
            if (countdownActive) return;

            countdownActive = true;
            const logoutBtn = document.getElementById('logout-btn');
            let timeLeft = 5;

            const interval = setInterval(() => {
                if (timeLeft > 0) {
                    logoutBtn.innerHTML = `<i class="fas fa-clock mr-2"></i>Déconnexion dans ${timeLeft}s`;
                    timeLeft--;
                } else {
                    clearInterval(interval);
                    document.getElementById('logout-form').submit();
                }
            }, 1000);
        }

        // Auto-déconnexion après inactivité (optionnel - 30 minutes)
        let inactivityTimer;
        const inactivityTime = 30 * 60 * 1000; // 30 minutes

        function resetInactivityTimer() {
            clearTimeout(inactivityTimer);
            inactivityTimer = setTimeout(() => {
                alert('Session expirée pour inactivité. Déconnexion automatique.');
                document.getElementById('logout-form').submit();
            }, inactivityTime);
        }

        // Réinitialiser le timer sur activité
        ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, resetInactivityTimer, true);
        });

        // Démarrer le timer d'inactivité
        resetInactivityTimer();

        // Gestion des raccourcis clavier
        document.addEventListener('keydown', function(e) {
            // Échap pour annuler
            if (e.key === 'Escape') {
                window.location.href = 'dashboard.php';
            }
            // Entrée pour confirmer
            if (e.key === 'Enter' && e.ctrlKey) {
                document.getElementById('logout-form').submit();
            }
        });

        // Message de bienvenue de retour si l'utilisateur revient rapidement
        if (sessionStorage.getItem('justLoggedOut')) {
            sessionStorage.removeItem('justLoggedOut');
            // Optionnel: afficher un message
        }
    </script>
</body>

</html>