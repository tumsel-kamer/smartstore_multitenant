<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuoteRequest extends StoreQuoteRequest
{
    // Hérite de toutes les règles de StoreQuoteRequest
    // Peut être étendu si des règles spécifiques sont nécessaires pour la mise à jour
}