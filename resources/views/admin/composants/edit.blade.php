<!DOCTYPE html>
<html>
<head>
    <title>Admin - Modifier un composant</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>
    <h1>Modifier : {{ $composant->nom }}</h1>

    {{-- Lien retour --}}
    <a href="{{ route('composants.index') }}">← Retour à la liste</a>

    {{-- Formulaire de modification --}}
    <form method="POST" action="{{ route('composants.update', $composant->id) }}">
        @csrf
        @method('PUT')

        {{-- Clé unique --}}
        <label>Clé unique :</label>
        <input type="text" name="cle" value="{{ $composant->cle }}" required><br>

        {{-- Nom --}}
        <label>Nom :</label>
        <input type="text" name="nom" value="{{ $composant->nom }}" required><br>

        {{-- Marque --}}
        <label>Marque :</label>
        <input type="text" name="marque" value="{{ $composant->marque }}" required><br>

        {{-- Catégorie --}}
        <label>Catégorie :</label>
        <select name="categorie">
            @foreach($categories as $cat)
                <option value="{{ $cat->Intitule }}"
                    {{ $composant->categorie == $cat->Intitule ? 'selected' : '' }}>
                    {{ $cat->Intitule }}
                </option>
            @endforeach
        </select><br>

        {{-- Fabricant --}}
        <label>Fabricant :</label>
        <select name="fabricants_id">
            @foreach($fabricants as $fab)
                <option value="{{ $fab->id }}"
                    {{ $composant->fabricants_id == $fab->id ? 'selected' : '' }}>
                    {{ $fab->nom }}
                </option>
            @endforeach
        </select><br>

        {{-- Image --}}
        <label>Image :</label>
        <input type="text" name="image" value="{{ $composant->image }}"><br>

        {{-- URL Fabricant --}}
        <label>URL Fabricant :</label>
        <input type="text" name="url_fabricant" value="{{ $composant->url_fabricant }}"><br>

        {{-- Specs --}}
        <label>Specs :</label>
       
         <textarea name="specs" rows="5">@if(is_array($composant->specs)){{ implode("\n", $composant->specs) }}@else{{ $composant->specs }}@endif</textarea>
        {{-- Bouton soumettre --}}
        <button type="submit">Modifier</button>
    </form>
</body>
</html>