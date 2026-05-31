<?php

use App\Http\Controllers\ProfileController; //on importe les controllers pour pouvoir les utiliser dans les routes, sans ca on ne peut pas ecrire [ProfileController::class, 'edit'] ou [ComposantController::class, 'index'] etc...
use App\Http\Controllers\ComposantController; //on importe les controllers pour pouvoir les utiliser dans les routes, sans ca on ne peut pas ecrire [ProfileController::class, 'edit'] ou [ComposantController::class, 'index'] etc...
use Illuminate\Support\Facades\Route; //on nimporte la classe Route de laravel pour pouvoir l'utiliser dans ce fichier, sans ca on ne peut ecrire Route::get() ou Route::middleware() etc...
use App\Models\User;
use App\Models\Composant;


Route::get('/', function () {
    return view('index');
})->name('accueil'); //on nomme la route accueil pour pouvoir l'utiliser dans les liens et redirections, sans ca on ne peut pas ecrire route('accueil') ou redirect()->route('accueil') etc...

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


//middleware('auth') pour proteger les routes suivantes, on doit etre connecté pour y acceder, sinon on est redirigé vers la page de login
//->group pour regrouper les routes qui ont le meme middleware, ca evite de devoir ecrire middleware('auth') pour chaque route, on peut aussi ajouter d'autres middleware dans le futur si besoin en les ajoutant dans le tableau ['auth', 'autre_middleware'] etc...
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); //on utilise la fonction edit() dans le fichier ProfileController.php pour afficher le formulaire de modification du profil, sans ca on ne peut pas ecrire [ProfileController::class, 'edit'] ou route('profile.edit') etc...
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); //on utilise la fonction update() dans le fichier ProfileController.php pour enregistrer les modifications du profil, sans ca on ne peut pas ecrire [ProfileController::class, 'update'] ou route('profile.update') etc...
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); //on utilise la fonction destroy() dans le fichier ProfileController.php pour supprimer le profil, sans ca on ne peut pas ecrire [ProfileController::class, 'destroy'] ou route('profile.destroy') etc...
});

//pages publiques
Route::get('/about', function () {
    return view('about');
})->name('about');


//pages connectées
Route::middleware('auth')->group(function () {
    //Liste de tous les composants
    //ComposantController::class=utilise le fichier ComposantContoller.php dans le dossier app/Http/Controllers pour trouver la fonction index() qui affiche la liste de tous les composants, sans ca on ne peut pas ecrire [ComposantController::class, 'index'] ou route('composants') etc...
    //'index' = utilise la fonction index() dans le fichier ComposantContoller.php pour afficher la liste de tous les composants, sans ca on ne peut pas ecrire [ComposantController::class, 'index'] ou route('composants') etc...
    Route::get('/composants', [ComposantController::class, 'index'])->name('composants');
     
    //affiche les details d'un composant, on utilise la fonction show() dans le fichier ComposantContoller.php pour afficher les details d'un composant, sans ca on ne peut pas ecrire [ComposantController::class, 'show'] ou route('composant.show', ['id' => $composant->id]) etc...
    Route::get('/composants/{id}', [ComposantController::class, 'show'])->name('Composant.details');

    Route::get('/faq', function () {
        return view('FAQ');
    })->name('FAQ');

    
});

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    //CRUD composants admin
    //resource crée automatiquement toutes les routes
    Route::resource('admin/composants', \App\Http\Controllers\Admin\ComposantController::class);


});


//charge le fichier auth qui contient les routes d'authentification (login, register, logout, etc...) générées par laravel breeze, sans ca on ne peut pas ecrire route('login') ou route('register') etc...
//_DIR_ = le chemin du dossier actuel, ici c'est le dossier routes, donc __DIR__.'/auth.php' = le chemin du fichier auth.php dans le dossier routes, sans ca on ne peut pas ecrire require __DIR__.'/auth.php' ou route('login') etc...
require __DIR__.'/auth.php';
