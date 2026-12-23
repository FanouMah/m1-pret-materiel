<?php

function action_accueil() {
    echo "action_accueil\n";
}

function action_liste() {
    echo "action_liste\n";
}

function action_detail(int $id) {
    echo "action_detail($id)\n";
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

function erreur(int $code, string $message) {
    http_response_code($code);
    echo "Erreur $code : $message\n";
}