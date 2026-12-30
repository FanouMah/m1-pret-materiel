<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = $_GET['q'] ?? '';
    $erreur_technique = null;

    try {
        $pdo = connecter();

        if ($q === '') {
            $stmt = $pdo->query('SELECT * FROM equipements ORDER BY reference');
        } else {
            $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation like ? ORDER BY reference');
            $stmt->execute(["%$q%"]);
        }
        $equipements = $stmt->fetchAll();
    } catch (Exception $e) {
        $erreur_technique = $e->getMessage();
        $equipements = [];
    }

    $donnees = [
        'equipements'      => $equipements,
        'q'                => $q,
        'erreur_technique' => $erreur_technique,
    ];

    vue('liste', $donnees, 'Équipements');
}

function action_detail(int $id): void
{
    $erreur_technique = null;
    $prets = [];

    try {
        $pdo = connecter();

        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
        $stmt->execute([$id]);
        $equipement = $stmt->fetch();

        if ($equipement === false) {
            erreur(404, 'Équipement introuvable.');
        }

        $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $stmt->execute([$id]);
        $prets = $stmt->fetchAll();
    } catch (Exception $e) {
        $erreur_technique = $e->getMessage();
        $equipement = null;
    }

    $donnees = [
        'equipement'       => $equipement,
        'prets'            => $prets,
        'retour'           => $_GET['retour'] ?? '',
        'erreur_technique' => $erreur_technique,
    ];

    vue('detail', $donnees, $equipement ? $equipement['designation'] : 'Erreur');
}

function action_formulaire() {
    echo "action_formulaire\n";
}

function action_enregistrer() {
    echo "action_enregistrer\n";
}

function action_retour(int $id): void
{
    date_default_timezone_set('Indian/Antananarivo');

    $pdo = connecter();
    $id_equipement = null;
    $resultat = 'erreur';

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('SELECT equipement_id, date_retour_effective FROM prets WHERE id = ?');
        $stmt->execute([$id]);
        $pret = $stmt->fetch();
        if ($pret === false) {
            throw new RuntimeException("Le prêt $id n'existe pas.");
        }
        $id_equipement = $pret['equipement_id'];
        if ($pret['date_retour_effective'] !== null) {
            throw new RuntimeException("Le prêt $id a déjà été rendu.");
        }

        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL');
        $stmt->execute([date('Y-m-d'), $id]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException("Le retour du prêt $id n'a pas pu être enregistré.");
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
    }

    if ($id_equipement === null) {
        rediriger('/equipements');
    }
    rediriger('/equipements/' . $id_equipement . '?retour=' . $resultat);
}