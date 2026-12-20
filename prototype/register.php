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
$success = '';

// Τιμές που ξαναεμφανίζονται στη φόρμα μετά από λάθος 
$old = ['username' => '', 'email' => '', 'phone' => '', 'role' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($old as $field => $unused) {
        if (is_string($_POST[$field] ?? null)) {
            $old[$field] = trim($_POST[$field]);
        }
    }

    if (!verify_csrf_token()) {
        $error = 'Μη έγκυρο αίτημα ασφαλείας. Ανανεώστε τη σελίδα.';
    } else {
        try {
            // Έλεγχος εγκυρότητας στον server (PHP).
            $data = UserService::validateRegistration($_POST);

            $service = new UserService(get_db_connection());
            $service->register($data);

            $success = 'Η εγγραφή ολοκληρώθηκε επιτυχώς!';

        } catch (InvalidArgumentException | DomainException $e) {
            $error = $e->getMessage();
        } catch (PDOException | RuntimeException $e) {
            error_log($e->getMessage());
            $error = 'Παρουσιάστηκε σφάλμα κατά την εγγραφή.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Εγγραφή | Δημοτική Βιβλιοθήκη</title>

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

        <h1>Δημιουργία λογαριασμού</h1>

        <?php if ($error !== ''): ?>
            <p class="error-message" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($success !== ''): ?>

            <p class="success-message" role="status">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p><a href="login.php">Συνεχίστε στη σύνδεση</a></p>

        <?php else: ?>

        <form id="register-form" method="POST" action="register.php" novalidate>

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <label for="username">Όνομα χρήστη:</label>
            <input type="text" id="username" name="username"
                   minlength="3" maxlength="50" autocomplete="username"
                   value="<?= htmlspecialchars($old['username'], ENT_QUOTES, 'UTF-8') ?>"
                   required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email"
                   maxlength="190" autocomplete="email"
                   value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>"
                   required>

            <label for="phone">Αριθμός τηλεφώνου (προαιρετικό):</label>
            <input type="tel" id="phone" name="phone"
                   maxlength="20" autocomplete="tel"
                   placeholder="π.χ. 6912345678"
                   value="<?= htmlspecialchars($old['phone'], ENT_QUOTES, 'UTF-8') ?>">

            <label for="password">Κωδικός πρόσβασης:</label>
            <input type="password" id="password" name="password"
                   minlength="8" maxlength="72" autocomplete="new-password"
                   required>

            <label for="role">Επιλογή ρόλου:</label>
            <select id="role" name="role" required>
                <option value="">Επιλέξτε ρόλο</option>
                <option value="member"
                    <?= $old['role'] === 'member' ? 'selected' : '' ?>>
                    Μέλος
                </option>
                <option value="librarian"
                    <?= $old['role'] === 'librarian' ? 'selected' : '' ?>>
                    Βιβλιοθηκονόμος
                </option>
            </select>

            <label for="registration_code">Ειδικός κωδικός εγγραφής:</label>
            <input type="password" id="registration_code"
                   name="registration_code" autocomplete="off" required>

            <button type="submit">Εγγραφή</button>

        </form>

        <?php endif; ?>

        <p>Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
        <p><a href="index.php">Επιστροφή στην αρχική</a></p>

    </div>
</body>
</html>
