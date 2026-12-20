<?php

declare(strict_types=1);

/**
 * Βοηθητικές συναρτήσεις για την αποστολή απαντήσεων JSON.
 *
 * @package LibraryApp
 */

/**
 * Στέλνει απάντηση JSON με τον δοσμένο κωδικό κατάστασης HTTP
 * και τερματίζει την εκτέλεση του script.
 *
 * @param int   $status   Κωδικός κατάστασης HTTP (π.χ. 200, 400, 403).
 * @param array $response Τα δεδομένα που θα σταλούν ως JSON.
 *
 * @return never
 */
function send_json(int $status, array $response): void
{
    http_response_code($status);

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');

    echo json_encode(
        $response,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}
