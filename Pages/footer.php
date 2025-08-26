<!-- Footer -->
<footer class="bg-gray-900 text-white pt-12 pb-6">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <div class="logo">
                        <i class="fas fa-mosque"></i>
                    </div>
                    <h3 class="text-xl font-bold">
                        Biblio<span class="text-yellow-300">Islam</span>
                    </h3>
                </div>
                <p class="text-gray-400">
                    Notre mission est de rendre accessible la connaissance islamique à
                    travers un système de location de livres abordable.
                </p>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Liens rapides</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="text-gray-400 hover:text-yellow-300" onclick="showPage('home')">Accueil</a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-400 hover:text-yellow-300" onclick="showPage('books')">Livres</a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-400 hover:text-yellow-300"
                            onclick="showPage('authors')">Auteurs</a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-400 hover:text-yellow-300"
                            onclick="showPage('rentals')">Locations</a>
                    </li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Contact</h4>
                <ul class="space-y-2 text-gray-400">
                    <li class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-2 text-yellow-300"></i> 123
                        Rue de la Mosquée, Paris
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone mr-2 text-yellow-300"></i> +33 1 23 45 67
                        89
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-2 text-yellow-300"></i>
                        contact@biblioislam.fr
                    </li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Newsletter</h4>
                <p class="text-gray-400 mb-4">
                    Abonnez-vous pour recevoir nos dernières nouveautés.
                </p>
                <div class="flex">
                    <input type="email" placeholder="Votre email"
                        class="px-3 py-2 bg-gray-800 text-white rounded-l focus:outline-none w-full" />
                    <button class="bg-yellow-500 text-green-900 px-4 py-2 rounded-r font-bold">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-6 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-400 mb-4 md:mb-0">
                © 2023 BiblioIslam. Tous droits réservés.
            </p>
            <div class="flex space-x-4">
                <a href="#" class="text-gray-400 hover:text-yellow-300"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-gray-400 hover:text-yellow-300"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-gray-400 hover:text-yellow-300"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
</footer>