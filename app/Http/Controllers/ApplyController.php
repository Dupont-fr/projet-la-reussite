<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application; // Assurez-vous que le modèle Application est correctement importé

class ApplyController extends Controller
{

 // ou Postulation selon ton modèle


public function store(Request $request)
{
  $validated=$request->validate([
  'nom'=> 'required|string|max:255',
  'prenom'=> 'required|string|max:255',
  'age'=> 'required|integer|min:18|max:100',
  'date'=> 'required|date',
  'ville'=> 'required|string|max:255',
  'adresse'=> 'required|string|max:255',
  'email'=>'required|email|max:255|unique:applications,email',
  'password'=> 'required|string|min:8|confirmed',
  'departement'=> 'required|string|max:255',
  'experience'=> 'nullable|string|max:1000',
  'travail'=> 'nullable|string|max:1000',
  'description'=> 'nullable|string|max:2000'
    ]);

    Application::create($request->all());
    return redirect()->route('confirmation')->with('success', 'Votre candidature a été soumise avec succès !');
}
}
