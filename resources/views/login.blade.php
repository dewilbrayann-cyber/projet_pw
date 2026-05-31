<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="inscript.css">
    <title>LOGIN</title>
</head>
<body>
    <form action="" method="POST">
        <h1>Se connecter</h1>
        <p>Pas encore de compte ? <a href="inscription">S'inscrire</a></p>
        <br>

        <label for="adresse">Adresse email</label>
        <br>
        <div>
        <img src="IMAGES\mes.png" alt="logo" >
        <input type="email" name="Email" id="Email" placeholder="Entez votre email" required>
        </div>
        <br>

        <label for="passe">Mot de passe</label>
        <br>
        <div>
        <input type="password" name="passe" id="passe" placeholder="Entrez votre mot de passe" required>
        </div>
        <br>
        <br>
        
        <input type="submit" name="submit" value="Se connecter">
    </form>
    
</body>
</html>