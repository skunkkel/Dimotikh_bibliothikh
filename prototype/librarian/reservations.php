<?php

require_once __DIR__ . '/../app/auth.php';

require_librarian();

$page_title = 'Διαχείριση κρατήσεων - Δημοτική Βιβλιοθήκη';

require_once __DIR__ . '/../includes/header.php';

?>

<h2>Διαχείριση κρατήσεων</h2>

<p>
    Από αυτή τη σελίδα ο βιβλιοθηκονόμος θα μπορεί
    να παρακολουθεί τις κρατήσεις των μελών.
</p>

<ul>
    <li>Προβολή όλων των κρατήσεων.</li>
    <li>Έλεγχος ενεργών κρατήσεων.</li>
    <li>Παρακολούθηση ακυρωμένων κρατήσεων.</li>
    <li>Ενημέρωση της κατάστασης μιας κράτησης.</li>
</ul>

<p>Η λειτουργία βρίσκεται υπό ανάπτυξη.</p>

<a href="/prototype/dashboard.php">Επιστροφή στο Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
