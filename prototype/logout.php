<?php

require_once __DIR__ . '/app/auth.php';
require_once __DIR__ . '/app/csrf.php';

require_login();

// Η αποσύνδεση γίνεται μόνο με POST (+ CSRF token), ώστε να μη
// μπορεί να προκληθεί από απλό σύνδεσμο ή εικόνα σε άλλη σελίδα.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

if (!verify_csrf_token()) {
    forbidden_action();
}

logout_user();

header('Location: index.php');
exit;
