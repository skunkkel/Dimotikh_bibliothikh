<?php

/**
 * Κοινή επικεφαλίδα (header) των σελίδων της εφαρμογής.
 *
 * Προαιρετικές μεταβλητές που ορίζει η σελίδα πριν κάνει include:
 *   $page_title  Τίτλος της σελίδας (<title>).
 *   $page_css    Διαδρομή επιπλέον αρχείου CSS.
 *   $page_js     Διαδρομή αρχείου JavaScript της σελίδας.
 *   $use_leaflet True αν η σελίδα εμφανίζει χάρτη (φορτώνει Leaflet).
 *
 * Ορίζει στη σελίδα τη μεταβλητή $isLoggedIn.
 */

$page_title  = $page_title  ?? 'Δημοτική Βιβλιοθήκη';
$page_css    = $page_css    ?? null;
$page_js     = $page_js     ?? null;
$use_leaflet = $use_leaflet ?? false;

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';

start_app_session();

$isLoggedIn = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">

    <?php if ($use_leaflet): ?>
        <link rel="stylesheet"
              href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
              crossorigin="anonymous">
    <?php endif; ?>

    <link rel="stylesheet" href="/prototype/assets/css/style.css">

    <?php if ($page_css): ?>
        <link rel="stylesheet"
              href="<?= htmlspecialchars($page_css, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
</head>
<body>

<header class="site-header">

    <div class="header-top">

        <h1>
            <a href="/prototype/index.php">
                Δημοτική Βιβλιοθήκη
            </a>
        </h1>

        <div class="header-right">

            <!-- Κουμπί σκοτεινής λειτουργίας (Dark Mode) -->
            <button
                type="button"
                id="theme-toggle"
                class="theme-toggle"
                aria-label="Ενεργοποίηση σκοτεινής λειτουργίας"
                aria-pressed="false">

                <span id="theme-icon">🌙</span>
                <span id="theme-label">Dark Mode</span>

            </button>

            <nav class="main-nav">

                <a href="/prototype/index.php">Αρχική</a>

                <?php if ($isLoggedIn): ?>

                    <a href="/prototype/dashboard.php">Dashboard</a>

                    <form action="/prototype/logout.php"
                          method="POST"
                          class="inline-form logout-form">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

                        <button type="submit">Αποσύνδεση</button>

                    </form>

                <?php else: ?>

                    <a href="/prototype/login.php">Σύνδεση</a>
                    <a href="/prototype/register.php">Εγγραφή</a>

                <?php endif; ?>

            </nav>

        </div>

    </div>

</header>

<main class="container site-main">
