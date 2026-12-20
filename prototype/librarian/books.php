<?php

require_once __DIR__ . '/../app/auth.php';

require_librarian();

$page_title = 'Διαχείριση βιβλίων - Δημοτική Βιβλιοθήκη';

require_once __DIR__ . '/../includes/header.php';

?>

<h2>Διαχείριση βιβλίων</h2>

<p>
    Από αυτή τη σελίδα ο βιβλιοθηκονόμος θα μπορεί
    να διαχειρίζεται τον κατάλογο των βιβλίων.
</p>

<ul>
    <li>Προσθήκη νέων βιβλίων.</li>
    <li>Προβολή των καταχωρισμένων βιβλίων.</li>
    <li>Επεξεργασία στοιχείων βιβλίων.</li>
    <li>Έλεγχος διαθεσιμότητας αντιτύπων.</li>
</ul>

<p>Η λειτουργία βρίσκεται υπό ανάπτυξη.</p>

<a href="/prototype/dashboard.php">Επιστροφή στο Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>