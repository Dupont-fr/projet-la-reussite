<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;
     protected $fillable = [
        'nom', 'prenom', 'age', 'date', 'ville', 'adresse', 'email', 'password',
        'departement', 'experience', 'travail', 'description'
    ];
}
