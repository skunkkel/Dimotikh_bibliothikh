<?php

require_once __DIR__ . '/../app/auth.php';

require_member();

$page_title = 'Οι κρατήσεις μου - Δημοτική Βιβλιοθήκη';

require_once __DIR__ . '/../includes/header.php';

?>

<h2>Οι κρατήσεις μου</h2>

<p>
    Εδώ θα εμφανίζονται οι κρατήσεις βιβλίων που έχει
    πραγματοποιήσει το συνδεδεμένο μέλος.
</p>

<p>
    Θα εμφανίζονται η ημερομηνία κράτησης και η κατάσταση
    κάθε κράτησης.
</p>

<p>Η λειτουργία βρίσκεται υπό ανάπτυξη.</p>

<a href="/prototype/dashboard.php">Επιστροφή στο Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>