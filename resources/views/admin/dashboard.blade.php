<!DOCTYPE html>
<html>
<head>
    <title>Panel Admin</title>
</head>
<body>
    <h1>Bienvenue {{ auth()->user()->prenom }} !</h1>
    <p>Tu es connecté en tant qu'administrateur.</p>

    {{-- Liens rapides --}}
    <a href="{{ route('composants') }}">Voir le site</a>
</body>
</html>