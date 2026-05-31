{{-- Ce fichier utilise le layout de Breeze (navbar + style) --}}
<x-app-layout>

    {{-- Le titre en haut de la page --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Bloc de bienvenue --}}
            {{-- Auth::user() = récupère l'utilisateur connecté --}}
            {{-- Auth::user()->prenom = récupère son prénom --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h1 class="text-2xl font-bold">
                        Bienvenue {{ Auth::user()->prenom }} {{ Auth::user()->nom }} ! 
                    </h1>

                    {{-- On affiche le niveau seulement s'il est renseigné --}}
                    @if(Auth::user()->niveau)
                        <p class="mt-2 text-gray-600">
                            Niveau : {{ Auth::user()->niveau }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- Bloc des liens rapides --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-bold mb-4">Accès rapide</h2>
                    
                    {{-- Conteneur des boutons --}}
                    <div style="display:flex; gap:20px; flex-wrap:wrap;">
                        
                        {{-- Lien vers la page composants --}}
                        <a href="{{ route('composants') }}" 
                           style="background:#27243a; color:white; padding:15px 25px; border-radius:8px; text-decoration:none;">
                             Voir les composants
                        </a>

                        {{-- Lien vers la FAQ --}}
                        <a href="{{ route('FAQ') }}"
                           style="background:#27243a; color:white; padding:15px 25px; border-radius:8px; text-decoration:none;">
                            FAQ
                        </a>

                        {{-- Lien vers le profil --}}
                        <a href="{{ route('profile.edit') }}"
                           style="background:#27243a; color:white; padding:15px 25px; border-radius:8px; text-decoration:none;">
                             Mon profil
                        </a>

                        {{-- Lien vers le Gestionaires decomposants --}}
                        <a href="{{ route('composants.index') }}"
                           style="background:#27243a; color:white; padding:15px 25px; border-radius:8px; text-decoration:none;">
                             Gestionares
                        </a>

                    </div>
                </div>
            </div>

        </div>
    </div>
    
</x-app-layout>

 @include('footer')