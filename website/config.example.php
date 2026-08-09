<?php
/**
 * Copy this file to config.php and edit.
 * Use the SAME MySQL database as ExplosiveFreeroam.
 */
return [
    'db_host' => '127.0.0.1',
    'db_user' => 'root',
    'db_pass' => '',
    'db_name' => 'explosivefreeroam', // change to your DB name

    'site_name' => 'WTLS Clone Beta v0.1',
    'site_brand' => 'WTLS Clone Beta v0.1',
    'currency_label' => 'Tokens',

    // Shared secret for api/deliver.php (change this)
    'api_key' => 'CHANGE_ME_TO_A_LONG_RANDOM_STRING',

    // Token packs (5 Tokens = $0.25)
    'ugc_packs' => [
        ['id' => 'tok_5',    'ugc_cents' => 500,    'label' => '5 Tokens',    'usd' => 0.25],
        ['id' => 'tok_10',   'ugc_cents' => 1000,   'label' => '10 Tokens',   'usd' => 0.50],
        ['id' => 'tok_50',   'ugc_cents' => 5000,   'label' => '50 Tokens',   'usd' => 2.50],
        ['id' => 'tok_100',  'ugc_cents' => 10000,  'label' => '100 Tokens',  'usd' => 5.00],
        ['id' => 'tok_220',  'ugc_cents' => 22000,  'label' => '220 Tokens',  'usd' => 10.00],
        ['id' => 'tok_460',  'ugc_cents' => 46000,  'label' => '460 Tokens',  'usd' => 20.00],
    ],
];
