<!DOCTYPE html>
<html>
<head>
    <title>Admin - Composants</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>
    <h1>Gestion des composants</h1>

    {{-- Lien pour ajouter un composant --}}
    <a href="{{ route('composants.create') }}">Ajouter un composant</a>

    {{-- Tableau de tous les composants --}}
    <table>
    <tr>
        <th>Image</th>
        <th>Nom</th>
        <th>Marque</th>
        <th>Catégorie</th>
        <th>Fabricant</th>
        <th>URL Fabricant</th>
        <th>Actions</th>
    </tr>

    @foreach($composants as $composant)
    <tr>
        {{-- Image --}}
        <td>
            <img src="/{{ $composant->image }}" 
                 width="60px" height="60px">
        </td>

        {{-- Nom --}}
        <td>{{ $composant->nom }}</td>

        {{-- Marque --}}
        <td>{{ $composant->marque }}</td>

        {{-- Catégorie --}}
        <td>{{ $composant->categorie }}</td>

        {{-- Fabricant --}}
        <td>{{ $composant->fabricant ? $composant->fabricant->nom : 'N/A' }}</td>

        {{-- URL Fabricant --}}
        <td>
            <a href="{{ $composant->url_fabricant }}" target="_blank">
                Voir site
            </a>
        </td>

        {{-- Actions --}}
        <td>
            {{-- Bouton modifier --}}
            <a href="{{ route('composants.edit', $composant->id) }}" 
               class="btn-modifier">Modifier</a>

            {{-- Formulaire supprimer --}}
            <form method="POST" 
                  action="{{ route('composants.destroy', $composant->id) }}"
                  style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="btn-supprimer"
                        onclick="return confirm('Supprimer ce composant ?')">
                    Supprimer
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
    </table>
</body>
</html>