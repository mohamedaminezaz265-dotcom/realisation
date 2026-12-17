<?php

function charger_donnees_worldguide() {
    $fichier = __DIR__ . '/data/worldguide.json';
    $contenu_json = file_get_contents($fichier);
    return json_decode($contenu_json, true);
}

function get_destinations() {
    $donnees = charger_donnees_worldguide();
    return $donnees['destinations'];
}

function get_links() {
    return [
 [
    'nom' => 'Destination',
    'lien' => '#destination'
   ],
    [
  'nom' => 'About us',
 'lien' => '#why'
 ],
   [
  'nom' => 'Reviews',
 'lien' => '#reviews'
   ]
 ];
}



function get_features() {
    return [
        [
            'nom' => '✈ Explore',
            'description' => 'Discover amazing destinations.'
        ],
        [
            'nom' => '🌍 Discover',
            'description' => 'Experience different cultures.'
        ],
        [
            'nom' => '♥ Enjoy',
            'description' => 'Create unforgettable memories.'
        ]
    ];
}

function get_reviews() {
    return [
        [
            'nom' => 'Amine',
            'pays' => 'Morocco',
            'commentaire' => 'WorldGuide helped me discover new places.'
        ],
        [
            'nom' => 'Sarah',
            'pays' => 'France',
            'commentaire' => 'The recommendations made exploring easier.'
        ],
        [
            'nom' => 'Yuki',
            'pays' => 'Japan',
            'commentaire' => 'I discovered amazing experiences.'
        ]
    ];
}
