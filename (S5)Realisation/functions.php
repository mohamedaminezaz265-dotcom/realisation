<?php

function charger_donnees_worldguide() {
    $fichier = __DIR__ . '/data/worldguide.json';
    $contenu_json = file_get_contents($fichier);
    return json_decode($contenu_json, true);
}

function get_links() {
    $donnees = charger_donnees_worldguide();
    return $donnees['links'];
}

function get_destinations() {
    $donnees = charger_donnees_worldguide();
    return $donnees['destinations'];
}

function get_features() {
    $donnees = charger_donnees_worldguide();
    return $donnees['features'];
}

function get_reviews() {
    $donnees = charger_donnees_worldguide();
    return $donnees['reviews'];
}
