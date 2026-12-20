<?php

require_once __DIR__ . '/app/auth.php';
require_once __DIR__ . '/app/csrf.php';
require_once __DIR__ . '/app/UserService.php';

start_app_session();

// Ήδη συνδεδεμένος χρήστης, μεταφορά στο dashboard.
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token()) {
        $error = 'Μη έγκυρο αίτημα ασφαλείας. Ανανεώστε τη σελίδα.';
    } else {
        $oldEmail = is_string($_POST['email'] ?? null)
            ? trim($_POST['email'])
            : '';

        try {
            $credentials = UserService::validateLogin($_POST);

            $service = new UserService(get_db_connection());
            $user = $service->authenticate(
                $credentials['email'],
                $credentials['password']
            );

            if ($user === null) {
                $error = 'Λανθασμένο email ή κωδικός πρόσβασης.';
            } else {
                // Δημιουργία session με user_id, username, role_id.
                login_user($user);

                header('Location: dashboard.php');
                exit;
            }

        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        } catch (PDOException | RuntimeException $e) {
            error_log($e->getMessage());
            $error = 'Παρουσιάστηκε σφάλμα κατά τη σύνδεση.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Σύνδεση | Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="/prototype/assets/css/style.css">

    <script src="/prototype/assets/js/main.js" defer></script>
    <script src="/prototype/assets/js/account.js" defer></script>
</head>

<body class="account-page">

    <button
        type="button"
        id="theme-toggle"
        class="theme-toggle account-theme-toggle"
        aria-label="Ενεργοποίηση σκοτεινής λειτουργίας"
        aria-pressed="false">

        <span id="theme-icon">🌙</span>
        <span id="theme-label">Dark Mode</span>

    </button>

    <div class="account-container">

        <h1>Σύνδεση χρήστη</h1>

        <?php if ($error !== ''): ?>
            <p class="error-message" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form id="login-form" method="POST" action="login.php" novalidate>

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="email">Email:</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="190"
                autocomplete="email"
                value="<?= htmlspecialchars($oldEmail, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="password">Κωδικός πρόσβασης:</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <button type="submit">Σύνδεση</button>

        </form>

        <p>Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a></p>

        <p><a href="index.php">Επιστροφή στην αρχική</a></p>

    </div>

</body>
</html>
