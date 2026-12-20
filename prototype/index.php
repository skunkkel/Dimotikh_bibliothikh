<?php

$page_title = 'Αρχική | Δημοτική Βιβλιοθήκη';
$page_js = '/prototype/assets/js/map.js';
$use_leaflet = true; // Η αρχική σελίδα εμφανίζει χάρτη Leaflet

require_once __DIR__ . '/includes/header.php';

?>

<div class="home-page">

    <!-- Κεντρική εικόνα -->
    <section class="home-hero">
        <div class="hero-image"></div>
    </section>

    <!-- Καλωσόρισμα -->
    <section class="welcome-section">

        <div class="welcome-content">

            <span class="section-label">Καλώς ήρθατε</span>

            <h2>Ανακαλύψτε τον κόσμο της γνώσης!</h2>

            <p>
                Η Δημοτική Βιβλιοθήκη αποτελεί έναν χώρο
                γνώσης, πολιτισμού και δημιουργίας για όλους.
                Εξερευνήστε τη συλλογή μας και ανακαλύψτε
                βιβλία που θα σας ταξιδέψουν.
            </p>

            <p>
                Μέσα από την ηλεκτρονική μας εφαρμογή μπορείτε
                να αναζητήσετε βιβλία, να πραγματοποιήσετε
                κρατήσεις και να ενημερωθείτε για τους δανεισμούς σας.
            </p>

            <div class="welcome-buttons">

                <?php if (!$isLoggedIn): ?>

                    <a href="/prototype/register.php"
                       class="btn btn-primary btn-lg">
                        Δημιουργία λογαριασμού
                    </a>

                    <a href="/prototype/login.php"
                       class="btn btn-outline-primary btn-lg">
                        Σύνδεση
                    </a>

                <?php else: ?>

                    <a href="/prototype/dashboard.php"
                       class="btn btn-primary btn-lg">
                        Μετάβαση στο Dashboard
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- Παρουσίαση βιβλιοθήκης -->
    <section class="about-library-section">

        <div class="section-heading">

            <span class="section-label">Η βιβλιοθήκη μας</span>

            <h2>Ένας κόσμος γνώσης και πολιτισμού</h2>

            <p>
                Η βιβλιοθήκη είναι ένας ανοιχτός χώρος μάθησης,
                ενημέρωσης και δημιουργικής έκφρασης.
                Στόχος μας είναι να φέρουμε τους ανθρώπους
                πιο κοντά στο βιβλίο και στη γνώση.
            </p>

        </div>

        <div class="about-library-content">

            <div class="about-library-text">

                <h3>Η γνώση είναι για όλους</h3>

                <p>
                    Η πρόσβαση στο βιβλίο και στην πληροφορία
                    αποτελεί σημαντικό μέρος της προσωπικής
                    και κοινωνικής ανάπτυξης.
                </p>

                <p>
                    Μέσα από τη λειτουργία της, η βιβλιοθήκη
                    επιδιώκει να ενθαρρύνει την ανάγνωση,
                    την έρευνα, την εκπαίδευση και την ανταλλαγή
                    ιδεών μεταξύ των πολιτών.
                </p>

            </div>

        </div>

    </section>

    <!-- Παρουσίαση υπηρεσιών -->
    <section class="services-section">

        <div class="section-heading">

            <span class="section-label">Οι υπηρεσίες μας</span>

            <h2>Όλα όσα χρειάζεστε σε ένα μέρος</h2>

            <p>
                Η βιβλιοθήκη μας προσφέρει εύκολη πρόσβαση
                στη γνώση και την ανάγνωση.
            </p>

        </div>

        <div class="services-grid">

            <article class="service-card">

                <img src="/prototype/assets/images/books.jpg" width="1000" height="667" loading="lazy"
                     alt="Συλλογή βιβλίων βιβλιοθήκης">

                <div class="service-card-content">

                    <h3>Αναζήτηση βιβλίων</h3>

                    <p>
                        Εξερευνήστε τη συλλογή της βιβλιοθήκης
                        και ανακαλύψτε νέους τίτλους.
                    </p>

                </div>

            </article>

            <article class="service-card">

                <img src="/prototype/assets/images/reading-room.jpg" width="1000" height="667" loading="lazy"
                     alt="Χώρος ανάγνωσης">

                <div class="service-card-content">

                    <h3>Ένας χώρος για όλους</h3>

                    <p>
                        Ένας φιλόξενος χώρος για διάβασμα,
                        μελέτη και δημιουργική απασχόληση.
                    </p>

                </div>

            </article>

            <article class="service-card">

                <img src="/prototype/assets/images/library-activities.jpg" width="1000" height="901" loading="lazy"
                     alt="Δραστηριότητες βιβλιοθήκης">

                <div class="service-card-content">

                    <h3>Πολιτισμός και γνώση</h3>

                    <p>
                        Ανακαλύψτε τη χαρά της ανάγνωσης
                        και τη σημασία της διά βίου μάθησης.
                    </p>

                </div>

            </article>

        </div>

    </section>

    <!-- Παρουσίαση συλλογών -->
    <section class="collections-section">

        <div class="section-heading">

            <span class="section-label">Οι συλλογές μας</span>

            <h2>Βιβλία για κάθε ενδιαφέρον</h2>

            <p>
                Ανακαλύψτε διαφορετικούς κόσμους μέσα από
                τις σελίδες των βιβλίων.
            </p>

        </div>

        <div class="collections-grid">

            <article class="collection-item">
                <h3>Λογοτεχνία</h3>
                <p>
                    Μυθιστορήματα, διηγήματα και ποιητικές
                    συλλογές για τους λάτρεις της ανάγνωσης.
                </p>
            </article>

            <article class="collection-item">
                <h3>Ιστορία</h3>
                <p>
                    Βιβλία που μας βοηθούν να γνωρίσουμε
                    το παρελθόν και να κατανοήσουμε τον κόσμο.
                </p>
            </article>

            <article class="collection-item">
                <h3>Επιστήμες και τεχνολογία</h3>
                <p>
                    Εκδόσεις που παρουσιάζουν επιστημονικές
                    ανακαλύψεις και σύγχρονες τεχνολογίες.
                </p>
            </article>

            <article class="collection-item">
                <h3>Παιδικά βιβλία</h3>
                <p>
                    Ιστορίες και εκπαιδευτικά αναγνώσματα
                    που καλλιεργούν τη φαντασία των παιδιών.
                </p>
            </article>

        </div>

    </section>

    <!-- Πληροφορίες επίσκεψης -->
    <section class="visit-section">

        <div class="section-heading">

            <span class="section-label">Επισκεφθείτε μας</span>

            <h2>Η βιβλιοθήκη σας περιμένει!</h2>

            <p>
                Ελάτε να ανακαλύψετε έναν χώρο αφιερωμένο
                στη γνώση, στην ανάγνωση και στον πολιτισμό.
            </p>

        </div>

        <div class="visit-card">

            <h3>Πού θα μας βρείτε</h3>

            <p>
                Η Δημοτική Βιβλιοθήκη βρίσκεται στον Πειραιά
                και αποτελεί σημείο συνάντησης για όσους
                αγαπούν το βιβλίο και τη γνώση.
            </p>

            <p>
                Για περισσότερες πληροφορίες σχετικά με
                την επίσκεψη και τη λειτουργία της βιβλιοθήκης,
                μπορείτε να απευθυνθείτε στις αρμόδιες υπηρεσίες.
            </p>

        </div>

    </section>

    <!-- Τοποθεσία βιβλιοθήκης -->
    <section class="location-section">

        <div class="section-heading">

            <span class="section-label">Η τοποθεσία μας</span>

            <h2>Πού θα μας βρείτε;</h2>

            <p>
                Δείτε στον χάρτη την τοποθεσία της
                Δημοτικής Βιβλιοθήκης στον Πειραιά.
            </p>

        </div>

        <div id="map" class="library-map"></div>

    </section>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
