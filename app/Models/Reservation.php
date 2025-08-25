<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    protected $fillable = [
       'nom',
       'telephone',
       'commande',
       'date_heure',
       'table',
       'personne',
       'raison',
       'theme',
       'commentaire'
       ];



    public function commande()
    {
        return $this->belongsTo(commande::class);
    }

}
