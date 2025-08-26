<?php
// Vérifier si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$userName = '';
$userInitials = '';
$welcomeMessage = '';
$userGreeting = '';

if ($isLoggedIn) {
    $userName = $_SESSION['user_name'] ?? '';
    $userType = $_SESSION['user_type'] ?? '';
    $userEmail = $_SESSION['user_email'] ?? '';

    // Créer les initiales à partir du nom complet
    if ($userName) {
        $nameParts = explode(' ', trim($userName));
        $userInitials = '';
        foreach ($nameParts as $part) {
            if (!empty($part)) {
                $userInitials .= strtoupper(substr($part, 0, 1));
            }
        }
        // Limiter à 2 initiales maximum
        $userInitials = substr($userInitials, 0, 2);
    }

    // Obtenir le prénom pour les messages
    $firstName = explode(' ', $userName)[0];

    // Message de bienvenue personnalisé selon le type d'utilisateur
    switch ($userType) {
        case 'Élève':
        case 'Eleve':
            $welcomeMessage = "Bienvenue cher élève, " . $firstName;
            $userGreeting = "Excellent travail dans vos études !";
            break;
        case 'Étudiant':
        case 'Etudiant':
            $welcomeMessage = "Bienvenue cher étudiant, " . $firstName;
            $userGreeting = "Continuez votre parcours académique !";
            break;
        case 'Enseignant':
            $welcomeMessage = "Bienvenue cher enseignant, " . $firstName;
            $userGreeting = "Merci pour votre noble mission !";
            break;
        case 'Chercheur':
            $welcomeMessage = "Bienvenue cher chercheur, " . $firstName;
            $userGreeting = "Que vos recherches portent leurs fruits !";
            break;
        case 'Public':
            $welcomeMessage = "Bienvenue, " . $firstName;
            $userGreeting = "Explorez notre riche collection !";
            break;
        default:
            $welcomeMessage = "Bienvenue, " . $firstName;
            $userGreeting = "Nous sommes ravis de vous accueillir !";
    }
}

// Récupérer les messages de session pour l'affichage
$sessionMessage = '';
$sessionMessageType = '';

if (isset($_SESSION['success_message'])) {
    $sessionMessage = $_SESSION['success_message'];
    $sessionMessageType = 'success';
    unset($_SESSION['success_message']);
} elseif (isset($_SESSION['error_message'])) {
    $sessionMessage = $_SESSION['error_message'];
    $sessionMessageType = 'error';
    unset($_SESSION['error_message']);
}

// Fonction pour afficher les messages
function displayMessage($type, $message)
{
    $alertClass = '';
    $icon = '';

    switch ($type) {
        case 'success':
            $alertClass = 'bg-green-100 border-green-400 text-green-700';
            $icon = '✅';
            break;
        case 'error':
            $alertClass = 'bg-red-100 border-red-400 text-red-700';
            $icon = '❌';
            break;
        case 'warning':
            $alertClass = 'bg-yellow-100 border-yellow-400 text-yellow-700';
            $icon = '⚠️';
            break;
        case 'info':
            $alertClass = 'bg-blue-100 border-blue-400 text-blue-700';
            $icon = 'ℹ️';
            break;
    }

    return "<div class='border px-4 py-3 rounded mb-4 {$alertClass}' role='alert'>
                <span class='font-bold'>{$icon}</span> {$message}
                <button onclick='this.parentElement.style.display=\"none\"' class='float-right font-bold cursor-pointer'>&times;</button>
            </div>";
}

// Fonction pour obtenir l'heure de la journée
function getTimeGreeting()
{
    $hour = date('H');
    if ($hour < 12) {
        return "Bonjour";
    } elseif ($hour < 18) {
        return "Bon après-midi";
    } else {
        return "Bonsoir";
    }
}
?>

<!-- Affichage des messages de session -->
<?php if ($sessionMessage): ?>
    <div class="fixed top-4 right-4 z-50 max-w-md">
        <?= displayMessage($sessionMessageType, $sessionMessage) ?>
    </div>
<?php endif; ?>

<header class="bg-green-800 text-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4 py-3">
        <div class="flex justify-between items-center">
            <!-- Logo et titre -->
            <div class="flex items-center space-x-2 cursor-pointer" onclick="showPage('home')">
                <div class="logo">
                    <i class="fas fa-mosque text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold">
                    Biblio<span class="text-yellow-300">Islam</span>
                </h1>
            </div>

            <!-- Navigation principale -->
            <nav class="hidden md:flex space-x-6">
                <a href="#" class="nav-link hover:text-yellow-300 font-medium active transition-colors duration-200"
                    onclick="showPage('home')">
                    <i class="fas fa-home mr-1"></i>Accueil
                </a>
                <a href="Pages/livres.php"
                    class="nav-link hover:text-yellow-300 font-medium transition-colors duration-200"
                    onclick="showPage('books')">
                    <i class="fas fa-book mr-1"></i>Livres
                </a>
                <a href="Pages/auteurs.php"
                    class="nav-link hover:text-yellow-300 font-medium transition-colors duration-200"
                    onclick="showPage('authors')">
                    <i class="fas fa-users mr-1"></i>Auteurs
                </a>
                <a href="Pages/locations.php"
                    class="nav-link hover:text-yellow-300 font-medium transition-colors duration-200"
                    onclick="showPage('rentals')">
                    <i class="fas fa-calendar-alt mr-1"></i>Locations
                </a>
                <a href="Pages/contact.php"
                    class="nav-link hover:text-yellow-300 font-medium transition-colors duration-200"
                    onclick="showPage('contact')">
                    <i class="fas fa-envelope mr-1"></i>Contact
                </a>
            </nav>

            <!-- Section utilisateur -->
            <div class="relative group">
                <?php if ($isLoggedIn): ?>
                    <!-- Menu utilisateur connecté avec initiales -->
                    <button
                        class="flex items-center space-x-2 text-white hover:text-yellow-300 focus:outline-none transition-colors duration-200">
                        <!-- Avatar avec initiales -->
                        <div
                            class="w-10 h-10 bg-yellow-500 text-green-900 rounded-full flex items-center justify-center font-bold text-lg border-2 border-yellow-300 shadow-lg">
                            <?= $userInitials ?>
                        </div>
                        <div class="hidden lg:block text-left">
                            <div class="font-medium text-sm"><?= getTimeGreeting() ?></div>
                            <div class="text-yellow-300 text-sm font-semibold"><?= explode(' ', $userName)[0] ?></div>
                        </div>
                        <i class="fas fa-chevron-down text-sm"></i>
                    </button>

                    <!-- Menu déroulant -->
                    <div
                        class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200">
                        <!-- En-tête du menu avec informations utilisateur -->
                        <div
                            class="px-4 py-3 bg-gradient-to-r from-green-50 to-green-100 rounded-t-lg border-b border-gray-200">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center font-bold text-lg shadow-md">
                                    <?= $userInitials ?>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800"><?= $userName ?></p>
                                    <p class="text-xs text-gray-600"><?= $userType ?></p>
                                    <p class="text-xs text-green-600 font-medium"><?= $userEmail ?></p>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-gray-600 italic">
                                "<?= $userGreeting ?>"
                            </div>
                        </div>

                        <!-- Options du menu -->
                        <div class="py-2">
                            <a href="Pages/profils.php" onclick="showPage('profile')"
                                class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-800 transition-colors duration-150 border-l-4 border-transparent hover:border-green-500">
                                <i class="fas fa-user mr-3 text-green-600 w-4"></i>
                                <div>
                                    <div class="font-medium">Mon Profil</div>
                                    <div class="text-xs text-gray-500">Gérer mes informations</div>
                                </div>
                            </a>
                            <a href="Pages/locations.php" onclick="showPage('my-rentals')"
                                class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-800 transition-colors duration-150 border-l-4 border-transparent hover:border-green-500">
                                <i class="fas fa-book mr-3 text-green-600 w-4"></i>
                                <div>
                                    <div class="font-medium">Mes Locations</div>
                                    <div class="text-xs text-gray-500">Livres empruntés</div>
                                </div>
                            </a>

                            <!-- Divider -->
                            <div class="border-t border-gray-100 my-2"></div>

                            <a href="Pages/logout.php"
                                class="flex items-center px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors duration-150 border-l-4 border-transparent hover:border-red-500">
                                <i class="fas fa-sign-out-alt mr-3 w-4"></i>
                                <div>
                                    <div class="font-medium">Déconnexion</div>
                                    <div class="text-xs text-red-400">Quitter la session</div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Boutons pour utilisateur non connecté -->
                    <div class="flex space-x-2">
                        <a href="login.php"
                            class="bg-yellow-500 hover:bg-yellow-600 text-green-900 px-4 py-2 rounded-md font-medium transition-colors duration-200 flex items-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>Connexion
                        </a>
                        <a href="register.php"
                            class="border border-white hover:bg-white hover:text-green-800 px-4 py-2 rounded-md font-medium transition-colors duration-200 flex items-center">
                            <i class="fas fa-user-plus mr-2"></i>Inscription
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Menu mobile toggle -->
            <button class="md:hidden text-white hover:text-yellow-300 transition-colors duration-200"
                onclick="toggleMobileMenu()">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>
</header>
<style>
    /* Reset et base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: #374151;
        background-color: #f9fafb;
    }

    /* Variables CSS pour la cohérence des couleurs */
    :root {
        --primary-green: #166534;
        /* bg-green-800 */
        --primary-green-dark: #15803d;
        /* bg-green-700 */
        --primary-green-darker: #14532d;
        /* bg-green-900 */
        --primary-green-light: #22c55e;
        /* bg-green-500 */
        --accent-yellow: #eab308;
        /* bg-yellow-500 */
        --accent-yellow-light: #fde047;
        /* bg-yellow-300 */
        --accent-yellow-dark: #ca8a04;
        /* bg-yellow-600 */
        --text-white: #ffffff;
        --text-gray-100: #f3f4f6;
        --text-gray-200: #e5e7eb;
        --text-gray-600: #4b5563;
        --text-gray-700: #374151;
        --text-gray-800: #1f2937;
        --text-red-500: #ef4444;
        --text-red-600: #dc2626;
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Header principal */
    .header {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
        color: var(--text-white);
        box-shadow: var(--shadow-lg);
        position: sticky;
        top: 0;
        z-index: 50;
        transition: all 0.3s ease;
    }

    .header.scrolled {
        background: rgba(22, 101, 52, 0.95);
        backdrop-filter: blur(10px);
    }

    /* Container */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    @media (min-width: 640px) {
        .container {
            padding: 0 1.5rem;
        }
    }

    @media (min-width: 1024px) {
        .container {
            padding: 0 2rem;
        }
    }

    /* Header content */
    .header-content {
        display: inline-block;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
    }

    /* Logo et titre */
    .logo-section {
        display: inline-block;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .logo-section:hover {
        transform: scale(1.02);
    }

    .logo i {
        font-size: 2rem;
        color: var(--text-white);
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .site-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-white);
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .site-title .highlight {
        color: var(--accent-yellow-light);
    }

    /* Navigation principale */
    .main-nav {
        display: none;
        gap: 1.5rem;
    }

    @media (min-width: 768px) {
        .main-nav {
            display: flex;
        }
    }

    .nav-link {
        color: var(--text-white);
        text-decoration: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        position: relative;
        overflow: hidden;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(254, 240, 138, 0.1), transparent);
        transition: left 0.5s ease;
    }

    .nav-link:hover::before {
        left: 100%;
    }

    .nav-link:hover,
    .nav-link.active {
        color: var(--accent-yellow-light);
        background-color: rgba(254, 240, 138, 0.1);
        transform: translateY(-1px);
    }

    .nav-link i {
        font-size: 0.875rem;
    }

    /* Section utilisateur */
    .user-section {
        position: relative;
    }

    /* Bouton utilisateur connecté */
    .user-button {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-white);
        background: none;
        border: none;
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
    }

    .user-button:hover {
        color: var(--accent-yellow-light);
        background-color: rgba(255, 255, 255, 0.1);
    }

    /* Avatar utilisateur */
    .user-avatar {
        width: 2.5rem;
        height: 2.5rem;
        background: linear-gradient(135deg, var(--accent-yellow), var(--accent-yellow-dark));
        color: var(--primary-green-darker);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.125rem;
        border: 2px solid var(--accent-yellow-light);
        box-shadow: var(--shadow-lg);
        text-shadow: none;
    }

    /* Informations utilisateur */
    .user-info {
        display: none;
        text-align: left;
    }

    @media (min-width: 1024px) {
        .user-info {
            display: block;
        }
    }

    .user-greeting {
        font-weight: 500;
        font-size: 0.875rem;
        opacity: 0.9;
    }

    .user-name {
        color: var(--accent-yellow-light);
        font-size: 0.875rem;
        font-weight: 600;
    }

    .chevron-icon {
        font-size: 0.75rem;
        transition: transform 0.2s ease;
    }

    .user-section:hover .chevron-icon {
        transform: rotate(180deg);
    }

    /* Menu déroulant utilisateur */
    .dropdown-menu {
        position: absolute;
        right: 0;
        top: calc(100% + 0.5rem);
        width: 16rem;
        background: var(--text-white);
        border-radius: 0.5rem;
        box-shadow: var(--shadow-xl);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.2s ease;
        z-index: 50;
        border: 1px solid var(--text-gray-200);
        overflow: hidden;
    }

    .user-section:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    /* En-tête du menu déroulant */
    .dropdown-header {
        padding: 1rem;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-bottom: 1px solid var(--text-gray-200);
    }

    .dropdown-user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .dropdown-avatar {
        width: 3rem;
        height: 3rem;
        background: linear-gradient(135deg, var(--primary-green-light), var(--primary-green));
        color: var(--text-white);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.125rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .dropdown-user-details h3 {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-gray-800);
        margin-bottom: 0.125rem;
    }

    .dropdown-user-details .user-type {
        font-size: 0.75rem;
        color: var(--text-gray-600);
    }

    .dropdown-user-details .user-email {
        font-size: 0.75rem;
        color: var(--primary-green-light);
        font-weight: 500;
    }

    .user-greeting-text {
        font-size: 0.75rem;
        color: var(--text-gray-600);
        font-style: italic;
        margin-top: 0.5rem;
    }

    /* Options du menu déroulant */
    .dropdown-options {
        padding: 0.5rem 0;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        color: var(--text-gray-700);
        text-decoration: none;
        font-size: 0.875rem;
        transition: all 0.15s ease;
        border-left: 4px solid transparent;
    }

    .dropdown-item:hover {
        background-color: #f0fdf4;
        color: var(--primary-green-dark);
        border-left-color: var(--primary-green-light);
    }

    .dropdown-item i {
        color: var(--primary-green-light);
        width: 1rem;
        margin-right: 0.75rem;
    }

    .dropdown-item-content .item-title {
        font-weight: 500;
        margin-bottom: 0.125rem;
    }

    .dropdown-item-content .item-subtitle {
        font-size: 0.75rem;
        color: var(--text-gray-500);
    }

    /* Divider */
    .dropdown-divider {
        border-top: 1px solid var(--text-gray-100);
        margin: 0.5rem 0;
    }

    /* Logout item */
    .dropdown-item.logout {
        color: var(--text-red-600);
    }

    .dropdown-item.logout:hover {
        background-color: #fef2f2;
        color: var(--text-red-600);
        border-left-color: var(--text-red-500);
    }

    .dropdown-item.logout i {
        color: var(--text-red-600);
    }

    .dropdown-item.logout .item-subtitle {
        color: #fca5a5;
    }

    /* Boutons pour utilisateur non connecté */
    .auth-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        font-size: 0.875rem;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--accent-yellow), var(--accent-yellow-dark));
        color: var(--primary-green-darker);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--accent-yellow-dark), #a16207);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .btn-secondary {
        border: 1px solid var(--text-white);
        color: var(--text-white);
        background: transparent;
    }

    .btn-secondary:hover {
        background: var(--text-white);
        color: var(--primary-green-dark);
    }

    /* Menu mobile toggle */
    .mobile-menu-toggle {
        display: block;
        background: none;
        border: none;
        color: var(--text-white);
        font-size: 1.25rem;
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 0.25rem;
        transition: all 0.2s ease;
    }

    @media (min-width: 768px) {
        .mobile-menu-toggle {
            display: none;
        }
    }

    .mobile-menu-toggle:hover {
        color: var(--accent-yellow-light);
        background-color: rgba(255, 255, 255, 0.1);
    }

    /* Menu mobile */
    .mobile-menu {
        display: none;
        padding: 1rem 0;
        background: var(--primary-green-darker);
    }

    .mobile-menu.active {
        display: block;
        animation: slideDown 0.3s ease;
    }

    @media (min-width: 768px) {
        .mobile-menu {
            display: none !important;
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .mobile-nav-item {
        display: block;
        color: var(--text-white);
        text-decoration: none;
        padding: 0.5rem 0;
        transition: all 0.2s ease;
        border-left: 4px solid transparent;
        padding-left: 1rem;
    }

    .mobile-nav-item:hover {
        color: var(--accent-yellow-light);
        border-left-color: var(--accent-yellow-light);
        background-color: rgba(254, 240, 138, 0.1);
    }

    .mobile-nav-item i {
        margin-right: 0.5rem;
        width: 1rem;
    }

    /* Section utilisateur mobile */
    .mobile-user-section {
        border-top: 1px solid var(--primary-green-light);
        margin-top: 1rem;
        padding-top: 1rem;
    }

    .mobile-user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        padding: 0 1rem;
    }

    .mobile-user-avatar {
        width: 2.5rem;
        height: 2.5rem;
        background: linear-gradient(135deg, var(--accent-yellow), var(--accent-yellow-dark));
        color: var(--primary-green-darker);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.125rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .mobile-user-details h3 {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-white);
    }

    .mobile-user-details .user-type {
        font-size: 0.75rem;
        color: var(--accent-yellow-light);
    }

    /* Boutons mobile auth */
    .mobile-auth-buttons {
        margin-top: 1rem;
        padding: 0 1rem;
    }

    .mobile-auth-buttons .btn {
        width: 100%;
        justify-content: center;
        margin-bottom: 0.5rem;
    }

    /* Animations et effets */
    .fade-in {
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .slide-in-right {
        animation: slideInRight 0.3s ease;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Responsive design amélioré */
    @media (max-width: 640px) {
        .header-content {
            padding: 0.5rem 0;
        }

        .site-title {
            font-size: 1.5rem;
        }

        .logo i {
            font-size: 1.5rem;
        }

        .container {
            padding: 0 0.75rem;
        }

        .dropdown-menu {
            width: 100vw;
            left: 0;
            right: 0;
            border-radius: 0;
            margin-top: 0;
        }
    }

    /* Focus states pour l'accessibilité */
    .nav-link:focus,
    .user-button:focus,
    .btn:focus,
    .mobile-menu-toggle:focus,
    .dropdown-item:focus {
        outline: 2px solid var(--accent-yellow-light);
        outline-offset: 2px;
    }

    /* États de chargement */
    .loading {
        opacity: 0.7;
        pointer-events: none;
    }

    .loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 1rem;
        height: 1rem;
        margin: -0.5rem 0 0 -0.5rem;
        border: 2px solid transparent;
        border-top: 2px solid var(--accent-yellow);
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* High contrast mode support */
    @media (prefers-contrast: high) {
        .header {
            border-bottom: 2px solid var(--text-white);
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--text-white);
            color: var(--primary-green-darker);
        }
    }

    /* Reduced motion support */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }

    /* Print styles */
    @media print {
        .header {
            position: static;
            box-shadow: none;
            background: var(--text-white) !important;
            color: var(--text-gray-800) !important;
        }

        .dropdown-menu,
        .mobile-menu {
            display: none !important;
        }
    }
</style>
<script>
    // Fonction pour afficher une page
    function showPage(page) {
        // Logique pour afficher la page correspondante
        console.log("Afficher la page :", page);
        // Vous pouvez ajouter ici le code pour charger le contenu de la page
    }

    // Fonction pour basculer le menu mobile
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }
    // Fermer le menu mobile en cliquant à l'extérieur
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('mobile-menu');
        const toggleButton = document.querySelector('.md:hidden');

        if (!menu.contains(event.target) && !toggleButton.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });
    // Fermer le menu mobile en cliquant sur un lien
    const mobileLinks = document.querySelectorAll('#mobile-menu a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.add('hidden');
        });
    });
    // Fermer le menu utilisateur en cliquant à l'extérieur
    document.addEventListener('click', function(event) {
        const userMenu = document.querySelector('.group');
        if (!userMenu.contains(event.target)) {
            const dropdown = userMenu.querySelector('.absolute');
            if (dropdown) {
                dropdown.classList.add('invisible', 'opacity-0');
            }
        }
    });
    // Ouvrir le menu utilisateur au clic
    document.querySelector('.group > button').addEventListener('click', function(event) {
        event.stopPropagation(); // Empêche la propagation du clic
        const dropdown = this.nextElementSibling;
        if (dropdown) {
            dropdown.classList.toggle('invisible');
            dropdown.classList.toggle('opacity-0');
        }
    });
</script>