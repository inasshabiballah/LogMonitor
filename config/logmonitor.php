<?php

return [

    // Seuils de statut
    'thresholds' => [
        'watched' => 30,  // score >= 30 : surveillée
        'blocked' => 70,  // score >  70 : bloquée
    ],

    // Points ajoutés par chaque règle
    'rules' => [
        'failed_login'           => 5,
        'multiple_failures'      => 30,
        'multiple_accounts'      => 40,
        'unknown_account'        => 10,
        'unusual_hour'           => 10,
        'empty_user_agent'       => 15,
        'success_after_failures' => 25,
    ],

    // Paramètres des fenêtres d'analyse
    'windows' => [
        'failures_minutes' => 10, // fenêtre d'analyse
        'failures_count'   => 5,  // nombre d'échecs pour déclencher multiple_failures
        'accounts_count'   => 3,  // nombre d'e-mails différents pour multiple_accounts
        'success_after_failures_min' => 3,  // échecs récents avant une réussite suspecte
        'unusual_hour_start'        => 0,   // heure inhabituelle : de 00h00...
        'unusual_hour_end'          => 6,   // ...à 05h59
        'dedup_minutes'             => 60,  // empty_user_agent et unusual_hour : 1 fois par heure max
    ],

    // Diminution du score
    'decay' => [
        'points_per_hour' => 10,
    ],

    // IP jamais pénalisées ni bloquées
    'whitelist' => [
        //'127.0.0.1',
        //'::1',
    ],

];