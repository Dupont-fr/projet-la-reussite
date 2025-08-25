<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payement extends Model
{
    use HasFactory;
      protected $fillable = [
        'nom_carte', 'numero_carte', 'expiration', 'cvv', 'commande_id'

    ];
      public function commande()
    {
        return $this->belongsTo(Commande::class);
    }
}
