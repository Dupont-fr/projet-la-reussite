<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request){
         $commande_str = $request->commande; // ex: "pizza:2,shawarma:1,vin et whisky:1"
        $items = explode(',', $commande_str);
        $prix_produits=[
           'poulet'=>1000,
           'shawarma'=>1000,
           'gateau'=>5000,
           'okok'=>1000,
           'couscous legume'=>1000,
           'koki'=>1000,
           'riz saute'=>1000,
           'eru'=>1000,
           'poulet dg'=>1000,
           'riz sauce tomate'=>1000,
           'sauce d\'arachide'=>1000,
           'ndole'=>1000,
           'spaghetti'=>    1000,
           'beignet haricot'=>500,
           'tareau'=>1000,
           'mets de pistache'=>1000,
           'kwacoco bible'=>1000,
           'cup cakes'=>200,
           'pilie'=>150,
           'rolles'=>150,
           'oeufs ecossais'=>300,
           'creme glasse'=>600,
           'jus de pomme'=>500,
           'jus d\'orange'=>500,
           'bierre'=>850,
           'vin et whisky'=>10000,
           'autre jus'=>500

        ];
         $prix_total = 0;
         $quantites= [];
        foreach ($items as $item) {
            if (strpos($item, ':') !== false) {
            [$produit, $quantite] = explode(':', $item);
            $produit = trim($produit);
            $quantite = (int) trim($quantite);
            if (!isset($prix_produits[$produit])) continue; // ignore produit inconnu
            $prix_unitaire = $prix_produits[$produit];
            $prix_total += $prix_unitaire * $quantite;
            $quantites[$produit] = ($quantites[$produit] ?? 0) + $quantite;
           }

        }
        $validated = $request->Validate([
       'nom' => 'required|string|max:255',
        'telephone' => 'required|string|max:15|min:10',
        'commande' => 'nullable|string|max:255',
        'date_heure' => 'nullable|date',
        'table' => 'nullable|integer|min:1|max:50',
        'personne' => 'nullable|integer|min:1|max:6',
        'raison' => 'nullable|string|max:255',
        'theme' => 'nullable|string|max:255',
        'commentaire' => 'nullable|string|max:1000',

        ]);

        // Enregistrement de la réservation
        App\Models\Reservation::create($validated);
        return redirect()->route('payement',['prix'=>$prix_total]);
    }

}
