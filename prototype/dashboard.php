<?php

require_once __DIR__ . '/app/auth.php';
require_once __DIR__ . '/app/csrf.php';

require_login();

$username = htmlspecialchars(
    $_SESSION['username'],
    ENT_QUOTES,
    'UTF-8'
);

$roleId = (int) $_SESSION['role_id'];

$memberRoleId = get_role_id('member');
$librarianRoleId = get_role_id('librarian');

if ($roleId === $memberRoleId) {
    $roleName = 'Μέλος';
    $page_title = 'Πίνακας Ελέγχου Μέλους';
} elseif ($roleId === $librarianRoleId) {
    $roleName = 'Βιβλιοθηκονόμος';
    $page_title = 'Πίνακας Ελέγχου Βιβλιοθηκονόμου';
} else {
    forbidden_action();
}

$page_css = '/prototype/assets/css/dashboard.css';

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-wrapper">

    <aside class="dashboard-sidebar">
        <h4 class="sidebar-title">Δημοτική Βιβλιοθήκη</h4>

        <p class="sidebar-subtitle">
            Πίνακας Ελέγχου
        </p>

        <?php if ($roleId === $memberRoleId): ?>

            <a href="/prototype/member/books.php" class="sidebar-link">
                <span>📚</span> Βιβλία
            </a>

            <a href="/prototype/member/reservations.php" class="sidebar-link">
                <span>📖</span> Οι κρατήσεις μου
            </a>

            <a href="/prototype/member/loans.php" class="sidebar-link">
                <span>📋</span> Οι δανεισμοί μου
            </a>

        <?php elseif ($roleId === $librarianRoleId): ?>

            <a href="/prototype/librarian/books.php" class="sidebar-link">
                <span>📚</span> Διαχείριση βιβλίων
            </a>

            <a href="/prototype/librarian/reservations.php" class="sidebar-link">
                <span>📖</span> Διαχείριση κρατήσεων
            </a>

            <a href="/prototype/librarian/loans.php" class="sidebar-link">
                <span>📋</span> Διαχείριση δανεισμών
            </a>

            <a href="/prototype/librarian/users.php" class="sidebar-link">
                <span>👥</span> Χρήστες
            </a>

        <?php endif; ?>

        <a href="/prototype/index.php" class="sidebar-link">
            <span>🏠</span> Αρχική σελίδα
        </a>
    </aside>


    <section class="dashboard-content">

        <div class="dashboard-heading">
            <div>
                <h2>Καλώς ήρθες, <?= $username ?>!</h2>
                <p>Καλώς ήρθες στο σύστημα της Δημοτικής Βιβλιοθήκης.</p>
            </div>

            <span class="role-badge">
                <?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>


        <div class="row g-4 mt-2">

            <?php if ($roleId === $memberRoleId): ?>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-body">
                            <div class="card-icon">📚</div>
                            <h5 class="card-title">Κατάλογος βιβλίων</h5>
                            <p class="card-text">
                                Αναζήτησε και δες τα διαθέσιμα βιβλία της βιβλιοθήκης.
                            </p>
                            <a href="/prototype/member/books.php"
                               class="btn btn-primary">
                                Προβολή βιβλίων
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-body">
                            <div class="card-icon">📖</div>
                            <h5 class="card-title">Οι κρατήσεις μου</h5>
                            <p class="card-text">
                                Παρακολούθησε τις κρατήσεις των βιβλίων σου.
                            </p>
                            <a href="/prototype/member/reservations.php"
                               class="btn btn-primary">
                                Οι κρατήσεις μου
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-body">
                            <div class="card-icon">📋</div>
                            <h5 class="card-title">Οι δανεισμοί μου</h5>
                            <p class="card-text">
                                Δες τα βιβλία που έχεις δανειστεί και τις ημερομηνίες επιστροφής.
                            </p>
                            <a href="/prototype/member/loans.php"
                               class="btn btn-primary">
                                Οι δανεισμοί μου
                            </a>
                        </div>
                    </div>
                </div>

            <?php elseif ($roleId === $librarianRoleId): ?>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-body">
                            <div class="card-icon">📚</div>
                            <h5 class="card-title">Διαχείριση βιβλίων</h5>
                            <p class="card-text">
                                Προβολή και διαχείριση του καταλόγου βιβλίων.
                            </p>
                            <a href="/prototype/librarian/books.php"
                               class="btn btn-primary">
                                Διαχείριση
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-body">
                            <div class="card-icon">📖</div>
                            <h5 class="card-title">Κρατήσεις</h5>
                            <p class="card-text">
                                Προβολή και διαχείριση των κρατήσεων.
                            </p>
                            <a href="/prototype/librarian/reservations.php"
                               class="btn btn-primary">
                                Διαχείριση
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-body">
                            <div class="card-icon">📋</div>
                            <h5 class="card-title">Δανεισμοί</h5>
                            <p class="card-text">
                                Παρακολούθηση δανεισμών και επιστροφών.
                            </p>
                            <a href="/prototype/librarian/loans.php"
                               class="btn btn-primary">
                                Διαχείριση
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-body">
                            <div class="card-icon">👥</div>
                            <h5 class="card-title">Χρήστες</h5>
                            <p class="card-text">
                                Προβολή των εγγεγραμμένων χρηστών της εφαρμογής.
                            </p>
                            <a href="/prototype/librarian/users.php"
                               class="btn btn-primary">
                                Προβολή χρηστών
                            </a>
                        </div>
                    </div>
                </div>

            <?php endif; ?>

        </div>

    </section>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

