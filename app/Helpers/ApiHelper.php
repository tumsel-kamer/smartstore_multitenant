<?php

// =====================================================================

// Helper pour générer les URLs API dans les vues Blade

// app/Helpers/ApiHelper.php

if (!function_exists('api_route')) {
    /**
     * Génère une URL pour les routes API
     */
    function api_route(string $name, array $parameters = []): string
    {
        return route('api.products.' . $name, $parameters);
    }
}

if (!function_exists('product_search_config')) {
    /**
     * Récupère la configuration de recherche de produits
     */
    function product_search_config(?string $key = null): mixed
    {
        $config = config('products.search', []);
        
        if ($key) {
            return data_get($config, $key);
        }
        
        return $config;
    }
}