<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A propos de nous</title>
    <link rel="stylesheet" href="about.css">
</head>
<body>
    <img src = "dshardwarer.png" height=60px width="150px" id = "logo">

        <!--------------------------------------------------LA NAVBAR------------------------------------------------------------>
        <div class = "navbar">
            <a href = "{{ route('accueil') }}">Accueil</a>
            <a href = "{{ route('composants') }}">Produits</a>
            <a href = "{{ route('FAQ') }}">FAQ</a>
            <a href = "{{ route('about') }}" style="border-bottom: 3px solid rgb(58, 58, 255); color:rgb(97, 97, 243)">About Us</a>
            <div id = "navline">&VerticalSeparator;</div>               <!--C'est la ligne dans la nav-->
            <img src = "controller.png" width="40px" height="40px" id = "quizpic">
            <div id="quiztext">Quiz</div>
            <img src = "profile.png" width="40px" height="40px" id = "profilepic">
            <a href="{{ route('profile.edit') }}" id="profiletext">Profil</a>
        </div>

         
        <hr class = "line">   <!--Cette ligne délimite la nav du corps-->

    <br>

    <header id = "headerlog">
        <img src = "dshardwarer2.png" height="200px" width="500px" id = "biglogo">
    </header>

    <div id = "aboutbody">
        <section class = "sec1">
        <h2> L'ENTREPRISE</h2>
        <P>DSCHANG'S HARDWARE (DSH) est un projet didactique de découverte presentant une variété de composants électroniques dans le but d'édiffier la communaute "éducative , les passssionnes de la nouvelle technologie ,les maintenanciers sur la struccture des dffrents composants. </P>
        <h3>Nos services.</h3>
        <ul>
            <li>Presentation de composants populaires </li>
            <li>Details sur chaque composant</li>
            <li>Informations sur les fabriquant des divers composants</li>
            <li>Une foire aux questions exhaustive</li>
            <li>Des tests de connaissances (QUIZ)</li>
        </ul>
        <p>DSH contribue a l'apprentissage des utilisateurs en considérant l'avancement effreiné de la tech. De surcroît, le site aide les maintenancier a mieux comprendre la composition architecturale des equipements, offrant une visibilite à des éventuelles startup locales désireuses de se lancer dans le business de la tech, etc...</p>
      </section>

      <section class = "sec1"> 
            <h2> (BREVE) HISTOIRE </h2>
            <p>Le projet a vue le jour en 2026 dans le cardre d'un travail universitaire.</p>
            <h2>MISSION ET OBJECTIFS</h2>
            <h3>Mission</h3>
            <ul>
                <li>Ediffier les utilisateurs</li>
                <li>Apporter de la visibilité aux boutiques locales</li>
                <li>Accompagner les maintenanciers dans leurs differentes formations</li>
                <li>Innover en créant le premier site local de composants électroniques</li>
            </ul>
            <h3>Objectifs</h3>
            <ul>
                <li>Elargir les horizons de la technologie</li>
                <li>Faire la prospection des composants sur le marché</li>
                <li>Ediffier la communaute</li>
            </ul>
       </section>
      
        
        <section class = "sec1">
        <h2>IV: PRESENTATION DE L'EQUIPE</h2>
        <p>L'équipe de developpement est constitué de quartre membres:</p><br>
        <table border style="border-collapse: collapse;">
            <tr>
                <th>Nom</th>
                <th>prénom</th>
            </tr>
            <tr>
                <td>TSASSE</td>
                <td>IVANA</td>
            </tr>
            <tr>
                <td>NGWE</td>
                <td>LOIC</td>
            </tr>
            <tr>
                <td>MAGHEU</td>
                <td>MAELLE</td>
            </tr>
            <tr>
                <td>NGALEU</td>
                <td>DEWIL</td>
        
            </tr>
        </table>
        </section><br>

        <section class = "sec1">
        <h3>V: POINTS FORTS</h3>
        <ul>
            <li>Simplicité</li>
            <li>Innovation</li>
            <li>Securité</li>
            <li>Rapidité</li>
        </ul>
        </section>
    </div>

    
       
          @include('footer')
       
        
</body>
</html>
