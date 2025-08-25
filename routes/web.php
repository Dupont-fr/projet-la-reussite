<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ApplyController;
use App\Http\Controllers\PayementController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
})->name('index');
Route::get('/menu',function(){
    return view('menu');
})->name('menu');
Route::get('/apply',function(){
    return view('apply');
})->name('apply');
Route::get('/droits', function(){
    return view('droits');

})->name('droits');
Route::get('/order',function(){
    return view('order');
})->name('order');
Route::get('/form',function(){
    return view('form');
})->name('form');
Route::get('/login',function(){
    return view('login');
})->name('login');
Route::get('/payement',function(){
    return view('payement');
})->name('payement');
Route::get('/reserve',function(){
    return view('reserve');
})->name('reserve');
Route::get('/review',function(){
    return view('review');
})->name('review');
Route::post('/order', [CommandeController::class, 'store'])->name('order.store');


Route::post('/apply', [ApplyController::class, 'store'])->name('apply.store');


Route::get('/payement', function () {
    $prix=request('prix');
    return view('payement',compact('prix'));
})->name('payement');

// Pour traiter le paiement (à créer dans le contrôleur)
Route::post('/payement', [PayementController::class, 'store'])->name('payement.store');
Route::get('/confirmation', function () {
    return view('confirmation');
})->name('confirmation');
