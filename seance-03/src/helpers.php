<?php
// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    if ($etat === 'Disponible') {
        return 'success';
    }
    if ($etat === 'Prêté') {
        return 'warning';
    }
    return 'danger';
}

function url(string $chemin): string
{
    return $chemin;
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['message' => $message], 'Erreur');
    exit;
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
