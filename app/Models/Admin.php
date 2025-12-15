<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'email',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Note: Password mutator was removed to prevent double hashing.
     * Use Hash::make() when creating/updating admin passwords in seeders/controllers.
     */
}
