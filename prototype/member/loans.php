<?php

require_once __DIR__ . '/../app/auth.php';

require_member();

$page_title = 'Οι δανεισμοί μου - Δημοτική Βιβλιοθήκη';

require_once __DIR__ . '/../includes/header.php';

?>

<h2>Οι δανεισμοί μου</h2>

<p>
    Εδώ θα εμφανίζονται τα βιβλία που έχει δανειστεί
    το συνδεδεμένο μέλος.
</p>

<p>
    Θα εμφανίζονται η ημερομηνία δανεισμού,
    η ημερομηνία επιστροφής και η κατάσταση του δανεισμού.
</p>

<p>Η λειτουργία βρίσκεται υπό ανάπτυξη.</p>

<a href="/prototype/dashboard.php">Επιστροφή στο Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>