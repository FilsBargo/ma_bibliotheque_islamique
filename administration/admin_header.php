<header class="gradient-bg text-white shadow-xl sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-white bg-opacity-20 rounded-lg">
                    <i class="fas fa-mosque text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">Biblio<span class="text-yellow-300">Islam</span></h1>
                    <p class="text-sm text-green-100">Dashboard Administrateur</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-yellow-300 font-semibold"><?= htmlspecialchars($adminName) ?></p>
                    <p class="text-green-200 text-sm"><?= htmlspecialchars($adminRole) ?></p>
                </div>
                <div class="h-8 w-px bg-white bg-opacity-30"></div>
                <a href="logout.php"
                    class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="hidden sm:inline">Déconnexion</span>
                </a>
            </div>
        </div>
    </div>
</header>