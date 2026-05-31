<?php

namespace App\Http\Controllers;


//On importe le model Composant pour pouvoir l'utiliser dans ce controller, sans ca on ne peut pas ecrire Composant::all() ou Composant::find($id) etc...
//On importe la classe Request de laravel pour pouvoir l'utiliser dans les fonctions de ce controller, sans ca on ne peut pas ecrire Request $request dans les fonctions etc...
use App\Models\Composant;
use Illuminate\Http\Request;

class ComposantController extends Controller
{
    //Fonction index()
    //On lappelle quand quelqu'un va sur la page /composants, elle affiche la liste de tous les composants
    public function index(){

        //On va chercher Tous les composants dans la base de données en utilisant le model Composant, et on les stocke dans la variable $composants, sans ca on ne peut pas ecrire $composants = Composant::all() ou $composants = Composant::where('type', 'resistor')->get() etc...
        $composants = Composant::all();
        //On retourne la vue 'composants' en lui passant la variable $composants
        return view('products', compact('composants'));
    }

    public function show($id){
        //On cherche un composant par son id
        //Si l'id nexite pas on affiche une erreur
        $composant = Composant::findorFail($id);
        //On retourne la vue 'composant_details' en lui passant la variable $composant
        return view('products', compact('composant'));
    }

    public function getByKey($cle){

    //cherche le composant par sa clé unique
    //et retourne les données en JSON pour le javaScript
    $composant = Composant::where('cle', $cle)->firstOrFail();

    //convertit specs de string JSON en vrai tableau
   // $composant->specs = json_decode( $composant->specs);

    //Retourne en JSON pour le javascript
    return response()->json($composant);

    }
}
