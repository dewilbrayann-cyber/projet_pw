<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Http\Controllers\ComposantController;


//Route pour recuperer un composant sa clé
//Appelée auand on clique sur "voir détails"
Route::get('/products/{cle}', [ComposantController::class, 'getByKey']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
