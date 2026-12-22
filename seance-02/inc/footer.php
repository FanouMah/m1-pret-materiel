  <footer class="text-center text-body-secondary small border-top py-3 mt-auto">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
    <?php if ($erreur_technique !== null) { ?>
  <script>
    // Détail technique pour le développeur (F12 > Console), jamais affiché dans la page
    console.error(<?= json_encode($erreur_technique, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>);
  </script>
  <?php } ?>
  <script>
    const page = location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.navbar .nav-link').forEach(lien => {
      if (lien.getAttribute('href') === page) {
        lien.classList.add('active');
        lien.setAttribute('aria-current', 'page');
      }
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>