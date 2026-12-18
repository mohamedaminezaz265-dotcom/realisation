
<?php

function get_destinations() {
    $donnees = file_get_contents(__DIR__ . "/data/worldguide.json");
    $destinations = json_decode($donnees, true);
    return $destinations;
}

function get_links() {
    return [
        [
            'nom' => 'Home',
            'lien' => '#hero'
        ],
        [
            'nom' => 'Destinations',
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
            'nom' => 'Explore',
            'description' => 'Discover amazing destinations around the world.'
        ],
        [
            'nom' => 'Discover',
            'description' => 'Experience different cultures and traditions.'
        ],
        [
            'nom' => 'Enjoy',
            'description' => 'Create unforgettable travel memories.'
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
