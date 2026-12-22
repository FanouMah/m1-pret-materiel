<?php
require __DIR__ . '/inc/db.php';

// Vrai si $date est une date réelle au format AAAA-MM-JJ (refuse « demain », « 2026-02-30 »…)
function date_valide(string $date): bool
{
  $d = DateTime::createFromFormat('!Y-m-d', $date);
  return $d !== false && $d->format('Y-m-d') === $date;
}

$pdo = connecter();

// Valeurs du formulaire : vides en GET, reprises de $_POST après un envoi
$emprunteur = '';
$email = '';
$equipement_id = $_GET['equipement'] ?? '';   // présélection depuis l'adresse
$date_sortie = '';
$date_retour = '';
$remarques = '';
$errors = [];
$erreur_technique = null;                     // détail affiché seulement dans la console JS

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $emprunteur = trim($_POST['emprunteur'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $equipement_id = trim($_POST['equipement'] ?? '');
  $date_sortie = trim($_POST['date_sortie'] ?? '');
  $date_retour = trim($_POST['date_retour'] ?? '');
  $remarques = trim($_POST['remarques'] ?? '');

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
    $stmt = $pdo->prepare("SELECT 1 FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$equipement_id]);
    if (!$stmt->fetchColumn()) {
      $errors[] = "L'équipement sélectionné n'est pas disponible.";
    }
  }

  if ($date_sortie === '') {
    $errors[] = "La date de sortie est requise.";
  } elseif (!date_valide($date_sortie)) {
    $errors[] = "La date de sortie n'est pas une date valide.";
  }

  if ($date_retour === '') {
    $errors[] = "La date de retour est requise.";
  } elseif (!date_valide($date_retour)) {
    $errors[] = "La date de retour n'est pas une date valide.";
  } elseif (date_valide($date_sortie) && $date_retour < $date_sortie) {
    $errors[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
  }

  if (empty($errors)) {
    try {
      $pdo->beginTransaction();

      $stmt = $pdo->prepare("INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->execute([$emprunteur, $email, $equipement_id, $date_sortie, $date_retour, $remarques === '' ? null : $remarques]);

      // Contrôle de disponibilité DANS la transaction : si un autre prêt vient d'être
      // enregistré pour cet équipement, aucune ligne n'est modifiée et on annule tout.
      $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
      $stmt->execute([$equipement_id]);
      if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("L'équipement $equipement_id n'est plus disponible.");
      }

      $pdo->commit();

      header('Location: detail.php?id=' . urlencode($equipement_id));
      exit;

    } catch (Exception $e) {
      if ($pdo->inTransaction()) {
        $pdo->rollBack();
      }
      $errors[] = "Le prêt n'a pas pu être enregistré.";
      $erreur_technique = $e->getMessage();
    }
  }
}

$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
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

    <?php if ($errors): ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if (!$equipements): ?>
      <div class="alert alert-warning" role="alert">
        Aucun équipement n'est disponible pour le moment.
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($emprunteur) ?>" >
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="text" id="email" name="email" class="form-control" value="<?= e($email) ?>" >
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select" >
            <?php foreach ($equipements as $eq): ?>
                <option value="<?= e($eq['id']) ?>" <?= (string) $eq['id'] === $equipement_id ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
            <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($date_sortie) ?>" >
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= e($date_retour) ?>" >
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" class="form-control" rows="3"><?= e($remarques) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary mb-3">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="text-center text-body-secondary small border-top py-3 mt-auto">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <?php if ($erreur_technique !== null): ?>
  <script>
    // Détail technique pour le développeur (F12 > Console), jamais affiché dans la page
    console.error(<?= json_encode($erreur_technique, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>);
  </script>
  <?php endif; ?>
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
