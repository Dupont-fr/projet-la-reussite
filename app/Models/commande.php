<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commande extends Model
{
    use HasFactory;
    protected $fillable = [
         'nom', 'telephone', 'commande', 'commande1', 'quantite', 'date_heure', 'adresse', 'commentaire','statut'
   ];

// Relation : une commande peut avoir plusieurs paiements
    public function payements()
    {
        return $this->hasMany(Payement::class);
    }

    // Relation : une commande peut avoir plusieurs réservations (si tu utilises ce lien)
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
