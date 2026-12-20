
document.addEventListener('DOMContentLoaded', function () {

    // Εντοπισμός του στοιχείου του χάρτη
    const mapElement = document.getElementById('map');

    // Αν δεν υπάρχει χάρτης στη σελίδα, σταματάμε
    if (!mapElement) {
        return;
    }

    // Συντεταγμένες Δημοτικής Βιβλιοθήκης
    const libraryLocation = [37.94582, 23.64856];

    // Δημιουργία χάρτη
    const map = L.map('map').setView(libraryLocation, 16);

    // Προσθήκη χάρτη OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    // Προσθήκη δείκτη στη βιβλιοθήκη
    const marker = L.marker(libraryLocation).addTo(map);

    // Αναδυόμενο μήνυμα
    marker.bindPopup(`
        <strong>Δημοτική Βιβλιοθήκη Πειραιά</strong><br>
        Ελευθερίου Βενιζέλου 22<br>
        185 31, Πειραιάς
    `);

    // Άνοιγμα του μηνύματος όταν φορτώνεται ο χάρτης
    marker.openPopup();

});
