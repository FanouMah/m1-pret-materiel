<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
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