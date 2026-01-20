<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'prenom',
        'nom',
        'fonction',
        'entreprise',
        'email',
        'message',
        'traite',
        'notes',
    ];

    protected $casts = [
        'traite' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}

