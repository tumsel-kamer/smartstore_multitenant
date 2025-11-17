<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class StoreScope implements Scope
{
    /**
     * Appliquer le scope à une requête Eloquent.
     */
    public function apply(Builder $builder, Model $model)
    {
        $user = Auth::user();

        // Si l'utilisateur est connecté et n'a pas la permission de "voir-tous-magasins"
        if ($user && !$user->can('voir-tous-magasins') && $user->store_id) {
            $builder->where($model->getTable() . '.store_id', $user->store_id);
        }
    }

    /**
     * Supprimer le scope global de la requête.
     */
    public function remove(Builder $builder, Model $model)
    {
        $query = $builder->getQuery();
        
        // Retirer toutes les clauses WHERE qui concernent store_id
        $column = $model->getTable() . '.store_id';
        
        $query->wheres = collect($query->wheres)->reject(function ($where) use ($column) {
            return isset($where['column']) && $where['column'] === $column;
        })->values()->all();
        
        // Reconstruire les bindings
        $query->bindings['where'] = collect($query->bindings['where'])
            ->values()
            ->all();
    }
}