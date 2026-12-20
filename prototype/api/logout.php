<?php
declare(strict_types=1);

/**
 * Endpoint JSON αποσύνδεσης (POST). Καταστρέφει το session.
 * Απαιτεί header X-CSRF-Token.
 */

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';

start_app_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['ok' => false, 'message' => 'Μη επιτρεπτή μέθοδος.']);
}

require_login(true);
require_csrf();

logout_user();

send_json(200, [
    'ok' => true,
    'message' => 'Αποσυνδεθήκατε επιτυχώς.',
    'redirect' => APP_BASE_PATH . '/index.php'
]);
