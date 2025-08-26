<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories - MaBiblioIslamique</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="categories.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <h1><i class="fas fa-th-large"></i> Nos Catégories</h1>
            <p>Explorez notre vaste collection organisée par domaines de la science islamique</p>
        </div>
    </header>

    <!-- Contrôles et filtres -->
    <section class="controls-section">
        <div class="controls">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Rechercher une catégorie..." id="categorySearch">
            </div>
            
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">
                    <i class="fas fa-th"></i> Toutes
                </button>
                <button class="filter-btn" data-filter="religious">
                    <i class="fas fa-star-and-crescent"></i> Sciences religieuses
                </button>
                <button class="filter-btn" data-filter="practical">
                    <i class="fas fa-hands-praying"></i> Pratique
                </button>
                <button class="filter-btn" data-filter="intellectual">
                    <i class="fas fa-brain"></i> Sciences intellectuelles
                </button>
                <button class="filter-btn" data-filter="spiritual">
                    <i class="fas fa-heart"></i> Spiritualité
                </button>
            </div>
            
            <select class="sort-select" id="sortSelect">
                <option value="name">Nom A-Z</option>
                <option value="name-desc">Nom Z-A</option>
                <option value="books">Plus de livres</option>
                <option value="popularity">Popularité</option>
                <option value="recent">Récent</option>
            </select>
        </div>
    </section>

    <!-- Statistiques -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-th-large stat-icon"></i>
                <div class="stat-number">28</div>
                <div class="stat-label">Catégories au total</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-star-and-crescent stat-icon"></i>
                <div class="stat-number">12</div>
                <div class="stat-label">Sciences religieuses</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-hands-praying stat-icon"></i>
                <div class="stat-number">8</div>
                <div class="stat-label">Pratique religieuse</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-book stat-icon"></i>
                <div class="stat-number">1,834</div>
                <div class="stat-label">Livres disponibles</div>
            </div>
        </div>
    </section>

    <!-- Grille des catégories -->
    <section class="categories-section">
        <div class="categories-grid" id="categoriesGrid">
            <!-- Catégorie 1 -->
            <div class="category-card" data-category="religious">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3 class="category-name">Tafsir et Sciences du Coran</h3>
                    <p class="category-description">Exégèse coranique, sciences de la révélation, études linguistiques</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">127</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.8</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">2.3k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Exégèse</span>
                        <span class="tag">Linguistique</span>
                        <span class="tag">Révélation</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">Ibn Kathir</span>
                        <span class="author-mini">At-Tabari</span>
                        <span class="author-mini">Al-Qurtubi</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('tafsir')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('tafsir')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 2 -->
            <div class="category-card" data-category="religious">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-scroll"></i>
                    </div>
                    <h3 class="category-name">Hadith et Sciences du Hadith</h3>
                    <p class="category-description">Traditions prophétiques, chaînes de transmission, critique du hadith</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">98</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.9</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">1.9k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Sahih</span>
                        <span class="tag">Sunan</span>
                        <span class="tag">Isnad</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">Al-Bukhari</span>
                        <span class="author-mini">Muslim</span>
                        <span class="author-mini">Abu Dawud</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('hadith')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('hadith')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 3 -->
            <div class="category-card" data-category="religious">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3 class="category-name">Fiqh et Jurisprudence</h3>
                    <p class="category-description">Droit islamique, écoles juridiques, fatwas et ijtihad</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">156</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.7</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">2.7k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Hanafi</span>
                        <span class="tag">Maliki</span>
                        <span class="tag">Shafi'i</span>
                        <span class="tag">Hanbali</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">As-Sarakhsi</span>
                        <span class="author-mini">Ibn Qudama</span>
                        <span class="author-mini">An-Nawawi</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('fiqh')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('fiqh')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 4 -->
            <div class="category-card" data-category="religious">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="category-name">Aqida et Théologie</h3>
                    <p class="category-description">Croyance islamique, théologie, débats doctrinaux</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">87</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.6</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">1.5k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Tawhid</span>
                        <span class="tag">Kalam</span>
                        <span class="tag">Ash'ari</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">At-Tahawi</span>
                        <span class="author-mini">Al-Ash'ari</span>
                        <span class="author-mini">Ibn Taymiyyah</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('aqida')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('aqida')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 5 -->
            <div class="category-card" data-category="spiritual">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="category-name">Tasawwuf et Spiritualité</h3>
                    <p class="category-description">Soufisme, purification de l'âme, spiritualité islamique</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">73</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.8</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">1.2k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Tazkiya</span>
                        <span class="tag">Ihsan</span>
                        <span class="tag">Tariqa</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">Al-Ghazali</span>
                        <span class="author-mini">Ibn Arabi</span>
                        <span class="author-mini">Al-Qushayri</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('tasawwuf')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('tasawwuf')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 6 -->
            <div class="category-card" data-category="practical">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-praying-hands"></i>
                    </div>
                    <h3 class="category-name">Ibadah et Pratique</h3>
                    <p class="category-description">Adoration, prière, jeûne, pèlerinage, pratiques quotidiennes</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">92</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.9</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">3.1k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Salah</span>
                        <span class="tag">Zakah</span>
                        <span class="tag">Hajj</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">Ibn Khuzayma</span>
                        <span class="author-mini">Al-Albani</span>
                        <span class="author-mini">Ibn Baz</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('ibadah')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('ibadah')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 7 -->
            <div class="category-card" data-category="intellectual">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3 class="category-name">Philosophie Islamique</h3>
                    <p class="category-description">Falsafa, logique, métaphysique, philosophie musulmane</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">64</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.5</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">890</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Falsafa</span>
                        <span class="tag">Mantiq</span>
                        <span class="tag">Hikma</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">Ibn Sina</span>
                        <span class="author-mini">Ibn Rushd</span>
                        <span class="author-mini">Al-Farabi</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('philosophy')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('philosophy')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 8 -->
            <div class="category-card" data-category="intellectual">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-scroll"></i>
                    </div>
                    <h3 class="category-name">Histoire Islamique</h3>
                    <p class="category-description">Sira, chroniques, biographies, histoire de la civilisation</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">118</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.7</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">2.1k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Sira</span>
                        <span class="tag">Tabaqat</span>
                        <span class="tag">Tarikh</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">Ibn Hisham</span>
                        <span class="author-mini">At-Tabari</span>
                        <span class="author-mini">Ibn Khaldun</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('history')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('history')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 9 -->
            <div class="category-card" data-category="practical">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="category-name">Akhlaq et Morale</h3>
                    <p class="category-description">Éthique islamique, comportement, relations sociales</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">76</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.8</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">1.8k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Adab</span>
                        <span class="tag">Suluk</span>
                        <span class="tag">Mu'ashara</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">Ibn Miskawayh</span>
                        <span class="author-mini">Al-Jahiz</span>
                        <span class="author-mini">Al-Mawardi</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('akhlaq')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('akhlaq')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catégorie 10 -->
            <div class="category-card" data-category="intellectual">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-language"></i>
                    </div>
                    <h3 class="category-name">Langue Arabe</h3>
                    <p class="category-description">Grammaire, linguistique, littérature, rhétorique arabe</p>
                </div>
                <div class="category-info">
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="category-stat-number">89</span>
                            <span class="category-stat-label">Livres</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">4.6</span>
                            <span class="category-stat-label">Note</span>
                        </div>
                        <div class="category-stat">
                            <span class="category-stat-number">1.4k</span>
                            <span class="category-stat-label">Lectures</span>
                        </div>
                    </div>
                    
                    <div class="category-tags">
                        <span class="tag">Nahw</span>
                        <span class="tag">Sarf</span>
                        <span class="tag">Balagha</span>
                    </div>
                    
                    <div class="category-authors">
                        <span class="author-mini">Sibawayh</span>
                        <span class="author-mini">Ibn Malik</span>
                        <span class="author-mini">Al-Zamakhshari</span>
                    </div>
                    
                    <div class="category-actions">
                        <button class="btn-primary" onclick="viewCategoryBooks('arabic')">
                            <i class="fas fa-book"></i> Voir les livres
                        </button>
                        <button class="btn-secondary" onclick="viewCategoryDetails('arabic')">
                            <i class="fas fa-info-circle"></i> Détails
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modals -->
    <!-- Category Details Modal -->
    <div class="modal" id="categoryModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Détails de la Catégorie</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            
            <div id="categoryModalContent">
                <!-- Category details will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner">
            <i class="fas fa-spinner fa-spin"></i>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div class="toast-container" id="toastContainer">
        <!-- Toast notifications will appear here -->
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-book"></i> MaBiblioIslamique</h3>
                <p>Votre bibliothèque islamique numérique de référence. Accédez à des milliers d'ouvrages authentiques avec notre système de location flexible.</p>
                <div class="social-links">
                    <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" title="Telegram"><i class="fab fa-telegram"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="#" onclick="showSection('accueil')">Accueil</a></li>
                    <li><a href="#" onclick="showSection('livres')">Catalogue</a></li>
                    <li><a href="#" onclick="showSection('categories')">Catégories</a></li>
                    <li><a href="#" onclick="showSection('auteurs')">Auteurs</a></li>
                    <li><a href="#" onclick="showSection('nouveautes')">Nouveautés</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Services</h4>
                <ul>
                    <li><a href="#" onclick="showSection('abonnements')">Abonnements</a></li>
                    <li><a href="#" onclick="showSection('lectures')">Mes Lectures</a></li>
                    <li><a href="#" onclick="showSection('recommandations')">Recommandations</a></li>
                    <li><a href="#" onclick="showSection('communauty')">Communauté</a></li>
                    <li><a href="#" onclick="showSection('evenements')">Événements</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Support</h4>
                <ul>
                    <li><a href="#" onclick="showHelp()">Centre d'aide</a></li>
                    <li><a href="#" onclick="showContact()">Nous contacter</a></li>
                    <li><a href="#" onclick="showFAQ()">FAQ</a></li>
                    <li><a href="#" onclick="showTerms()">Conditions d'utilisation</a></li>
                    <li><a href="#" onclick="showPrivacy()">Politique de confidentialité</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Contact</h4>
                <div class="contact-info">
                    <p><i class="fas fa-envelope"></i> contact@mabiblioislamique.com</p>
                    <p><i class="fas fa-phone"></i> +33 1 23 45 67 89</p>
                    <p><i class="fas fa-map-marker-alt"></i> Paris, France</p>
                    <p><i class="fas fa-clock"></i> Support 24/7</p>
                </div>
                <div class="newsletter">
                    <h5>Newsletter</h5>
                    <div class="newsletter-form">
                        <input type="email" placeholder="Votre email" id="newsletterEmail">
                        <button onclick="subscribeNewsletter()"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p>&copy; 2024 MaBiblioIslamique. Tous droits réservés.</p>
                <div class="footer-badges">
                    <span class="badge">🔒 Sécurisé</span>
                    <span class="badge">✓ Certifié</span>
                    <span class="badge">🌟 Premium</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>