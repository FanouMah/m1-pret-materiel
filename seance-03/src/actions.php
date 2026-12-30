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
    // Message laissé en session par action_retour : lu une seule fois, puis effacé
    session_start();
    $message = $_SESSION['message_retour'] ?? null;
    unset($_SESSION['message_retour']);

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
        'message'          => $message,
        'erreur_technique' => $erreur_technique,
    ];

    vue('detail', $donnees, $equipement ? $equipement['designation'] : 'Erreur');
}

// Vrai si $date est une date réelle au format AAAA-MM-JJ (refuse « demain », « 2026-02-30 »…)
function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

function action_formulaire(): void
{
    $pdo = connecter();

    $emprunteur = '';
    $email = '';
    $equipement_id = $_GET['equipement'] ?? '';
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';
    $errors = [];
    $erreur_technique = null;

    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

    $donnees = [
        'emprunteur'       => $emprunteur,
        'email'            => $email,
        'equipement_id'    => $equipement_id,
        'date_sortie'      => $date_sortie,
        'date_retour'      => $date_retour,
        'remarques'        => $remarques,
        'errors'           => $errors,
        'erreur_technique' => $erreur_technique,
        'equipements'      => $equipements,
    ];

    vue('formulaire', $donnees, 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement_id = trim($_POST['equipement'] ?? '');
    $date_sortie = trim($_POST['date_sortie'] ?? '');
    $date_retour = trim($_POST['date_retour'] ?? '');
    $remarques = trim($_POST['remarques'] ?? '');
    $errors = [];
    $erreur_technique = null;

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

    session_start();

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

            $_SESSION['message_retour'] = ['type' => 'success', 'texte' => 'Le prêt a bien été enregistré.'];
            rediriger('/equipements/' . $equipement_id);
        } catch (RuntimeException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = $e->getMessage();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = "Le prêt n'a pas pu être enregistré.";
            $erreur_technique = $e->getMessage();
        }
    }

    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

    $donnees = [
        'emprunteur'       => $emprunteur,
        'email'            => $email,
        'equipement_id'    => $equipement_id,
        'date_sortie'      => $date_sortie,
        'date_retour'      => $date_retour,
        'remarques'        => $remarques,
        'errors'           => $errors,
        'erreur_technique' => $erreur_technique,
        'equipements'      => $equipements,
    ];

    vue('formulaire', $donnees, 'Nouveau prêt');
}

function action_retour(int $id): void
{
    date_default_timezone_set('Indian/Antananarivo');

    session_start();

    $pdo = connecter();
    $id_equipement = null;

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
        $_SESSION['message_retour'] = ['type' => 'success', 'texte' => 'Le retour a bien été enregistré.'];
    } catch (RuntimeException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['message_retour'] = ['type' => 'danger', 'texte' => $e->getMessage()];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['message_retour'] = ['type' => 'danger', 'texte' => "Erreur lors de l'enregistrement du retour."];
    }

    // Prêt inconnu : pas de fiche où afficher le message, on répond 404 avec ce message
    if ($id_equipement === null) {
        $texte = $_SESSION['message_retour']['texte'];
        unset($_SESSION['message_retour']);
        erreur(404, $texte);
    }
    rediriger('/equipements/' . $id_equipement);
}