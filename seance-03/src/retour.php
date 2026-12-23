<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit;
}

// Seul l'identifiant du prêt vient du formulaire : l'équipement est lu en base
$id_pret = filter_var($_POST['id_pret'] ?? '', FILTER_VALIDATE_INT);
if ($id_pret === false) {
    header('Location: liste.php');
    exit;
}

require __DIR__ . '/inc/db.php';
$pdo = connecter();

// PHP est réglé sur UTC par défaut : on fixe le fuseau de Madagascar pour date()
date_default_timezone_set('Indian/Antananarivo');

$id_equipement = null;
$resultat = 'erreur';

try {
    $pdo->beginTransaction();

    // Le prêt doit exister et ne pas être déjà rendu
    $stmt = $pdo->prepare('SELECT equipement_id, date_retour_effective FROM prets WHERE id = ?');
    $stmt->execute([$id_pret]);
    $pret = $stmt->fetch();
    if ($pret === false) {
        throw new RuntimeException("Le prêt $id_pret n'existe pas.");
    }
    $id_equipement = $pret['equipement_id'];
    if ($pret['date_retour_effective'] !== null) {
        throw new RuntimeException("Le prêt $id_pret a déjà été rendu.");
    }

    // Date locale (PHP) plutôt que CURRENT_DATE, qui est en UTC dans SQLite
    $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL');
    $stmt->execute([date('Y-m-d'), $id_pret]);
    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("Le retour du prêt $id_pret n'a pas pu être enregistré.");
    }

    $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'");
    $stmt->execute([$id_equipement]);
    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("L'équipement $id_equipement n'était pas à l'état « Prêté ».");
    }

    $pdo->commit();
    $resultat = 'ok';
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $erreur_technique = $e->getMessage();
}

// Redirection avec un indicateur pour afficher un message sur la page de détail
if ($id_equipement === null) {
    header('Location: liste.php');
} else {
    header('Location: detail.php?id=' . urlencode((string) $id_equipement) . '&retour=' . $resultat);
}
exit;
