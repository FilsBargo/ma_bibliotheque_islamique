<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Ma Bibliothèque Islamique</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../Pages des Styles/contact.css">
</head>

<body>


    <main class="main-content">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title">Contactez-nous</h1>
                    <p class="hero-subtitle">
                        Notre équipe est là pour vous accompagner dans votre parcours de lecture islamique.
                        N'hésitez pas à nous faire part de vos questions ou suggestions.
                    </p>
                </div>
                <div class="hero-graphic">
                    <div class="floating-elements">
                        <div class="float-item"><i class="fas fa-envelope"></i></div>
                        <div class="float-item"><i class="fas fa-phone"></i></div>
                        <div class="float-item"><i class="fas fa-comments"></i></div>
                        <div class="float-item"><i class="fas fa-headset"></i></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Options -->
        <section class="contact-options">
            <div class="container">
                <h2 class="section-title">Comment nous joindre ?</h2>
                <div class="options-grid">
                    <div class="option-card">
                        <div class="option-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>Email</h3>
                        <p>Écrivez-nous pour toute question détaillée</p>
                        <div class="contact-info">
                            <a href="mailto:contact@mabiblioislamique.com">contact@mabiblioislamique.com</a>
                            <span class="response-time">Réponse sous 24h</span>
                        </div>
                    </div>

                    <div class="option-card">
                        <div class="option-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3>Téléphone</h3>
                        <p>Appelez-nous pour une assistance immédiate</p>
                        <div class="contact-info">
                            <a href="tel:+33123456789">+33 1 23 45 67 89</a>
                            <span class="response-time">Lun-Ven 9h-18h</span>
                        </div>
                    </div>

                    <div class="option-card">
                        <div class="option-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3>Chat en ligne</h3>
                        <p>Discussion instantanée avec notre équipe</p>
                        <div class="contact-info">
                            <button class="chat-btn" onclick="openChat()">Démarrer le chat</button>
                            <span class="response-time">Support 24/7</span>
                        </div>
                    </div>

                    <div class="option-card">
                        <div class="option-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <h3>WhatsApp</h3>
                        <p>Contactez-nous sur WhatsApp</p>
                        <div class="contact-info">
                            <a href="https://wa.me/33123456789" target="_blank">+33 1 23 45 67 89</a>
                            <span class="response-time">Réponse rapide</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Forms -->
        <section class="contact-forms">
            <div class="container">
                <div class="forms-wrapper">
                    <!-- Main Contact Form -->
                    <div class="form-section">
                        <div class="form-header">
                            <h2>Envoyez-nous un message</h2>
                            <p>Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.
                            </p>
                        </div>

                        <form class="contact-form" id="contactForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName">Prénom *</label>
                                    <input type="text" id="firstName" name="firstName" required>
                                </div>
                                <div class="form-group">
                                    <label for="lastName">Nom *</label>
                                    <input type="text" id="lastName" name="lastName" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" id="email" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Téléphone</label>
                                    <input type="tel" id="phone" name="phone">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="subject">Sujet *</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Sélectionnez un sujet</option>
                                    <option value="support">Support technique</option>
                                    <option value="billing">Facturation</option>
                                    <option value="suggestion">Suggestion de livre</option>
                                    <option value="partnership">Partenariat</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea id="message" name="message" rows="6"
                                    placeholder="Décrivez votre demande en détail..." required></textarea>
                                <div class="char-count">
                                    <span id="charCount">0</span>/500 caractères
                                </div>
                            </div>

                            <div class="form-group checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" id="newsletter" name="newsletter">
                                    <span class="checkbox-custom"></span>
                                    Je souhaite recevoir la newsletter avec les nouveautés
                                </label>
                            </div>

                            <div class="form-group checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" id="terms" name="terms" required>
                                    <span class="checkbox-custom"></span>
                                    J'accepte les <a href="#" class="link">conditions d'utilisation</a> *
                                </label>
                            </div>

                            <button type="submit" class="submit-btn">
                                <i class="fas fa-paper-plane"></i>
                                Envoyer le message
                            </button>
                        </form>
                    </div>

                    <!-- Quick Contact Sidebar -->
                    <div class="sidebar-section">
                        <div class="quick-contact">
                            <h3>Contact rapide</h3>
                            <div class="quick-contact-items">
                                <div class="quick-item">
                                    <i class="fas fa-question-circle"></i>
                                    <div>
                                        <strong>Questions fréquentes</strong>
                                        <p>Consultez notre FAQ</p>
                                        <a href="#" class="quick-link">Voir la FAQ →</a>
                                    </div>
                                </div>

                                <div class="quick-item">
                                    <i class="fas fa-book-reader"></i>
                                    <div>
                                        <strong>Aide à la lecture</strong>
                                        <p>Guide d'utilisation</p>
                                        <a href="#" class="quick-link">Voir le guide →</a>
                                    </div>
                                </div>

                                <div class="quick-item">
                                    <i class="fas fa-credit-card"></i>
                                    <div>
                                        <strong>Problème de paiement</strong>
                                        <p>Support facturation</p>
                                        <a href="#" class="quick-link">Contactez-nous →</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="office-info">
                            <h3>Nos bureaux</h3>
                            <div class="office-details">
                                <div class="office-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>
                                        <strong>Adresse</strong>
                                        <p>123 Rue de la Paix<br>75001 Paris, France</p>
                                    </div>
                                </div>

                                <div class="office-item">
                                    <i class="fas fa-clock"></i>
                                    <div>
                                        <strong>Horaires</strong>
                                        <p>Lun-Ven: 9h-18h<br>Sam: 10h-16h<br>Dim: Fermé</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="faq-section">
            <div class="container">
                <h2 class="section-title">Questions fréquentes</h2>
                <div class="faq-container">
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h3>Comment fonctionne la location de livres ?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Notre système de location vous permet de louer des livres à l'heure. Vous payez
                                uniquement pour le temps de lecture effectif. Une fois votre session terminée, le livre
                                est automatiquement rendu.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h3>Puis-je lire hors ligne ?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Oui, vous pouvez télécharger les livres pour une lecture hors ligne pendant la durée de
                                votre location. Les livres restent accessibles tant que votre location est active.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h3>Comment recharger mon solde ?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Vous pouvez recharger votre solde via votre profil utilisateur. Nous acceptons les cartes
                                bancaires, PayPal et les virements bancaires. Le rechargement est instantané.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h3>Y a-t-il des frais cachés ?</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Non, aucun frais caché. Le prix affiché par heure est le prix final. Pas de frais
                                d'inscription, pas de frais de service supplémentaire.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Social Media & Newsletter -->
        <section class="social-newsletter">
            <div class="container">
                <div class="social-newsletter-content">
                    <div class="social-section">
                        <h3>Suivez-nous</h3>
                        <p>Restez connecté avec notre communauté</p>
                        <div class="social-links">
                            <a href="#" class="social-link facebook">
                                <i class="fab fa-facebook-f"></i>
                                <span>Facebook</span>
                            </a>
                            <a href="#" class="social-link twitter">
                                <i class="fab fa-twitter"></i>
                                <span>Twitter</span>
                            </a>
                            <a href="#" class="social-link instagram">
                                <i class="fab fa-instagram"></i>
                                <span>Instagram</span>
                            </a>
                            <a href="#" class="social-link youtube">
                                <i class="fab fa-youtube"></i>
                                <span>YouTube</span>
                            </a>
                            <a href="#" class="social-link telegram">
                                <i class="fab fa-telegram"></i>
                                <span>Telegram</span>
                            </a>
                        </div>
                    </div>

                    <div class="newsletter-section">
                        <h3>Newsletter</h3>
                        <p>Recevez nos dernières nouveautés et offres spéciales</p>
                        <form class="newsletter-form" id="newsletterForm">
                            <div class="newsletter-input">
                                <input type="email" placeholder="Votre adresse email" required>
                                <button type="submit">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>


    <!-- Success Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content success">
            <div class="modal-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Message envoyé !</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Merci pour votre message. Notre équipe vous répondra dans les plus brefs délais.</p>
                <button class="btn-primary" onclick="closeModal()">Fermer</button>
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner">
            <i class="fas fa-spinner fa-spin"></i>
        </div>
    </div>

    <script>
        // Character counter for textarea
        document.getElementById('message').addEventListener('input', function() {
            const charCount = this.value.length;
            document.getElementById('charCount').textContent = charCount;
        });

        // Form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Show loading
            document.getElementById('loadingSpinner').style.display = 'flex';

            // Simulate form submission
            setTimeout(() => {
                document.getElementById('loadingSpinner').style.display = 'none';
                document.getElementById('successModal').style.display = 'flex';
                this.reset();
                document.getElementById('charCount').textContent = '0';
            }, 2000);
        });

        // Newsletter form
        document.getElementById('newsletterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Merci pour votre inscription à notre newsletter !');
            this.reset();
        });

        // FAQ Toggle
        function toggleFAQ(element) {
            const faqItem = element.parentElement;
            const isActive = faqItem.classList.contains('active');

            // Close all FAQ items
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });

            // Open clicked item if it wasn't active
            if (!isActive) {
                faqItem.classList.add('active');
            }
        }

        // Open chat function
        function openChat() {
            alert('Fonctionnalité de chat en cours de développement. Utilisez le formulaire de contact pour le moment.');
        }

        // Close modal
        function closeModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        // Floating animation for hero elements
        function animateFloatingElements() {
            const floatItems = document.querySelectorAll('.float-item');
            floatItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.5}s`;
                item.style.animation = 'float 3s ease-in-out infinite';
            });
        }

        // Initialize animations when page loads
        document.addEventListener('DOMContentLoaded', function() {
            animateFloatingElements();
        });
    </script>
</body>

</html>