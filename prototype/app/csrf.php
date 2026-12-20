<?php

declare(strict_types=1);

require_once __DIR__ . '/response.php';

/**
 * Προστασία από επιθέσεις CSRF.
 *
 * Το token αποθηκεύεται στο session και πρέπει να επιστρέφεται
 * σε κάθε αίτημα POST: είτε ως πεδίο φόρμας "csrf_token" είτε,
 * για αιτήματα JSON/AJAX, ως header "X-CSRF-Token".
 * Απαιτεί ενεργό session (βλ. start_app_session()).
 *
 * @package LibraryApp
 */

/**
 * Επιστρέφει το CSRF token του τρέχοντος session.
 * Αν δεν υπάρχει, δημιουργείται νέο κρυπτογραφικά ασφαλές token.
 *
 * @return string Token 64 δεκαεξαδικών χαρακτήρων.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Ελέγχει αν το πεδίο φόρμας "csrf_token" ταιριάζει με το token
 * του session (σύγκριση σταθερού χρόνου).
 *
 * @return bool True αν το token είναι έγκυρο.
 */
function verify_csrf_token(): bool
{
    $token = $_POST['csrf_token'] ?? '';

    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Ελέγχει το header "X-CSRF-Token" αιτημάτων JSON. Αν το token
 * λείπει ή είναι λάθος, στέλνει απάντηση 403 και τερματίζει.
 *
 * @return void
 */
function require_csrf(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        send_json(403, [
            'ok' => false,
            'message' => 'Μη έγκυρο αίτημα ασφαλείας.'
        ]);
    }
}
