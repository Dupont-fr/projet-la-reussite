<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\commande;

class commandeController extends Controller
{
     public function store(Request $request){
        $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:12|min:9',
            'commande' => 'required|string|max:255',
            'commande1' => 'nullable|string|max:255',
            'date_heure' => 'required|date',
            'adresse' => 'required|string|max:255',
            'commentaire' => 'nullable|string|max:500',
          ],[
            'nom.required' => 'Le nom est obligatoire.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'commande.required' => 'La commande principale est obligatoire.',
            'date_heure.required' => 'La date et l\'heure sont obligatoires.',
            'adresse.required' => 'L\'adresse de livraison est obligatoire.',
            'commentaire.max' => 'Le commentaire ne peut pas dépasser 500 caractères.',
            'telephone.max' => 'Le numéro de téléphone ne peut pas dépasser 12 caractères.',
            'telephone.min' => 'Le numéro de téléphone doit comporter au moins 9 caractères.',
        ]);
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
        $commande_str = $request->commande1; // ex: "pizza:2,shawarma:1,vin et whisky:1"
        $items = explode(',', $commande_str);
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
           /* $produit = $request->commande;
            $quantite = $request->quantite;
            $prix_unitaire = $prix_produits[$produit] ?? 0;
            $prix_total = $prix_unitaire * $quantite;
          */
           $commande = commande::create([

            'nom' => $request->nom,
            'telephone' => $request->telephone,
            'commande' => $request->commande,
            'commande1' => $request->commande1,
            'quantite' => json_encode($quantites),
            'date_heure' => $request->date_heure,
            'adresse' => $request->adresse,
            'commentaire' => $request->commentaire,
            'prix'=> $prix_total,
           ]);

         return redirect()->route('payement',['prix'=>$prix_total]);
      }
}
