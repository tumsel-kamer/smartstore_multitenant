<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleResourcePermission extends Model
{
    use HasFactory;

    protected $table = 'role_resource_permissions';

    protected $fillable = [
        'role_name',
        'resource',
        'actions',
    ];

    protected $casts = [
        'actions' => 'array',
    ];
}