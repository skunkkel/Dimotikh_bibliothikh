<?php

declare(strict_types=1);

/**
 * Λογική εγγραφής και ταυτοποίησης χρηστών.
 *
 * Χρησιμοποιείται τόσο από τις σελίδες (register.php, login.php)
 * όσο και από τα JSON endpoints (api/), ώστε οι κανόνες
 * επικύρωσης να βρίσκονται σε ένα μόνο σημείο.
 *
 * @package LibraryApp
 */
final class UserService
{
    /** Ειδικοί κωδικοί εγγραφής ανά ρόλο. */
    private const REGISTRATION_CODES = [
        'member' => 'MEMB2026',
        'librarian' => 'LIBR2026'
    ];

    /**
     * Έγκυρο hash που χρησιμοποιείται όταν το email δεν υπάρχει, ώστε
     * ο χρόνος απόκρισης να μη φανερώνει ποια email είναι εγγεγραμμένα.
     */
    private const DUMMY_HASH =
        '$2y$10$49E/gb1qzjgSScwV9wk8.u2Vgh.oLk/fM.AAlJDrAVma11T8MYjB6';

    /** @var PDO Σύνδεση με τη βάση δεδομένων. */
    private PDO $pdo;

    /**
     * @param PDO $pdo Ενεργή σύνδεση με τη βάση δεδομένων.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Επικυρώνει και καθαρίζει τα δεδομένα της φόρμας εγγραφής.
     *
     * @param array $input Ακατέργαστα δεδομένα (π.χ. $_POST ή JSON).
     *
     * @return array Καθαρά δεδομένα: username, email, phone, password, role.
     *
     * @throws InvalidArgumentException Με μήνυμα προς τον χρήστη
     *                                  αν κάποιο πεδίο δεν είναι έγκυρο.
     */
    public static function validateRegistration(array $input): array
    {
        $fields = [
            'username', 'email', 'phone',
            'password', 'role', 'registration_code'
        ];

        $data = [];

        foreach ($fields as $field) {
            $value = $input[$field] ?? '';

            if (!is_string($value)) {
                throw new InvalidArgumentException(
                    'Μη έγκυρα δεδομένα φόρμας.'
                );
            }

            // Ο κωδικός πρόσβασης δεν περικόπτεται (επιτρέπονται κενά).
            $data[$field] = $field === 'password' ? $value : trim($value);
        }

        if (!preg_match('/^[\p{L}\p{N}_-]{3,50}$/u', $data['username'])) {
            throw new InvalidArgumentException(
                'Το όνομα χρήστη πρέπει να έχει 3 έως 50 χαρακτήρες '
                . '(γράμματα, αριθμούς, _ ή -).'
            );
        }

        if (
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            strlen($data['email']) > 190
        ) {
            throw new InvalidArgumentException('Μη έγκυρη διεύθυνση email.');
        }

        if (
            $data['phone'] !== '' &&
            !preg_match('/^[0-9+\s()-]{7,20}$/', $data['phone'])
        ) {
            throw new InvalidArgumentException(
                'Μη έγκυρος αριθμός τηλεφώνου.'
            );
        }

        // Το bcrypt δέχεται έως 72 bytes, γι' αυτό μετράμε bytes.
        if (strlen($data['password']) < 8 || strlen($data['password']) > 72) {
            throw new InvalidArgumentException(
                'Ο κωδικός πρέπει να έχει 8 έως 72 bytes.'
            );
        }

        if (
            !isset(self::REGISTRATION_CODES[$data['role']]) ||
            !hash_equals(
                self::REGISTRATION_CODES[$data['role']],
                $data['registration_code']
            )
        ) {
            throw new InvalidArgumentException(
                'Ο ρόλος ή ο ειδικός κωδικός εγγραφής δεν είναι σωστός.'
            );
        }

        unset($data['registration_code']);

        return $data;
    }

    /**
     * Επικυρώνει τα δεδομένα της φόρμας σύνδεσης.
     *
     * @param array $input Ακατέργαστα δεδομένα (π.χ. $_POST ή JSON).
     *
     * @return array Καθαρά δεδομένα π.χ. email, password.
     *
     * @throws InvalidArgumentException Αν το email ή ο κωδικός λείπουν
     *                                  ή δεν έχουν έγκυρη μορφή.
     */
    public static function validateLogin(array $input): array
    {
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        if (
            !is_string($email) ||
            !is_string($password) ||
            $password === '' ||
            !filter_var(trim($email), FILTER_VALIDATE_EMAIL)
        ) {
            throw new InvalidArgumentException(
                'Ελέγξτε τα στοιχεία σύνδεσης.'
            );
        }

        return ['email' => trim($email), 'password' => $password];
    }

    /**
     * Δημιουργεί νέο χρήστη. Ο κωδικός αποθηκεύεται ως hash
     * (password_hash) και ποτέ ως απλό κείμενο.
     *
     * @param array $data Καθαρά δεδομένα από την validateRegistration().
     *
     * @return int Το user_id του νέου χρήστη.
     *
     * @throws DomainException   Αν το username ή το email υπάρχει ήδη.
     * @throws RuntimeException  Αν ο ρόλος δεν υπάρχει στη βάση.
     * @throws PDOException      Για κάθε άλλο σφάλμα της βάσης.
     */
    public function register(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT role_id FROM roles WHERE role_name = :role_name'
        );
        $stmt->execute(['role_name' => $data['role']]);

        $roleId = $stmt->fetchColumn();

        if ($roleId === false) {
            throw new RuntimeException('Ο ρόλος δεν βρέθηκε στη βάση.');
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO users
             (username, email, phone, password_hash, role_id)
             VALUES
             (:username, :email, :phone, :password_hash, :role_id)'
        );

        try {
            $stmt->execute([
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'] !== '' ? $data['phone'] : null,
                'password_hash' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                ),
                'role_id' => (int)$roleId
            ]);
        } catch (PDOException $e) {
            // 1062 = duplicate entry (unique username ή email).
            if (($e->errorInfo[1] ?? 0) === 1062) {
                throw new DomainException(
                    'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.'
                );
            }

            throw $e;
        }

        return (int)$this->pdo->lastInsertId();
    }

    /**
     * Ελέγχει τα login credentials.
     *
     * @param string $email    Το email του χρήστη.
     * @param string $password Ο κωδικός πρόσβασης σε απλό κείμενο.
     *
     * @return array|null Τα στοιχεία χρήστη (user_id, username, role_id)
     *                    ή null αν το email ή ο κωδικός είναι λάθος.
     */
    public function authenticate(string $email, string $password): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT user_id, username, password_hash, role_id
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch();

        // Γίνεται πάντα password_verify, ακόμη κι αν δεν βρέθηκε χρήστης.
        $hash = $user ? $user['password_hash'] : self::DUMMY_HASH;
        $valid = password_verify($password, $hash);

        if (!$user || !$valid) {
            return null;
        }

        unset($user['password_hash']);

        return $user;
    }
}
