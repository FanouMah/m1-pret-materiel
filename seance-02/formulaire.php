<!DOCTYPE html>
<html lang="fr">

<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $emprunteur = trim($_POST['emprunteur'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $equipement_id = trim($_POST['equipement'] ?? '');
  $date_sortie = trim($_POST['date_sortie'] ?? '');
  $date_retour = trim($_POST['date_retour'] ?? '');
  $remarques = trim($_POST['remarques'] ?? '');
  $errors = [];

  if ($emprunteur === '') {
    $errors[] = "Le nom de l'emprunteur est requis.";
  }

  if ($email === '') {
    $errors[] = "L'e-mail est requis.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "L'e-mail doit être valide.";
  }

  if ($equipement_id === '') {
    $errors[] = "L'équipement est requis.";
  } else {
    $pdo = connecter();
    $stmt = $pdo->prepare("SELECT 1 FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$equipement_id]);
    if (!$stmt->fetchColumn()) {
      $errors[] = "L'équipement sélectionné n'est pas disponible.";
    }
  }

  if ($date_sortie === '') {
    $errors[] = "La date de sortie est requise.";
  }

  if ($date_retour === '') {
    $errors[] = "La date de retour est requise.";
  } elseif ($date_sortie !== '' && $date_retour < $date_sortie) {
    $errors[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
  }

  if (empty($errors)) {
    $pdo = null;
    try {
        $pdo = connecter();
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$emprunteur, $email, $equipement_id, $date_sortie, $date_retour, $remarques]);
        
        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$equipement_id]);

        $pdo->commit();

        header('Location: liste.php');
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $errors[] = "Échec : " . $e->getMessage();
    }
  }
}

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements  where etat = \'Disponible\' ORDER BY reference')->fetchAll();

$_GET["equipement"] = $_GET["equipement"] ?? null;

?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <nav class="navbar navbar-expand-md bg-primary navbar-dark">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>

        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" aria-current="page" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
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
    <h2>Nouveau prêt</h2>
    <form action="formulaire.php" method="post">

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select">
            <?php foreach ($equipements as $eq): ?>
                <option value="<?= e($eq['id']) ?>" <?= $_GET["equipement"] === e($eq['id']) ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
            <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour" name="date_retour" class="form-control" required>
        </div>
      </div>
      
      <div class="mb-3">
        <label for="remarques">Remarques</label>
        <textarea id="remarques" name="remarques" class="form-control" rows="3"></textarea>
      </div>

      <button type="submit" class="btn btn-primary mb-3">Enregistrer le prêt</button>

      <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($errors) && $errors) { 
        
        ?>
      <div class="alert alert-danger" role="alert">
        <?php foreach ($errors as $error) { ?>
          <li class="list-group-item"><?= e($error) ?></li>
        <?php } ?>
      </div>
      <?php } ?>
    </form>
  </main>

  <footer class="text-center text-body-secondary small border-top py-3 mt-auto">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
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
