<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="inscription.css">
    <title>Registration</title>
</head>
<body> 
    <form action="" method="POST">
        <h1>Créer un compte</h1>
        <p>Déja inscrit ? <a href="login">Se connecter</a></p>
        <br>

        <label for="Nom">Nom</label>
        <br>
        <div>
        <img src="IMAGES\pers.png" alt="logo" >
        <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" required>
        </div> 

        <br>
        <br>

        <label for="Prenom">Prénom</label>
        <br>
        <div>
        <img src="IMAGES\pers.png" alt="logo" >
        <input type="text" name="prenom" id="prenom" placeholder="Entrez votre prénom"required>
        </div>
        <br>
        <br>

        <label for="Email">Adresse email</label>
        <br>
        <div>
        <img src="IMAGES\mes.png" alt="logo" >
        <input type="email" name="Email" id="Email" placeholder="Entrez votre Email" required>
        </div>

        <br>
        <br>

        <label for="">Niveau scolaire</label>
        <br>
        <select name="niveau" id="niveau">
            <option value="">Licence 1</option>
            <option value="">Licence 2</option>
            <option value="">Licence 3</option>
            <option value="">Master 1</option>
            <option value="">Master 2</option>
        </select>

        <br>
        <br>

        <label for="passe">Mot de passe</label>
        <br>
        <div>
        <input type="password" name="passe" id="passe"placeholder="Entrez votre mot de passe" required>
        </div>

        <br>
        <br>
        <br>
        
        <input type="submit"name="submit" value="Créer mon compte">
    </form>

    
</body>
</html>