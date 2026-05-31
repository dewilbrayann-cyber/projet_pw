<!DOCTYPE html>
<html>
<head>
    <title>Admin - Ajouter un composant</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>
    <h1>Ajouter un composant</h1>

    {{-- Lien retour --}}
    <a href="{{ route('composants.index') }}">← Retour à la liste</a>

    {{-- Formulaire d'ajout --}}
    <form method="POST" action="{{ route('composants.store') }}">
        @csrf

        {{-- Clé unique --}}
        <label>Clé unique :</label>
        <input type="text" name="cle" required><br>

        {{-- Nom --}}
        <label>Nom :</label>
        <input type="text" name="nom" required><br>

        {{-- Marque --}}
        <label>Marque :</label>
        <input type="text" name="marque" required><br>

        {{-- Catégorie --}}
        <label>Catégorie :</label>
        <select name="categories_id">
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->Intitule }}</option>
            @endforeach
        </select><br>

        {{-- Fabricant --}}
        <label>Fabricant :</label>
        <select name="fabricants_id">
            @foreach($fabricants as $fab)
                <option value="{{ $fab->id }}">{{ $fab->nom }}</option>
            @endforeach
        </select><br>

        {{-- Image --}}
        <label>Image :</label>
        <input type="text" name="image"><br>

        {{-- URL Fabricant --}}
        <label>URL Fabricant :</label>
        <input type="text" name="url_fabricant"><br>

        {{-- Specs --}}
        <label>Specs (une par ligne) :</label>
        <textarea name="specs" rows="5"></textarea><br>

        {{-- Bouton soumettre --}}
        <button type="submit">Ajouter</button>
    </form>
</body>
</html>