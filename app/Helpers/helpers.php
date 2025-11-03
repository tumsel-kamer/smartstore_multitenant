<?php

if (!function_exists('format_currency')) {
    /**
     * Formater un montant en devise FCFA
     *
     * @param float|int|null $amount
     * @param bool $showSymbol
     * @return string
     */
    function format_currency($amount, bool $showSymbol = true): string
    {
        if ($amount === null) {
            $amount = 0;
        }

        $formatted = number_format($amount, 0, ',', ' ');
        
        return $showSymbol ? $formatted . ' FCFA' : $formatted;
    }
}

if (!function_exists('currency_symbol')) {
    /**
     * Retourner le symbole de la devise
     *
     * @return string
     */
    function currency_symbol(): string
    {
        return 'FCFA';
    }
}

if (!function_exists('format_number')) {
    /**
     * Formater un nombre
     *
     * @param float|int|null $number
     * @param int $decimals
     * @return string
     */
    function format_number($number, int $decimals = 0): string
    {
        if ($number === null) {
            $number = 0;
        }

        return number_format($number, $decimals, ',', ' ');
    }
}

if (!function_exists('format_percentage')) {
    /**
     * Formater un pourcentage
     *
     * @param float|int|null $value
     * @param int $decimals
     * @return string
     */
    function format_percentage($value, int $decimals = 2): string
    {
        if ($value === null) {
            $value = 0;
        }

        return number_format($value, $decimals, ',', ' ') . '%';
    }
}

if (!function_exists('status_badge')) {
    /**
     * Générer un badge HTML pour un statut
     *
     * @param string $status
     * @param array $statusConfig
     * @return string
     */
    function status_badge(string $status, array $statusConfig = []): string
    {
        $defaultConfig = [
            'pending' => ['label' => 'En attente', 'class' => 'warning'],
            'partial' => ['label' => 'Partiel', 'class' => 'info'],
            'paid' => ['label' => 'Payé', 'class' => 'success'],
            'overdue' => ['label' => 'En retard', 'class' => 'danger'],
            'cancelled' => ['label' => 'Annulé', 'class' => 'secondary'],
        ];

        $config = array_merge($defaultConfig, $statusConfig);
        
        if (!isset($config[$status])) {
            return '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
        }

        $label = $config[$status]['label'] ?? ucfirst($status);
        $class = $config[$status]['class'] ?? 'secondary';

        return '<span class="badge bg-' . $class . '">' . $label . '</span>';
    }
}