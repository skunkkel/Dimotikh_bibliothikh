<?php

declare(strict_types=1);

/**
 * Σύνδεση με τη βάση δεδομένων MySQL/MariaDB μέσω PDO.
 *
 * @package LibraryApp
 */

/**
 * Δημιουργεί σύνδεση PDO με βάση τις ρυθμίσεις του app/config.php.
 * Χρησιμοποιεί prepared statements (χωρίς emulation) και εξαιρέσεις
 * για τα σφάλματα. Η σύνδεση επαναχρησιμοποιείται μέσα στο ίδιο αίτημα.
 *
 * @return PDO Ενεργή σύνδεση με τη βάση.
 *
 * @throws RuntimeException Αν το config.php λείπει ή είναι ελλιπές.
 * @throws PDOException     Αν η σύνδεση με τη βάση αποτύχει.
 */
function get_db_connection(): PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $configPath = __DIR__ . '/config.php';

    if (!is_file($configPath)) {
        throw new RuntimeException(
            'Το αρχείο config.php δεν βρέθηκε.'
        );
    }

    $config = require $configPath;

    if (!is_array($config)) {
        throw new RuntimeException(
            'Μη έγκυρη μορφή αρχείου ρυθμίσεων.'
        );
    }

    $requiredKeys = ['host', 'name', 'user', 'password'];

    foreach ($requiredKeys as $key) {
        if (!array_key_exists($key, $config)) {
            throw new RuntimeException(
                'Λείπει η ρύθμιση βάσης δεδομένων: ' . $key
            );
        }

        if (!is_string($config[$key])) {
            throw new RuntimeException(
                'Μη έγκυρη τιμή ρύθμισης βάσης δεδομένων.'
            );
        }
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['name']
    );

    $connection = new PDO(
        $dsn,
        $config['user'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    return $connection;
}
