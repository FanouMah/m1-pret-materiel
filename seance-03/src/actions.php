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

function action_retour(int $id) {
    echo "action_retour($id)\n";
}