<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // 1. Import the trait

class User extends Authenticatable 
{
    use HasFactory, Notifiable, HasRoles; // 2. Use the trait

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Accessor pour l'URL de la photo de profil avec cache-busting
     */
    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo_path) {
            // Utiliser updated_at pour éviter le cache
            $timestamp = $this->updated_at ? $this->updated_at->timestamp : time();
            return asset('storage/' . $this->profile_photo_path) . '?t=' . $timestamp;
        }
        
        return asset('images/default-avatar.png');
    }
    
    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
