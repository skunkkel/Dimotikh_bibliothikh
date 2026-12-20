/**
 * Έλεγχος εγκυρότητας των φορμών εγγραφής και σύνδεσης στον browser.
 *
 * Οι κανόνες είναι ίδιοι με αυτούς του server.
 * Ο έλεγχος στον browser διευκολύνει τον χρήστη, αλλά ο server
 * επικυρώνει ξανά τα δεδομένα, γιατί το JavaScript μπορεί να παρακαμφθεί.
 */

/** Κανόνες επικύρωσης (κοινοί με τον server). */
const RULES = {
    username: /^[\p{L}\p{N}_-]{3,50}$/u,
    phone: /^[0-9+\s()-]{7,20}$/,
    roles: ['member', 'librarian'],
    emailMaxLength: 190,
    passwordMinBytes: 8,
    passwordMaxBytes: 72
};

/**
 * Επιστρέφει το μέγεθος ενός κειμένου σε bytes (UTF-8),
 * όπως το μετράει ο server με την strlen().
 *
 * @param {string} text Το κείμενο.
 * @returns {number} Το πλήθος των bytes.
 */
function byteLength(text) {
    return new TextEncoder().encode(text).length;
}

/**
 * Εμφανίζει μήνυμα σφάλματος κάτω από ένα πεδίο.
 *
 * @param {HTMLElement} field   Το πεδίο της φόρμας.
 * @param {string}      message Το μήνυμα σφάλματος.
 */
function showFieldError(field, message) {
    clearFieldError(field);

    const error = document.createElement('div');
    error.className = 'field-error';
    error.id = field.id + '-error';
    error.textContent = message;

    field.setAttribute('aria-invalid', 'true');
    field.setAttribute('aria-describedby', error.id);
    field.insertAdjacentElement('afterend', error);
}

/**
 * Αφαιρεί το μήνυμα σφάλματος ενός πεδίου (αν υπάρχει).
 *
 * @param {HTMLElement} field Το πεδίο της φόρμας.
 */
function clearFieldError(field) {
    const old = document.getElementById(field.id + '-error');

    if (old) {
        old.remove();
    }

    field.removeAttribute('aria-invalid');
    field.removeAttribute('aria-describedby');
}

/**
 * Ελέγχει ένα πεδίο και επιστρέφει μήνυμα σφάλματος ή null.
 *
 * @param {HTMLInputElement|HTMLSelectElement} field Το πεδίο.
 * @returns {string|null} Μήνυμα σφάλματος ή null αν το πεδίο είναι έγκυρο.
 */
function validateField(field) {
    const value = field.value;

    switch (field.name) {
        case 'username':
            return RULES.username.test(value.trim())
                ? null
                : 'Το όνομα χρήστη πρέπει να έχει 3 έως 50 χαρακτήρες ' +
                  '(γράμματα, αριθμούς, _ ή -).';

        case 'email':
            return field.validity.valid &&
                   value.trim().length <= RULES.emailMaxLength
                ? null
                : 'Παρακαλώ συμπλήρωσε έγκυρο email.';

        case 'phone':
            return value.trim() === '' || RULES.phone.test(value.trim())
                ? null
                : 'Παρακαλώ συμπλήρωσε έγκυρο αριθμό τηλεφώνου.';

        case 'password':
            // Στη σύνδεση αρκεί να μην είναι κενός.
            if (field.form.id === 'login-form') {
                return value !== '' ? null : 'Συμπλήρωσε τον κωδικό σου.';
            }

            return byteLength(value) >= RULES.passwordMinBytes &&
                   byteLength(value) <= RULES.passwordMaxBytes
                ? null
                : 'Ο κωδικός πρέπει να έχει 8 έως 72 bytes ' +
                  '(τα ελληνικά γράμματα μετράνε για 2 bytes).';

        case 'role':
            return RULES.roles.includes(value)
                ? null
                : 'Επίλεξε ρόλο.';

        case 'registration_code':
            return value.trim() !== ''
                ? null
                : 'Συμπλήρωσε τον ειδικό κωδικό εγγραφής.';

        default:
            return null;
    }
}

/**
 * Συνδέει τον έλεγχο εγκυρότητας σε μια φόρμα: έλεγχος κατά την
 * υποβολή (η φόρμα δεν στέλνεται αν υπάρχει λάθος) και
 * διόρθωση των μηνυμάτων καθώς ο χρήστης διορθώνει τα πεδία.
 *
 * @param {HTMLFormElement} form Η φόρμα.
 */
function setupFormValidation(form) {
    const fields = Array.from(
        form.querySelectorAll('input[name], select[name]')
    ).filter(function (field) {
        return field.type !== 'hidden';
    });

    form.addEventListener('submit', function (event) {
        let firstInvalid = null;

        fields.forEach(function (field) {
            const message = validateField(field);

            if (message) {
                showFieldError(field, message);
                firstInvalid = firstInvalid || field;
            } else {
                clearFieldError(field);
            }
        });

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });

    fields.forEach(function (field) {
        field.addEventListener('input', function () {
            // Μετά από λάθος, ξαναελέγχουμε το πεδίο όσο πληκτρολογεί.
            if (field.hasAttribute('aria-invalid')) {
                const message = validateField(field);

                if (message) {
                    showFieldError(field, message);
                } else {
                    clearFieldError(field);
                }
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', function () {
    ['register-form', 'login-form'].forEach(function (id) {
        const form = document.getElementById(id);

        if (form) {
            setupFormValidation(form);
        }
    });
});
