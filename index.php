<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="logo">📚 Βιβλιοθήκη</div>
        <nav class="nav-links">
            <a href="index.php">Αρχική</a>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php" class="btn">Εγγραφή</a>
        </nav>
    </header>

    <main>
        <!-- Εισαγωγή -->
        <section class="hero">
            <h1>Δημοτική Βιβλιοθήκη</h1>
            <p>Ανακαλύψτε έναν κόσμο γνώσης, φαντασίας και πολιτισμού.</p>
            <a href="register.php" class="btn">Γίνε μέλος</a>
        </section>

        <!-- Πληροφορίες -->
        <section class="section white">
            <div class="container">
                <h2>Καλώς ήρθατε</h2>
                <p class="section-desc">Η βιβλιοθήκη προσφέρει πλούσια συλλογή βιβλίων, χώρους μελέτης και online κρατήσεις.</p>

                <div class="cards">
                    <div class="card">
                        <h3>📖 Πλούσιος κατάλογος</h3>
                        <p>Χιλιάδες τίτλοι λογοτεχνίας, επιστημών και παιδικών βιβλίων.</p>
                    </div>
                    <div class="card">
                        <h3>💻 Αναγνωστήριο</h3>
                        <p>Ήσυχοι χώροι μελέτης και υπολογιστές για όλους.</p>
                    </div>
                    <div class="card">
                        <h3>🎫 Online κρατήσεις</h3>
                        <p>Κράτησε το βιβλίο σου εύκολα μέσα από την πλατφόρμα.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Ωράριο και επικοινωνία -->
        <section class="section">
            <div class="container">
                <h2>Ωράριο &amp; Επικοινωνία</h2>
                <p class="section-desc">Σας περιμένουμε!</p>

                <div class="cards">
                    <div class="card">
                        <h3>🕘 Ωράριο</h3>
                        <p>Δευτέρα – Παρασκευή: 09:00 – 20:00<br>Σάββατο: 09:00 – 14:00</p>
                    </div>
                    <div class="card">
                        <h3>📍 Διεύθυνση</h3>
                        <p>Οδός Παραδείγματος 10</p>
                    </div>
                    <div class="card">
                        <h3>📞 Τηλέφωνο</h3>
                        <p>210 0000000</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Χάρτης -->
        <section class="section white">
            <div class="container">
                <h2>Πού θα μας βρείτε</h2>
                <div id="map"></div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="map.js"></script>
</body>
</html>
