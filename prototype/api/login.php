<?php
declare(strict_types=1);

/**
 * Endpoint JSON σύνδεσης (POST). Χρησιμοποιεί την ίδια λογική
 * επικύρωσης/ταυτοποίησης με τη σελίδα login.php.
 * Απαιτεί header X-CSRF-Token.
 */

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';
require_once __DIR__ . '/../app/UserService.php';

start_app_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['ok' => false, 'message' => 'Μη επιτρεπτή μέθοδος.']);
}

require_csrf();

$data = json_decode(file_get_contents('php://input'), true);

if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
    send_json(400, [
        'ok' => false,
        'message' => 'Μη έγκυρα δεδομένα JSON.'
    ]);
}

try {
    $credentials = UserService::validateLogin($data);

    $service = new UserService(get_db_connection());
    $user = $service->authenticate(
        $credentials['email'],
        $credentials['password']
    );

    if ($user === null) {
        send_json(401, [
            'ok' => false,
            'message' => 'Λανθασμένο email ή κωδικός πρόσβασης.'
        ]);
    }

    login_user($user);

    send_json(200, [
        'ok' => true,
        'message' => 'Η σύνδεση ολοκληρώθηκε επιτυχώς!',
        'redirect' => APP_BASE_PATH . '/dashboard.php'
    ]);

} catch (InvalidArgumentException $e) {
    send_json(400, ['ok' => false, 'message' => $e->getMessage()]);
} catch (PDOException | RuntimeException $e) {
    error_log($e->getMessage());

    send_json(500, [
        'ok' => false,
        'message' => 'Παρουσιάστηκε σφάλμα κατά τη σύνδεση.'
    ]);
}
