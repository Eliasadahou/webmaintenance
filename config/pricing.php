<?php
// Configuration des prix et plans
return [
    'subscriptions' => [
        'basic' => [
            'name' => 'Basic',
            'price' => 9,
            'features' => [
                'Accès aux tutoriels de base',
                'Support communautaire',
                '5 diagnostics gratuits/mois'
            ]
        ],
        'premium' => [
            'name' => 'Premium',
            'price' => 19,
            'features' => [
                'Tutoriels avancés',
                'Support email prioritaire',
                'Diagnostics illimités',
                'Guides vidéo exclusifs'
            ]
        ],
        'expert' => [
            'name' => 'Expert',
            'price' => 39,
            'features' => [
                'Tout inclus Premium',
                'Consultations vidéo 1h/mois',
                'Accès aux outils pro',
                'Support téléphonique'
            ]
        ]
    ],
    'services' => [
        'diagnostic' => 19,
        'consultation' => 49,
        'remote_support' => 29
    ]
];
?>
