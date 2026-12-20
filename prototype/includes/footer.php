
</main>

<footer class="site-footer">
    <p>
        &copy; <?= date('Y') ?> Δημοτική Βιβλιοθήκη.
        Με επιφύλαξη παντός δικαιώματος.
    </p>
</footer>

<?php if (!empty($use_leaflet)): ?>
    <!-- Leaflet JavaScript (μόνο στις σελίδες με χάρτη) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin="anonymous"></script>
<?php endif; ?>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

<!-- JavaScript της εκάστοτε σελίδας -->
<?php if (!empty($page_js)): ?>
    <script src="<?= htmlspecialchars($page_js, ENT_QUOTES, 'UTF-8') ?>" defer></script>
<?php endif; ?>

<!-- Κοινό JavaScript (dark mode, επιβεβαίωση αποσύνδεσης) -->
<script src="/prototype/assets/js/main.js" defer></script>

</body>
</html>
