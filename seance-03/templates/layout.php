<?php
$chemin = chemin_courant();
$equipements_actif = str_starts_with($chemin, '/equipements');
$nouveau_pret_actif = $chemin === '/prets/nouveau';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <nav class="navbar navbar-expand-md bg-primary navbar-dark">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>

        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link<?= $equipements_actif ? ' active' : '' ?>" <?= $equipements_actif ? 'aria-current="page"' : '' ?> href="<?= url('/equipements') ?>">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link<?= $nouveau_pret_actif ? ' active' : '' ?>" <?= $nouveau_pret_actif ? 'aria-current="page"' : '' ?> href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
            </li>
          </ul>
        </div>
        <img src="https://www.ituniversity.mg/wp-content/uploads/2026/08/ITU_logo_MAJ_negatif_sans_fond.png" alt="Logo ITUniversity" height="25" class="me-2">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menu" aria-controls="menu" aria-expanded="false"
                aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <?= $contenu ?>
  </main>

  <footer class="text-center text-body-secondary small border-top py-3 mt-auto">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <?php if (($erreur_technique ?? null) !== null) { ?>
  <script>
    console.error(<?= json_encode($erreur_technique, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>);
  </script>
  <?php } ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
