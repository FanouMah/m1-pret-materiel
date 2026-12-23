<?php 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit;
}

$id_pret = $_POST['id_pret'] ?? null;
$id_equipement = $_POST['id_equipement'] ?? null;


if ($id_pret !== null && $id_equipement !== null) {
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = CURRENT_DATE WHERE id = ?');
        $stmt->execute([$id_pret]);

        $stmt = $pdo->prepare('UPDATE equipements SET etat = "Disponible" WHERE id = ?');
        $stmt->execute([$id_equipement]);

        $pdo->commit();

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erreur_technique = $e->getMessage();
    } finally {
        $pdo = null;
        header('Location: detail.php?id=' . urlencode($id_equipement));
        exit;
    }
} else {
    header('Location: liste.php');
    exit;
}
?>