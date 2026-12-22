<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$equipement_id = $_GET['id'] ?? '';
$erreur_technique = null; 

try {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$equipement_id]);
    $equipement = $stmt->fetch();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$equipement_id]);
    $prets = $stmt->fetchAll();

} catch (Exception $e) {
    $erreur_technique = $e->getMessage();
    $equipement = null;
}

$titre = $equipement ? $equipement['designation'] : '404';
?>

<?php include __DIR__ . '/inc/header.php'; ?>

  <main class="container my-4">
    <a href="liste.php" class="btn btn-outline-primary mb-3"><i class="bi bi-arrow-left"></i> Retour à la liste</a>
    <?php if ($equipement) { ?>
          <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title d-flex flex-wrap align-items-center gap-2">
                <?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?>
                <span class="badge text-bg-<?= $equipement['etat'] === 'Disponible' ? 'success' : ($equipement['etat'] === 'Prêté' ? 'warning' : 'danger') ?> ms-auto"><?= e($equipement['etat']) ?></span>
            </h5>
            <p class="card-text">Salle B12 - acheté en 2023</p>
            <a href="<?= e($equipement['etat']) === 'Disponible' ? 'formulaire.php?equipement=' . e($equipement['id']) : '' ?>" class="btn btn-primary <?= e($equipement['etat']) === 'Disponible' ? '' : 'disabled' ?>">Emprunter</a>
        </div>
    </div>

    <h4>Historique des prêts</h4>
    <table class="table">
        <tbody>
          <?php foreach ($prets as $pret) { ?>
            <tr>
                <td><?= e($pret['emprunteur']) ?></td>
                <td><?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_effective'] ?: $pret['date_retour_prevue']) ?></td>
            </tr>
          <?php } ?>
        </tbody>
    </table>
    <?php } else {
      if ($erreur_technique !== null) { ?>
          <div class="alert alert-danger" role="alert">
              Erreur lors de la récupération des informations de l'équipement.
          </div>
        <?php } else {
        http_response_code(404);  ?>
        <p class="text-muted">équipement non trouvé.</p>
    <?php } }?>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>