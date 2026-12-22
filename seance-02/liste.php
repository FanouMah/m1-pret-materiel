<!DOCTYPE html>
<html lang="fr">

<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>


<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<?php include __DIR__ . '/inc/header.php'; ?>

  <main class="container my-4">
    <h2>Équipements</h2>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge text-bg-<?= $eq['etat'] === 'Disponible' ? 'success' : ($eq['etat'] === 'Prêté' ? 'warning' : 'danger') ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>

          <!-- <tr>
            <td>VP-001</td><td>Vidéoprojecteur</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a href="detail.php?ref=VP-001" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
            <td>VP-002</td><td>Vidéoprojecteur 2</td>
            <td><span class="badge text-bg-warning">Prêté</span></td>
            <td><a href="detail.php?ref=VP-002" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
            <td>PC-001</td><td>Ordinateur portable</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a href="detail.php?ref=PC-001" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
              <td>MIC-001</td><td>Microphone</td>
              <td><span class="badge text-bg-danger">En panne</span></td>
              <td><a href="detail.php?ref=MIC-001" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr> -->
        </tbody>
      </table>
    </div>
  </main>

  <?php include __DIR__ . '/inc/footer.php'; ?>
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
