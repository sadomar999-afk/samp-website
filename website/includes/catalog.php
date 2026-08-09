<?php
/**
 * Shop catalog — currency: Tokens (DB column still UGC; 100 = 1.00 Token).
 * Rate: 5 Tokens = $0.25 USD ($0.05 / Token).
 */
return [
    'categories' => [
        'all' => 'All items',
        'discounts' => 'Discounts',
        'premium' => 'Premium account',
        'packages' => 'Random packages',
        'tokens' => 'Token packs',
        'money' => 'Game money',
        'misc' => 'Misc',
    ],

    'items' => [
        // Premium
        ['id' => 'prem_5', 'cat' => 'premium', 'name' => 'Premium account - 5 days', 'usd' => 2.50, 'ugc_cents' => 150, 'icon' => 'premium', 'discount' => 0],
        ['id' => 'prem_30', 'cat' => 'premium', 'name' => 'Premium account - 30 days', 'usd' => 10.00, 'ugc_cents' => 500, 'icon' => 'premium', 'discount' => 0],
        ['id' => 'prem_60', 'cat' => 'premium', 'name' => 'Premium account - 60 days', 'usd' => 18.00, 'ugc_cents' => 750, 'icon' => 'premium', 'discount' => 11],
        ['id' => 'prem_90', 'cat' => 'premium', 'name' => 'Premium account - 90 days', 'usd' => 26.00, 'ugc_cents' => 1000, 'icon' => 'premium', 'discount' => 8],
        ['id' => 'prem_180', 'cat' => 'premium', 'name' => 'Premium account - 180 days', 'usd' => 48.00, 'ugc_cents' => 1800, 'icon' => 'premium', 'discount' => 0],

        // Packages
        ['id' => 'pkg_1', 'cat' => 'packages', 'name' => 'Random packages - 1', 'usd' => 0.75, 'ugc_cents' => 15, 'icon' => 'package', 'discount' => 0],
        ['id' => 'pkg_5', 'cat' => 'packages', 'name' => 'Random packages - 5', 'usd' => 3.75, 'ugc_cents' => 75, 'icon' => 'package', 'discount' => 0],
        ['id' => 'pkg_10', 'cat' => 'packages', 'name' => 'Random packages - 10', 'usd' => 6.25, 'ugc_cents' => 125, 'icon' => 'package', 'discount' => 0],
        ['id' => 'pkg_50', 'cat' => 'packages', 'name' => 'Random packages - 50', 'usd' => 25.00, 'ugc_cents' => 500, 'icon' => 'package', 'discount' => 0],

        // Token packs (5 Tokens = $0.25)
        ['id' => 'tok_5', 'cat' => 'tokens', 'name' => '5 Tokens', 'usd' => 0.25, 'ugc_cents' => 500, 'icon' => 'ugc', 'discount' => 0],
        ['id' => 'tok_10', 'cat' => 'tokens', 'name' => '10 Tokens', 'usd' => 0.50, 'ugc_cents' => 1000, 'icon' => 'ugc', 'discount' => 0],
        ['id' => 'tok_25', 'cat' => 'tokens', 'name' => '25 Tokens', 'usd' => 1.25, 'ugc_cents' => 2500, 'icon' => 'ugc', 'discount' => 0],
        ['id' => 'tok_50', 'cat' => 'tokens', 'name' => '50 Tokens', 'usd' => 2.50, 'ugc_cents' => 5000, 'icon' => 'ugc', 'discount' => 0],
        ['id' => 'tok_100', 'cat' => 'tokens', 'name' => '100 Tokens', 'usd' => 5.00, 'ugc_cents' => 10000, 'icon' => 'ugc', 'discount' => 0],
        ['id' => 'tok_220', 'cat' => 'tokens', 'name' => '220 Tokens', 'usd' => 10.00, 'ugc_cents' => 22000, 'icon' => 'ugc', 'discount' => 0],
        ['id' => 'tok_460', 'cat' => 'tokens', 'name' => '460 Tokens', 'usd' => 20.00, 'ugc_cents' => 46000, 'icon' => 'ugc', 'discount' => 0],
        ['id' => 'tok_700', 'cat' => 'tokens', 'name' => '700 Tokens', 'usd' => 30.00, 'ugc_cents' => 70000, 'icon' => 'ugc', 'discount' => 0],
        ['id' => 'tok_1200', 'cat' => 'tokens', 'name' => '1,200 Tokens', 'usd' => 50.00, 'ugc_cents' => 120000, 'icon' => 'ugc', 'discount' => 0],

        // Game money
        ['id' => 'money_100k', 'cat' => 'money', 'name' => 'Game money - $100,000', 'usd' => 0.25, 'ugc_cents' => 25, 'icon' => 'money', 'discount' => 0, 'cash' => 100000],
        ['id' => 'money_225k', 'cat' => 'money', 'name' => 'Game money - $225,000', 'usd' => 0.50, 'ugc_cents' => 50, 'icon' => 'money', 'discount' => 0, 'cash' => 225000],
        ['id' => 'money_500k', 'cat' => 'money', 'name' => 'Game money - $500,000', 'usd' => 1.00, 'ugc_cents' => 100, 'icon' => 'money', 'discount' => 0, 'cash' => 500000],
        ['id' => 'money_825k', 'cat' => 'money', 'name' => 'Game money - $825,000', 'usd' => 1.50, 'ugc_cents' => 150, 'icon' => 'money', 'discount' => 0, 'cash' => 825000],
        ['id' => 'money_1_5m', 'cat' => 'money', 'name' => 'Game money - $1,500,000', 'usd' => 2.50, 'ugc_cents' => 250, 'icon' => 'money', 'discount' => 0, 'cash' => 1500000],
        ['id' => 'money_3_25m', 'cat' => 'money', 'name' => 'Game money - $3,250,000', 'usd' => 5.00, 'ugc_cents' => 500, 'icon' => 'money', 'discount' => 0, 'cash' => 3250000],
        ['id' => 'money_7m', 'cat' => 'money', 'name' => 'Game money - $7,000,000', 'usd' => 10.00, 'ugc_cents' => 1000, 'icon' => 'money', 'discount' => 0, 'cash' => 7000000],
        ['id' => 'money_15m', 'cat' => 'money', 'name' => 'Game money - $15,000,000', 'usd' => 20.00, 'ugc_cents' => 2000, 'icon' => 'money', 'discount' => 10, 'cash' => 15000000],
        ['id' => 'money_24m', 'cat' => 'money', 'name' => 'Game money - $24,000,000', 'usd' => 30.00, 'ugc_cents' => 3000, 'icon' => 'money', 'discount' => 10, 'cash' => 24000000],

        // Misc
        ['id' => 'namechange', 'cat' => 'misc', 'name' => 'Instant name change on server', 'usd' => 10.00, 'ugc_cents' => 150, 'icon' => 'misc', 'discount' => 0],
        ['id' => 'fight_box', 'cat' => 'misc', 'name' => 'Fighting style - Box', 'usd' => 0.50, 'ugc_cents' => 25, 'icon' => 'misc', 'discount' => 0],
        ['id' => 'fight_kung', 'cat' => 'misc', 'name' => 'Fighting style - Kung Fu', 'usd' => 0.50, 'ugc_cents' => 25, 'icon' => 'misc', 'discount' => 0],
    ],
];
