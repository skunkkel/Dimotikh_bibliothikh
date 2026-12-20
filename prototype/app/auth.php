<?php

declare(strict_types=1);

require_once __DIR__ . '/response.php';
require_once __DIR__ . '/database.php';

/**
 * Διαχείριση session, σύνδεσης/αποσύνδεσης και έλεγχος ρόλων (RBAC).
 *
 * Το session περιέχει: user_id, username, role_id (και csrf_token).
 * Οι ρόλοι ("member", "librarian") ορίζονται στον πίνακα roles.
 *
 * @package LibraryApp
 */

/** Βασική διαδρομή της εφαρμογής στον web server. */
const APP_BASE_PATH = '/prototype';

/**
 * Στέλνει βασικά headers ασφαλείας σε όλες τις σελίδες.
 *
 * @return void
 */
function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

/**
 * Ξεκινά το session της εφαρμογής με ασφαλείς ρυθμίσεις cookie
 * (HttpOnly, SameSite, Secure σε HTTPS, strict mode).
 * Αν το session είναι ήδη ενεργό, δεν κάνει τίποτα.
 *
 * @return void
 */
function start_app_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    send_security_headers();

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name('LIBRARYSESSID');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => APP_BASE_PATH . '/',
        'secure' => !empty($_SERVER['HTTPS']) &&
                    $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

/**
 * Απαιτεί συνδεδεμένο χρήστη. Αν δεν υπάρχει ενεργό session,
 * ανακατευθύνει στη σελίδα σύνδεσης (ή στέλνει 401 για JSON).
 * Οι προστατευμένες σελίδες δεν αποθηκεύονται στην cache του
 * browser, ώστε να μην εμφανίζονται μετά την αποσύνδεση
 * με το κουμπί "Πίσω".
 *
 * @param bool $json True για endpoints JSON (απάντηση 401).
 *
 * @return void
 */
function require_login(bool $json = false): void
{
    start_app_session();

    if (empty($_SESSION['user_id'])) {
        if ($json) {
            send_json(401, [
                'ok' => false,
                'message' => 'Απαιτείται σύνδεση.'
            ]);
        }

        header('Location: ' . APP_BASE_PATH . '/login.php');
        exit;
    }

    if (!$json) {
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
    }
}

/**
 * Βρίσκει το role_id ενός ρόλου από το όνομά του.
 * Το αποτέλεσμα κρατιέται στη μνήμη για το υπόλοιπο του αιτήματος
 * ώστε να μην επαναλαμβάνεται το ερώτημα στη βάση.
 *
 * @param string $roleName Όνομα ρόλου ("member" ή "librarian").
 *
 * @return int Το role_id του ρόλου.
 *
 * @throws RuntimeException Αν ο ρόλος δεν υπάρχει στη βάση.
 */
function get_role_id(string $roleName): int
{
    static $cache = [];

    if (isset($cache[$roleName])) {
        return $cache[$roleName];
    }

    $pdo = get_db_connection();

    $stmt = $pdo->prepare(
        'SELECT role_id FROM roles WHERE role_name = :role_name LIMIT 1'
    );

    $stmt->execute(['role_name' => $roleName]);

    $roleId = $stmt->fetchColumn();

    if ($roleId === false) {
        throw new RuntimeException('Ο ρόλος δεν βρέθηκε στη βάση.');
    }

    return $cache[$roleName] = (int)$roleId;
}

/**
 * Απαιτεί συνδεδεμένο χρήστη με ρόλο "member".
 * Άλλος ρόλος οδηγεί σε "Forbidden Action".
 *
 * @param bool $json True για endpoints JSON.
 *
 * @return void
 */
function require_member(bool $json = false): void
{
    require_role('member', $json);
}

/**
 * Απαιτεί συνδεδεμένο χρήστη με ρόλο "librarian".
 * Άλλος ρόλος οδηγεί σε "Forbidden Action".
 *
 * @param bool $json True για endpoints JSON.
 *
 * @return void
 */
function require_librarian(bool $json = false): void
{
    require_role('librarian', $json);
}

/**
 * Κοινός έλεγχος ρόλου για τα require_member() / require_librarian().
 *
 * @param string $roleName Ο ρόλος που απαιτείται.
 * @param bool   $json     True για endpoints JSON.
 *
 * @return void
 */
function require_role(string $roleName, bool $json = false): void
{
    require_login($json);

    if ((int)($_SESSION['role_id'] ?? 0) !== get_role_id($roleName)) {
        forbidden_action($json);
    }
}

/**
 * Εμφανίζει το μήνυμα "Forbidden Action" (HTTP 403) και τερματίζει.
 *
 * @param bool $json True για απάντηση JSON αντί για σελίδα HTML.
 *
 * @return never
 */
function forbidden_action(bool $json = false): void
{
    if ($json) {
        send_json(403, [
            'ok' => false,
            'message' => 'Forbidden Action'
        ]);
    }

    http_response_code(403);

    echo '<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forbidden Action</title>
    <link rel="stylesheet" href="' . APP_BASE_PATH . '/assets/css/style.css">
</head>
<body class="account-page">
    <div class="account-container">
        <h1>Forbidden Action</h1>
        <p class="error-message">
            Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.
        </p>
        <p><a href="' . APP_BASE_PATH . '/dashboard.php">Επιστροφή στο Dashboard</a></p>
    </div>
</body>
</html>';

    exit;
}

/**
 * Συνδέει τον χρήστη, αναγεννά το session ID (προστασία από
 * session fixation) και αποθηκεύει user_id, username, role_id.
 *
 * @param array $user Εγγραφή χρήστη με κλειδιά user_id, username, role_id.
 *
 * @return void
 */
function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int)$user['user_id'];
    $_SESSION['username'] = (string)$user['username'];
    $_SESSION['role_id'] = (int)$user['role_id'];

    // Το token του προηγούμενου (ανώνυμου) session δεν επαναχρησιμοποιείται.
    unset($_SESSION['csrf_token']);
}

/**
 * Αποσυνδέει τον χρήστη, αδειάζει και καταστρέφει το session
 * και διαγράφει το cookie του.
 *
 * @return void
 */
function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax'
        ]);
    }

    session_destroy();
}
