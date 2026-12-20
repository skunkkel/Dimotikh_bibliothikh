<?php
declare(strict_types=1);

/**
 * Endpoint JSON εγγραφής χρήστη (POST). Χρησιμοποιεί την ίδια
 * λογική επικύρωσης/εγγραφής με τη σελίδα register.php.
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
    $clean = UserService::validateRegistration($data);

    $service = new UserService(get_db_connection());
    $service->register($clean);

    send_json(201, [
        'ok' => true,
        'message' => 'Η εγγραφή ολοκληρώθηκε επιτυχώς!'
    ]);

} catch (InvalidArgumentException $e) {
    send_json(400, ['ok' => false, 'message' => $e->getMessage()]);
} catch (DomainException $e) {
    send_json(409, ['ok' => false, 'message' => $e->getMessage()]);
} catch (PDOException | RuntimeException $e) {
    error_log($e->getMessage());

    send_json(500, [
        'ok' => false,
        'message' => 'Παρουσιάστηκε σφάλμα κατά την εγγραφή.'
    ]);
}
