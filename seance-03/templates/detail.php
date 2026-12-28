    <a href="<?= url('/equipements') ?>" class="btn btn-outline-primary mb-3"><i class="bi bi-arrow-left"></i> Retour à la liste</a>

    <?php if ($retour === 'ok') { ?>
      <div class="alert alert-success" role="alert">Le retour a bien été enregistré.</div>
    <?php } elseif ($retour === 'erreur') { ?>
      <div class="alert alert-danger" role="alert">Erreur lors de l'enregistrement du retour.</div>
    <?php } ?>
    <?php if ($equipement) { ?>
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title d-flex flex-wrap align-items-center gap-2">
            <?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?>
            <span class="badge text-bg-<?= classe_etat($equipement['etat']) ?> ms-auto"><?= e($equipement['etat']) ?></span>
          </h5>
          <p class="card-text">Salle B12 - acheté en 2023</p>
          <?php if ($equipement['etat'] === 'Disponible') { ?>
            <a href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
            <?php } else { ?>
            <a class="btn btn-primary disabled" aria-disabled="true">Emprunter</a>
            <?php } ?>
        </div>
      </div>

      <h4>Historique des prêts</h4>
      <table class="table">
        <thead>
          <tr>
            <th>Emprunteur</th>
            <th>Date de sortie</th>
            <th>Retour prévu</th>
            <th>Retour effectif</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($prets as $pret) { ?>
            <tr>
              <td><?= e($pret['emprunteur']) ?></td>
              <td><?= e($pret['date_sortie']) ?></td>
              <td><?= e($pret['date_retour_prevue']) ?></td>
              <td>
                <?php if ($pret['date_retour_effective']) { ?>
                  <?= e($pret['date_retour_effective']) ?>
                <?php } else { ?>
                  <form action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" method="post">
                    <button type="submit" class="btn btn-sm btn-primary">Retour</button>
                  </form>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } else { ?>
      <div class="alert alert-danger" role="alert">
        Erreur lors de la récupération de l'équipement.
      </div>
    <?php } ?>
