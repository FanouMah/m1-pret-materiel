<?php
require __DIR__ . '/inc/db.php';

$q = $_GET['q'] ?? '';

try {
    $pdo = connecter();

    if ($q === '') {
      $sql = "SELECT * FROM equipements ORDER BY reference";
      $stmt = $pdo->query($sql);
      $equipements = $stmt->fetchAll();
    } else {
      $sql = "SELECT * FROM equipements WHERE designation = ? ORDER BY reference";
      $stmt = $pdo->prepare($sql);
      $stmt->execute([$q]);
      $equipements = $stmt->fetchAll();
    }
} catch (Exception $e) {
    $erreur_technique = $e->getMessage();
    $equipements = [];
}


$titre = 'Équipements';
?>

<?php include __DIR__ . '/inc/header.php'; ?>

  <main class="container my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 mb-3">
      <h2 class="mb-0">Équipements</h2>
      <form class="d-flex" role="search" method="get" action="liste.php">
        <input class="form-control me-2" name="q" type="search" placeholder="Désignation" value="<?= e($q) ?>"/>
        <button class="btn btn-outline-success" type="submit">Rechercher</button>
      </form>
    </div>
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