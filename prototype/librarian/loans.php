<?php

require_once __DIR__ . '/../app/auth.php';

require_librarian();

$page_title = 'Διαχείριση δανεισμών - Δημοτική Βιβλιοθήκη';

require_once __DIR__ . '/../includes/header.php';

?>

<h2>Διαχείριση δανεισμών</h2>

<p>
    Από αυτή τη σελίδα ο βιβλιοθηκονόμος θα μπορεί
    να διαχειρίζεται τους δανεισμούς των βιβλίων.
</p>

<ul>
    <li>Προβολή ενεργών δανεισμών.</li>
    <li>Καταχώριση νέων δανεισμών.</li>
    <li>Παρακολούθηση ημερομηνιών επιστροφής.</li>
    <li>Καταχώριση επιστροφής βιβλίων.</li>
</ul>

<p>Η λειτουργία βρίσκεται υπό ανάπτυξη.</p>

<a href="/prototype/dashboard.php">Επιστροφή στο Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
