<?php

require_once __DIR__ . '/../app/auth.php';

require_librarian();

$page_title = 'Διαχείριση χρηστών - Δημοτική Βιβλιοθήκη';

require_once __DIR__ . '/../includes/header.php';

?>

<h2>Διαχείριση χρηστών</h2>

<p>
    Από αυτή τη σελίδα ο βιβλιοθηκονόμος θα μπορεί
    να βλέπει τους εγγεγραμμένους χρήστες της βιβλιοθήκης.
</p>

<ul>
    <li>Προβολή μελών.</li>
    <li>Προβολή στοιχείων λογαριασμών.</li>
    <li>Έλεγχος ρόλων χρηστών.</li>
</ul>

<p>Η λειτουργία βρίσκεται υπό ανάπτυξη.</p>

<a href="/prototype/dashboard.php">Επιστροφή στο Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
