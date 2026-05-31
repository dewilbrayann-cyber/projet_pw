<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Composant;
use App\Models\Categorie;
use App\Models\Fabricant;
use Illuminate\Http\Request;

class ComposantController extends Controller
{
    // Affiche la liste des composants
    public function index()
    {
        $composants = Composant::all();
        return view('admin.composants.index', compact('composants'));
    }

    // Affiche le formulaire d'ajout
    public function create()
    {
        $categories = Categorie::all();
        $fabricants = Fabricant::all();
        return view('admin.composants.create', compact('categories', 'fabricants'));
    }

    // Sauvegarde le nouveau composant
   // public function store(Request $request)
   // {
    //    Composant::create($request->all());
      //  return redirect()->route('composants.index');
    //}
public function store(\Illuminate\Http\Request $request)
{
    // 1. On récupère toutes les données du formulaire corrigé
    $data = $request->all();

    // 2. On attribue la valeur exacte ('cpu' ou 'gpu') attendue par tes boucles @foreach de la vue
    if ($request->categories_id == 1) { 
        $data['categorie'] = 'cpu';
    } elseif ($request->categories_id == 2) { 
        $data['categorie'] = 'gpu';
    } else {
        // Sécurité si tu ajoutes d'autres catégories plus tard
        $categoriePrevue = \App\Models\Categorie::find($request->categories_id);
        $data['categorie'] = $categoriePrevue ? strtolower($categoriePrevue->Intitule) : 'inconnu';
    }

    // 3. On crée le composant de manière standard
    \App\Models\Composant::create($data);

    return redirect()->route('composants.index');
}

    // Affiche le formulaire de modification
    public function edit($id)
    {
        $composant = Composant::findOrFail($id);
        $categories = Categorie::all();
        $fabricants = Fabricant::all();
        return view('admin.composants.edit', compact('composant', 'categories', 'fabricants'));
    }

    // Sauvegarde les modifications
    public function update(Request $request, $id)
    {
        $composant = Composant::findOrFail($id);
        $data = $request->all();
        if (is_array($request->specs)){
            $data['specs'] = json_encode($request->specs);
        }

        $composant->update($data);
        return redirect()->route('composants.index');
    }

    // Supprime un composant
    public function destroy($id)
    {
        Composant::findOrFail($id)->delete();
        return redirect()->route('composants.index');
    }
}