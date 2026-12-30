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

    <form action="<?= url('/prets/nouveau') ?>" method="post">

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
