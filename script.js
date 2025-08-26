// Application state
        let currentUser = {
            id: 1,
            name: 'Utilisateur Test',
            balance: 25.50,
            readingTime: 0,
            currentBooks: [],
            readingHistory: []
        };

        let readingTimer = {
            startTime: null,
            totalTime: 0,
            interval: null,
            ratePerDay: 2000 FCFA
        };

        // Sample books data
        const booksData = {
            nouveautes: [
                {
                    id: 1,
                    title: "Tafsir Ibn Kathir - Tome 1",
                    author: "Ibn Kathir",
                    category: "Tafsir",
                    description: "Une exégèse complète et authentique du Noble Coran",
                    content: "Au nom d'Allah, le Tout Miséricordieux, le Très Miséricordieux...\n\nCe livre représente l'une des œuvres les plus importantes de l'exégèse coranique. Ibn Kathir, que Allah lui fasse miséricorde, a compilé dans cette œuvre monumentale les explications les plus authentiques du Coran en s'appuyant sur le Coran lui-même, les hadiths du Prophète (paix et bénédictions sur lui), et les paroles des Compagnons et des Successeurs...\n\n[Le contenu continue avec plusieurs pages d'exégèse détaillée...]"
                },
                {
                    id: 2,
                    title: "Sahih Al-Bukhari",
                    author: "Imam Al-Bukhari",
                    category: "Hadith",
                    description: "Le recueil de hadiths le plus authentique après le Coran",
                    content: "Introduction au Sahih Al-Bukhari...\n\nL'Imam Muhammad ibn Isma'il al-Bukhari a compilé ce recueil avec une rigueur scientifique exceptionnelle. Chaque hadith a été vérifié selon les critères les plus stricts de l'authentification..."
                }
            ],
            populaires: [
                {
                    id: 3,
                    title: "Les Jardins des Vertueux",
                    author: "Imam An-Nawawi",
                    category: "Spiritualité",
                    description: "Un guide pratique vers la piété et la vertu",
                    content: "Préface des Jardins des Vertueux...\n\nL'Imam An-Nawawi a rassemblé dans ce livre précieux les hadiths les plus importants concernant la conduite du musulman..."
                }
            ]
        };

        // Initialize application
        document.addEventListener('DOMContentLoaded', function() {
            showContent('nouveautes');
            updateAccountDisplay();
        });

        // Navigation functions
        function showSection(section) {
            // Hide all sections
            document.querySelectorAll('[id$="-section"]').forEach(s => s.style.display = 'none');
            document.getElementById('main-dashboard').style.display = 'none';
            
            // Update navbar
            document.querySelectorAll('.navbar a').forEach(a => a.classList.remove('active'));
            document.querySelectorAll('.bottom-navbar a').forEach(a => a.classList.remove('active'));
            
            if (section === 'accueil') {
                document.getElementById('accueil-section').style.display = 'block';
                document.getElementById('main-dashboard').style.display = 'grid';
            } else if (section === 'compte') {
                document.getElementById('compte-section').style.display = 'block';
                updateCurrentBooksDisplay();
            } else {
                document.getElementById('main-dashboard').style.display = 'grid';
            }
            
            // Update active states
            event.target.classList.add('active');
        }

        function showContent(category) {
            const contentDisplay = document.getElementById('content-display');
            const books = booksData[category] || [];
            
            contentDisplay.innerHTML = `
                <h2 style="color: var(--primary-color); margin-bottom: 1.5rem; text-transform: capitalize;">
                    ${category}
                </h2>
                <div class="books-grid">
                    ${books.map(book => `
                        <div class="book-card" onclick="showBookDetails(${book.id})">
                            <div class="book-cover">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="book-info">
                                <div class="book-title">${book.title}</div>
                                <div class="book-author">par ${book.author}</div>
                                <span class="book-category">${book.category}</span>
                                <p style="color: var(--text-light); margin-bottom: 1rem;">${book.description}</p>
                                <div class="book-actions">
                                    <button class="btn btn-primary" onclick="event.stopPropagation(); startReading(${book.id})">
                                        <i class="fas fa-play"></i> Lire