// =====================================================================

// config/products.php - Configuration spécifique aux produits

<?php

return [
    
    'search' => [
        
        // Durée de cache des recherches (en secondes)
        'cache_duration' => env('PRODUCT_SEARCH_CACHE_DURATION', 300), // 5 minutes
        
        // Limite par défaut des résultats de recherche
        'default_limit' => env('PRODUCT_SEARCH_DEFAULT_LIMIT', 15),
        
        // Limite maximale des résultats
        'max_limit' => env('PRODUCT_SEARCH_MAX_LIMIT', 50),
        
        // Seuils de stock
        'stock_thresholds' => [
            'low_stock' => env('PRODUCT_LOW_STOCK_THRESHOLD', 5),
            'critical_stock' => env('PRODUCT_CRITICAL_STOCK_THRESHOLD', 1),
        ],
        
        // Poids des critères de tri pour la pertinence
        'relevance_weights' => [
            'exact_name_match' => 10,
            'name_starts_with' => 8,
            'code_exact_match' => 9,
            'code_starts_with' => 7,
            'barcode_exact' => 10,
            'name_contains' => 5,
            'description_contains' => 3,
        ],
        
    ],
    
    'autocomplete' => [
        
        // Nombre minimum de caractères avant de déclencher l'autocomplétion
        'min_chars' => env('PRODUCT_AUTOCOMPLETE_MIN_CHARS', 2),
        
        // Délai en millisecondes avant de déclencher la recherche (debounce)
        'debounce_delay' => env('PRODUCT_AUTOCOMPLETE_DEBOUNCE', 300),
        
        // Inclure les produits en rupture de stock dans les suggestions
        'include_out_of_stock' => env('PRODUCT_AUTOCOMPLETE_INCLUDE_OOS', false),
        
    ]
    
];