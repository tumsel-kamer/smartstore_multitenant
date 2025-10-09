<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'log_name',
        'description',
        'event',
        'subject_type',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
        'batch_uuid',
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec le sujet de l'activité
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Relation avec l'utilisateur qui a causé l'activité
     */
    public function causer(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Méthode record() pour compatibilité avec Spatie Activitylog
     * Accepte maintenant les enums et les strings
     */
    /**
     * Méthode record() pour compatibilité avec Spatie Activitylog
     * Accepte maintenant les enums et les strings
     */
    public static function record($description, $subject = null, $event = null, array $properties = [])
    {
        // Convertir l'enum en string si nécessaire
        if ($description instanceof \BackedEnum) {
            $description = $description->value;
        } elseif ($description instanceof \UnitEnum) {
            $description = $description->name;
        }

        // Convertir l'event enum en string si nécessaire
        if ($event instanceof \BackedEnum) {
            $event = $event->value;
        } elseif ($event instanceof \UnitEnum) {
            $event = $event->name;
        }

        // CORRECTION : Ajouter le débogage AVANT l'utilisation de $event
        logger()->debug('Event data before processing', [
            'event_type' => gettype($event),
            'event_value' => $event,
            'is_array' => is_array($event),
            'is_object' => is_object($event),
        ]);

        // CORRECTION : Gérer le cas où $event est un tableau
        if (is_array($event)) {
            logger()->warning('Event is an array, converting to JSON', ['event_array' => $event]);
            $event = json_encode($event, JSON_UNESCAPED_UNICODE);
        }

        $activityData = [
            'log_name' => $subject ? class_basename($subject) : 'default',
            'description' => (string) $description,
            'event' => $event ? (string) $event : null,
            'properties' => $properties,
        ];

        if ($subject) {
            $activityData['subject_type'] = get_class($subject);
            $activityData['subject_id'] = $subject->id;
        }

        if (\Illuminate\Support\Facades\Auth::check()) {
            $activityData['causer_type'] = get_class(\Illuminate\Support\Facades\Auth::user());
            $activityData['causer_id'] = \Illuminate\Support\Facades\Auth::id();
        }

        return static::create($activityData);
    }

    /**
     * Méthode alternative pour enregistrer des activités
     */
    public static function log($description, $subject = null, $event = null, array $properties = [])
    {
        return static::record($description, $subject, $event, $properties);
    }

    /**
     * Scope pour les activités récentes
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope pour un type de sujet spécifique
     */
    public function scopeForSubject($query, $model)
    {
        return $query->where('subject_type', get_class($model))
                    ->where('subject_id', $model->id);
    }

    /**
     * Scope pour un utilisateur spécifique
     */
    public function scopeCausedBy($query, $user)
    {
        return $query->where('causer_type', get_class($user))
                    ->where('causer_id', $user->id);
    }

    /**
     * Scope pour un événement spécifique
     */
    public function scopeForEvent($query, $event)
    {
        return $query->where('event', $event);
    }

    /**
     * Obtenir les propriétés formatées
     */
    public function getFormattedPropertiesAttribute()
    {
        if (empty($this->properties)) {
            return [];
        }

        return collect($this->properties)->map(function ($value, $key) {
            return [
                'key' => $this->formatKey($key),
                'value' => $this->formatValue($value),
                'original_value' => $value,
            ];
        })->toArray();
    }

    /**
     * Formater la clé pour l'affichage
     */
    protected function formatKey($key)
    {
        return str_replace('_', ' ', ucfirst($key));
    }

    /**
     * Formater la valeur pour l'affichage
     */
    protected function formatValue($value)
    {
        if (is_array($value)) {
            // Vérifier si c'est un tableau multidimensionnel
            if ($this->isMultiDimensionalArray($value)) {
                return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            
            // Pour les tableaux simples, les convertir en string lisible
            return implode(', ', array_map(function ($item) {
                if (is_array($item)) {
                    return json_encode($item, JSON_UNESCAPED_UNICODE);
                }
                if (is_object($item)) {
                    return method_exists($item, '__toString') 
                        ? $item->__toString() 
                        : get_class($item);
                }
                if (is_bool($item)) {
                    return $item ? 'true' : 'false';
                }
                if (is_null($item)) {
                    return 'null';
                }
                return (string) $item;
            }, $value));
        }

        if (is_bool($value)) {
            return $value ? 'Oui' : 'Non';
        }

        if (is_null($value)) {
            return 'N/A';
        }

        if (is_object($value)) {
            return method_exists($value, '__toString') 
                ? $value->__toString() 
                : get_class($value);
        }

        return (string) $value;
    }

    /**
     * Vérifier si un tableau est multidimensionnel
     */
    protected function isMultiDimensionalArray($array): bool
    {
        if (!is_array($array)) {
            return false;
        }

        foreach ($array as $value) {
            if (is_array($value)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifier si l'activité a des propriétés
     */
    public function hasProperties(): bool
    {
        return !empty($this->properties) && count($this->properties) > 0;
    }

    /**
     * Obtenir l'icône selon le type d'événement
     */
    public function getIconAttribute(): string
    {
        return match($this->event) {
            'created' => '➕',
            'updated' => '✏️',
            'deleted' => '🗑️',
            'restored' => '↩️',
            'sold' => '💰',
            'purchased' => '🛒',
            'logged_in' => '🔐',
            'logged_out' => '🚪',
            default => '📝',
        };
    }

    /**
     * Obtenir la couleur selon le type d'événement
     */
    public function getColorAttribute(): string
    {
        return match($this->event) {
            'created' => 'success',
            'updated' => 'warning',
            'deleted' => 'danger',
            'restored' => 'info',
            'sold' => 'success',
            'purchased' => 'primary',
            default => 'secondary',
        };
    }
}