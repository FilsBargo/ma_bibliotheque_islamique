<?php
// Statistiques simulées (vous pouvez les récupérer depuis votre base de données)
$stats = [
    'total_livres' => 1250,
    'total_auteurs' => 320,
    'total_lecteurs' => 15400,
    'total_telechargements' => 89500
];

// Catégories de livres
$categories = [
    ['nom' => 'Coran et Tafsir', 'count' => 180, 'icon' => '📖'],
    ['nom' => 'Hadith et Sunnah', 'count' => 165, 'icon' => '📜'],
    ['nom' => 'Fiqh (Jurisprudence)', 'count' => 220, 'icon' => '⚖️'],
    ['nom' => 'Aqida (Croyance)', 'count' => 140, 'icon' => '🕌'],
    ['nom' => 'Histoire Islamique', 'count' => 190, 'icon' => '🏛️'],
    ['nom' => 'Spiritualité', 'count' => 135, 'icon' => '🤲'],
    ['nom' => 'Biographies', 'count' => 120, 'icon' => '👤'],
    ['nom' => 'Langue Arabe', 'count' => 90, 'icon' => '🔤']
];

// Témoignages
$testimonials = [
    [
        'nom' => 'Ahmed B.',
        'texte' => 'Une ressource inestimable pour approfondir ma connaissance de l\'Islam. La qualité des ouvrages est exceptionnelle.',
        'note' => 5
    ],
    [
        'nom' => 'Fatima S.',
        'texte' => 'J\'ai découvert des livres que je n\'aurais jamais trouvés ailleurs. L\'interface est simple et efficace.',
        'note' => 5
    ],
    [
        'nom' => 'Omar K.',
        'texte' => 'Parfait pour mes études islamiques. La classification par catégorie facilite grandement les recherches.',
        'note' => 4
    ]
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>En savoir plus - Bibliothèque Islamique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }

        .slide-up {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .gradient-bg {
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Header -->
    <header class="gradient-bg text-white">
        <div class="container mx-auto px-4 py-16 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6 fade-in">
                📚 Votre Bibliothèque Islamique
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto fade-in">
                Découvrez une collection exceptionnelle de livres islamiques authentiques,
                soigneusement sélectionnés pour enrichir votre parcours spirituel et intellectuel.
            </p>
            <a href="inscription_newsletter.php"
                class="inline-block bg-yellow-500 hover:bg-yellow-600 text-green-900 font-bold px-8 py-4 rounded-lg transition transform hover:scale-105">
                Rejoindre la communauté
            </a>
        </div>
    </header>

    <!-- Statistiques -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="slide-up">
                    <div class="text-3xl md:text-4xl font-bold text-green-700 mb-2">
                        <?php echo number_format($stats['total_livres']); ?>
                    </div>
                    <div class="text-gray-600 font-medium">Livres disponibles</div>
                </div>
                <div class="slide-up" style="animation-delay: 0.1s;">
                    <div class="text-3xl md:text-4xl font-bold text-green-700 mb-2">
                        <?php echo number_format($stats['total_auteurs']); ?>
                    </div>
                    <div class="text-gray-600 font-medium">Auteurs référencés</div>
                </div>
                <div class="slide-up" style="animation-delay: 0.2s;">
                    <div class="text-3xl md:text-4xl font-bold text-green-700 mb-2">
                        <?php echo number_format($stats['total_lecteurs']); ?>
                    </div>
                    <div class="text-gray-600 font-medium">Lecteurs actifs</div>
                </div>
                <div class="slide-up" style="animation-delay: 0.3s;">
                    <div class="text-3xl md:text-4xl font-bold text-green-700 mb-2">
                        <?php echo number_format($stats['total_telechargements']); ?>
                    </div>
                    <div class="text-gray-600 font-medium">Locations</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Catégories -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12">
                Nos Catégories de Livres
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($categories as $index => $category): ?>
                    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition slide-up"
                        style="animation-delay: <?php echo $index * 0.1; ?>s;">
                        <div class="text-4xl mb-4"><?php echo $category['icon']; ?></div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">
                            <?php echo htmlspecialchars($category['nom']); ?>
                        </h3>
                        <p class="text-green-700 font-medium">
                            <?php echo $category['count']; ?> livres
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Fonctionnalités -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12">
                Pourquoi nous choisir ?
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center slide-up">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl text-green-700">✅</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Contenu Authentique</h3>
                    <p class="text-gray-600">
                        Tous nos livres sont vérifiés par des érudits qualifiés pour garantir
                        leur authenticité et leur conformité aux enseignements islamiques.
                    </p>
                </div>
                <div class="text-center slide-up" style="animation-delay: 0.2s;">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl text-green-700">🔍</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Recherche Avancée</h3>
                    <p class="text-gray-600">
                        Trouvez facilement le livre que vous cherchez grâce à notre système
                        de recherche par auteur, sujet, école juridique et bien plus.
                    </p>
                </div>
                <div class="text-center slide-up" style="animation-delay: 0.4s;">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl text-green-700">💝</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Accès Gratuit</h3>
                    <p class="text-gray-600">
                        La connaissance islamique doit être accessible à tous.
                        C'est pourquoi notre bibliothèque est entièrement gratuite.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Témoignages -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12">
                Ce que disent nos lecteurs
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                    <div class="bg-white rounded-lg shadow-md p-6 slide-up"
                        style="animation-delay: <?php echo $index * 0.2; ?>s;">
                        <div class="flex mb-4">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <span class="text-yellow-400 text-xl">
                                    <?php echo $i < $testimonial['note'] ? '⭐' : '☆'; ?>
                                </span>
                            <?php endfor; ?>
                        </div>
                        <p class="text-gray-600 mb-4 italic">
                            "<?php echo htmlspecialchars($testimonial['texte']); ?>"
                        </p>
                        <div class="font-bold text-green-700">
                            - <?php echo htmlspecialchars($testimonial['nom']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="py-16 gradient-bg text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">
                Rejoignez notre communauté dès maintenant
            </h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">
                Recevez nos dernières publications, recommandations personnalisées
                et contenus exclusifs directement dans votre boîte mail.
            </p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="newsletter.php"
                    class="bg-yellow-500 hover:bg-yellow-600 text-green-900 font-bold px-8 py-4 rounded-lg transition transform hover:scale-105">
                    S'inscrire maintenant
                </a>
                <a href="#top"
                    class="bg-transparent hover:bg-green-800 border-2 border-white text-white font-bold px-8 py-4 rounded-lg transition">
                    Retour en haut
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-4">© 2025 Bibliothèque Islamique. Tous droits réservés.</p>
            <div class="flex justify-center space-x-6">
                <a href="#" class="text-gray-400 hover:text-white transition">Contact</a>
                <a href="#" class="text-gray-400 hover:text-white transition">Mentions légales</a>
                <a href="#" class="text-gray-400 hover:text-white transition">Politique de confidentialité</a>
            </div>
        </div>
    </footer>

    <script>
        // Animation au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        document.addEventListener('DOMContentLoaded', function() {
            // Observer tous les éléments avec animation
            const animatedElements = document.querySelectorAll('.slide-up, .fade-in');
            animatedElements.forEach(el => {
                el.style.animationPlayState = 'paused';
                observer.observe(el);
            });

            // Smooth scroll pour les liens d'ancrage
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>