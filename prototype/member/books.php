<?php

require_once __DIR__ . '/../app/auth.php';

require_member();

$page_title = 'Βιβλία - Δημοτική Βιβλιοθήκη';

require_once __DIR__ . '/../includes/header.php';

?>

<h2>Κατάλογος βιβλίων</h2>

<p>
    Εδώ θα εμφανίζεται ο κατάλογος των διαθέσιμων βιβλίων
    της Δημοτικής Βιβλιοθήκης.
</p>

<p>
    Τα μέλη θα μπορούν να αναζητούν βιβλία και να βλέπουν
    πληροφορίες για κάθε αντίτυπο.
</p>

<p>Η λειτουργία βρίσκεται υπό ανάπτυξη.</p>

<a href="/prototype/dashboard.php">Επιστροφή στο Dashboard</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>