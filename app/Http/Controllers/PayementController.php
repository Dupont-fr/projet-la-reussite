<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payement;

class PayementController extends Controller
{
   /* public function store(Request $request)
    {
        $payement=Payement::create($request->all());
        return redirect()->route('confirmation');
    }*/
    public function store(Request $request){
        // Valider les données du formulaire
      /* $request->validate($request, [
            'nom_carte' => 'required|string|max:255',
            'numero_carte' => 'required|string|max:16|min:16',
            'expiration' => 'required|date_format:mm/yy',
            'cvv' => 'required|string|max:3|min:3',
            'commande_id' => 'required|integer|exists:commandes,id', // Assurez-vous que la commande existe
        ],[
            'nom_carte.required' => 'Le nom sur la carte est obligatoire.',
            'numero_carte.required' => 'Le numéro de la carte est obligatoire.',
            'numero_carte.max' => 'Le numéro de la carte doit comporter 16 chiffres.',
            'expiration.required' => 'La date d\'expiration est obligatoire.',
            'cvv.required' => 'Le code CVV est obligatoire.',
            'commande_id.required' => 'L\'ID de la commande est obligatoire.',
            'commande_id.exists' => 'La commande associée n\'existe pas.',
            'numero_carte.min' => 'Le numéro de la carte doit comporter 16 chiffres.',
            'cvv.min' => 'Le code CVV doit comporter 3 chiffres.',
            'cvv.max' => 'Le code CVV doit comporter 3 chiffres.',
        ]);
*/
        // Créer le paiement

     $payement = Payement::create([
            'nom_carte' => $request->nom_carte,
            'numero_carte' => $request->numero_carte,
            'expiration' => $request->expiration,
            'cvv' => $request->cvv,
            'commande_id' => $request->commandeid,
        ]);
//dd('nom_carte','cvv');
        return redirect()->route('confirmation');
    }

}
