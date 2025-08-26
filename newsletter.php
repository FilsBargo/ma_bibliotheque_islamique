<?php
session_start();

// Configuration de la base de données
$host = 'localhost';
$dbname = 'bibliotheque_islamique';
$username = 'root';
$password = '70446100';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$message = '';
$type_message = '';

// Traitement du formulaire
if ($_POST) {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');

    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Veuillez saisir une adresse email valide.";
        $type_message = "error";
    } else {
        try {
            // Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT id FROM newsletter WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $message = "Cette adresse email est déjà inscrite à notre newsletter.";
                $type_message = "warning";
            } else {
                // Génération du token de confirmation
                $token = bin2hex(random_bytes(32));

                // Insertion en base
                $stmt = $pdo->prepare("INSERT INTO newsletter (email, nom, prenom, token_confirmation) VALUES (?, ?, ?, ?)");
                $stmt->execute([$email, $nom, $prenom, $token]);

                // Envoi de l'email de confirmation (simulation)
                $lien_confirmation = "http://votre-site.com/confirmer_newsletter.php?token=" . $token;

                // Ici vous devriez intégrer votre système d'envoi d'emails
                // mail($email, "Confirmation d'inscription", "Cliquez sur ce lien : $lien_confirmation");

                $message = "Inscription réussie ! Un email de confirmation vous a été envoyé.";
                $type_message = "success";

                // Log de l'inscription
                $stmt = $pdo->prepare("INSERT INTO newsletter_logs (newsletter_id, type_email, objet, statut) VALUES (LAST_INSERT_ID(), 'confirmation', 'Confirmation d\'inscription newsletter', 'envoye')");
                $stmt->execute();
            }
        } catch (PDOException $e) {
            $message = "Une erreur est survenue lors de l'inscription.";
            $type_message = "error";
            error_log("Erreur newsletter : " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Newsletter - Bibliothèque Islamique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .fade-in {
            animation: fadeIn 0.5s ease-in;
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
    </style>
</head>

<body class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-md">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-green-700 mb-2">
                    📚 Inscription Newsletter
                </h1>
                <p class="text-gray-600">
                    Rejoignez notre communauté de lecteurs passionnés
                </p>
            </div>

            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-lg fade-in <?php
                                                        echo $type_message == 'success' ? 'bg-green-100 text-green-700 border border-green-300' : ($type_message == 'warning' ? 'bg-yellow-100 text-yellow-700 border border-yellow-300' :
                                                            'bg-red-100 text-red-700 border border-red-300');
                                                        ?>">
                    <p class="font-medium"><?php echo htmlspecialchars($message); ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse email *
                    </label>
                    <input type="email" id="email" name="email" required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        placeholder="votre@email.com">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="prenom" class="block text-sm font-medium text-gray-700 mb-2">
                            Prénom
                        </label>
                        <input type="text" id="prenom" name="prenom"
                            value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                            placeholder="Votre prénom">
                    </div>
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                            Nom
                        </label>
                        <input type="text" id="nom" name="nom"
                            value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                            placeholder="Votre nom">
                    </div>
                </div>

                <div class="bg-green-50 p-4 rounded-lg">
                    <h3 class="font-medium text-green-800 mb-2">Ce que vous recevrez :</h3>
                    <ul class="text-sm text-green-700 space-y-1">
                        <li>• Nouvelles publications de livres islamiques</li>
                        <li>• Recommandations personnalisées</li>
                        <li>• Actualités de la communauté</li>
                        <li>• Contenu exclusif et ressources gratuites</li>
                    </ul>
                </div>

                <button type="submit"
                    class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                    S'inscrire maintenant
                </button>

                <p class="text-xs text-gray-500 text-center">
                    En vous inscrivant, vous acceptez de recevoir nos emails.
                    Vous pouvez vous désinscrire à tout moment.
                </p>
            </form>

            <div class="mt-8 text-center">
                <a href="savoir_plus.php" class="text-green-700 hover:text-green-800 font-medium transition">
                    En savoir plus sur notre bibliothèque →
                </a>
            </div>
        </div>
    </div>

    <script>
        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            form.classList.add('fade-in');
        });

        // Validation côté client
        document.querySelector('form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Veuillez saisir une adresse email valide.');
                return;
            }
        });
    </script>
</body>

</html>