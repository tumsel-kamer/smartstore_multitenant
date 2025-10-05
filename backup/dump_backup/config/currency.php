<?php

return [
    'default' => 'XAF', // Code ISO pour le Franc CFA
    
    'currencies' => [
        'XAF' => [
            'name' => 'Franc CFA',
            'symbol' => 'FCFA',
            'code' => 'XAF',
            'precision' => 0, // Pas de décimales pour le FCFA
            'thousand_separator' => ' ',
            'decimal_separator' => ',',
            'symbol_placement' => 'after', // Symbole après le montant
        ],
        'EUR' => [
            'name' => 'Euro',
            'symbol' => '€',
            'code' => 'EUR',
            'precision' => 2,
            'thousand_separator' => ' ',
            'decimal_separator' => ',',
            'symbol_placement' => 'after',
        ]
    ]
];