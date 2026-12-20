# Δημοτική Βιβλιοθήκη – Μέρος Α΄ (PHP / MySQL ή MariaDB)

Διαδικτυακή εφαρμογή δημοτικής βιβλιοθήκης: δημόσια αρχική σελίδα με χάρτη
Leaflet, εγγραφή/σύνδεση με δύο ρόλους (μέλος, βιβλιοθηκονόμος), έλεγχος
ρόλων (RBAC) και σκελετός κοινού dashboard. Το Μέρος Α΄ περιλαμβάνει και τη
βάση δεδομένων ολόκληρης της εφαρμογής (βιβλία, κρατήσεις, δανεισμοί).

## Απαιτήσεις

- PHP 8.0 ή νεότερο (με `pdo_mysql`)
- MySQL 5.7+ ή MariaDB 10.3+
- Apache (π.χ. XAMPP) ή οποιονδήποτε web server με PHP
- Σύνδεση στο διαδίκτυο (Bootstrap, Leaflet και πλακίδια OpenStreetMap από CDN)

## Εγκατάσταση

1. Αντιγράψτε τον φάκελο **`prototype`** στον φάκελο του web server, ώστε η
   εφαρμογή να ανοίγει στο `http://localhost/prototype/`
   (XAMPP: `C:\xampp\htdocs\prototype`). Ο φάκελος πρέπει να λέγεται
   ακριβώς `prototype`, γιατί οι σύνδεσμοι της εφαρμογής ξεκινούν από
   `/prototype/` (η σταθερά `APP_BASE_PATH` στο `app/auth.php`).
2. Εισάγετε τη βάση δεδομένων: phpMyAdmin → Import → `database/library_db.sql`,
   ή από τερματικό: `mysql -u root -p < database/library_db.sql`.
   Το αρχείο δημιουργεί τη βάση `library_db`, τους πίνακες και τους ρόλους.
   Μπορεί να εισαχθεί ξανά χωρίς σφάλματα.
3. Ρυθμίσεις σύνδεσης: το `app/config.php` έχει τις προεπιλογές του XAMPP
   (`127.0.0.1`, `root`, χωρίς κωδικό). Αν χρειάζεται, αλλάξτε τις τιμές
   (υπόδειγμα: `app/config.example.php`).
4. Ανοίξτε `http://localhost/prototype/`.

## Κωδικοί εγγραφής (για την εργασία)

| Ρόλος           | Ειδικός κωδικός |
|-----------------|-----------------|
| Μέλος           | `MEMB2026`      |
| Βιβλιοθηκονόμος | `LIBR2026`      |

Δεν υπάρχουν έτοιμοι λογαριασμοί: δημιουργήστε έναν από τη σελίδα Εγγραφή.

## Δομή

```
prototype/
├── index.php, login.php, register.php, logout.php, dashboard.php
├── app/            auth.php (session, RBAC), csrf.php, database.php,
│                   response.php, UserService.php, config(.example).php
├── api/            JSON endpoints (login, create_account, logout)
├── includes/       header.php, footer.php
├── member/         σελίδες μέλους (placeholders)
├── librarian/      σελίδες βιβλιοθηκονόμου (placeholders)
├── assets/         css, js (main, account, map), images
└── database/       library_db.sql
```

## Ασφάλεια

- Passwords με `password_hash` / `password_verify` (bcrypt).
- Prepared statements (PDO) σε όλα τα ερωτήματα SQL.
- CSRF token σε όλες τις φόρμες POST (και στο logout).
- Έλεγχος εγκυρότητας στον browser (`assets/js/account.js`) και στον server
  (`app/UserService.php`).
- Session: `session_regenerate_id` στη σύνδεση, cookie HttpOnly/SameSite,
  καταστροφή session στο logout, no-cache στις προστατευμένες σελίδες.
- RBAC: `require_login()`, `require_member()`, `require_librarian()`.
  Σε σελίδα άλλου ρόλου εμφανίζεται «Forbidden Action» (HTTP 403).
- Εξαγωγή των εξωτερικών βιβλιοθηκών με SRI (`integrity`).

## Βάση δεδομένων

Πίνακες: `roles`, `users`, `books`, `reservations`, `loans` (διάγραμμα ER
στο `notes/ER_diagram.png`). Κάθε εγγραφή `books` είναι ένα αντίτυπο. Ένα
βιβλίο δεν είναι διαθέσιμο αν έχει κράτηση `active` ή δανεισμό με
`return_date IS NULL`.
