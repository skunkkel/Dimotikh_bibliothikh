/**
 * Κοινό JavaScript όλων των σελίδων:
 *  - επιβεβαίωση πριν από την αποσύνδεση,
 *  - εναλλαγή φωτεινής/σκοτεινής λειτουργίας (Dark Mode).
 */

document.addEventListener('DOMContentLoaded', function () {

    // Επιβεβαίωση πριν από την αποσύνδεση
    const logoutForms = document.querySelectorAll('.logout-form');

    logoutForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmed = confirm('Είστε σίγουροι ότι θέλετε να αποσυνδεθείτε;');

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

});

// DARKMODE επιλογή χρήστη
document.addEventListener('DOMContentLoaded', function () {

    const themeButton = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const themeLabel = document.getElementById('theme-label');

    if (!themeButton) {
        return;
    }

    // Ανάκτηση της αποθηκευμένης επιλογής.
    let savedTheme = 'light';

    try {
        savedTheme = localStorage.getItem('library-theme') || 'light';
    } catch (error) {
        savedTheme = 'light';
    }

    /**
     * Εφαρμόζει το θέμα στη σελίδα, ενημερώνει το κουμπί και
     * αποθηκεύει την επιλογή στο localStorage.
     *
     * @param {string} theme "light" ή "dark".
     */
    function applyTheme(theme) {

        if (theme !== 'dark' && theme !== 'light') {
            theme = 'light';
        }

        document.documentElement.setAttribute('data-theme', theme);

        if (theme === 'dark') {
            themeIcon.textContent = '☀️';
            themeLabel.textContent = 'Light Mode';
            themeButton.setAttribute('aria-pressed', 'true');
            themeButton.setAttribute(
                'aria-label',
                'Ενεργοποίηση φωτεινής λειτουργίας'
            );
        } else {
            themeIcon.textContent = '🌙';
            themeLabel.textContent = 'Dark Mode';
            themeButton.setAttribute('aria-pressed', 'false');
            themeButton.setAttribute(
                'aria-label',
                'Ενεργοποίηση σκοτεινής λειτουργίας'
            );
        }

        try {
            localStorage.setItem('library-theme', theme);
        } catch (error) {
            // Η εφαρμογή συνεχίζει να λειτουργεί και χωρίς αποθήκευση.
        }
    }

    applyTheme(savedTheme);

    themeButton.addEventListener('click', function () {

        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        applyTheme(newTheme);
    });

});