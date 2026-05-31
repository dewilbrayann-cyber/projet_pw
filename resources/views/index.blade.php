<html>
	<head>
		<title>Home</title>
		<meta charset = "UTF-8">
		<meta name="description" content="A site about electronics, I guess?">
		<link rel="stylesheet" href="index.css">
	</head>
	<body>
		<img src = "dshardwarer.png" height=60px width="150px" id = "logo">

        <!--------------------------------------------------LA NAVBAR------------------------------------------------------------>
        <div class = "navbar">
            <a href = "{{ route('accueil') }}" style="border-bottom: 3px solid rgb(58, 58, 255); color:rgb(97, 97, 243)">Accueil</a>
            <a href = "{{ route('composants') }}">Produits</a>
            <a href = "{{ route('FAQ') }}">FAQ</a>
            <a href = "{{ route('about') }}">About Us</a>
            <div id = "navline">&VerticalSeparator;</div>               <!--C'est la ligne dans la nav-->
			<img src = "controller.png" width="40px" height="40px" id = "quizpic">
            <div id="quiztext">Quiz</div>
			<img src = "profile.png" width="40px" height="40px" id = "profilepic">
			@auth
            <a href="{{ route('profile.edit') }}" id="profiletext">Profil</a>
			 <form method="POST" action="{{ route('logout') }}">
				@csrf
				<button type="submit" class="logoutbtn">Se déconnecter</button>
			</form>
			@else
			<a href="{{ route('login') }}" id="logoutbtn">Se connecter</a>
			<a href="{{ route('register') }}" id="logoutbtn">S'inscrire</a>
            @endauth
        </div>
        <hr class = "line">   <!--Cette ligne délimite la nav du corps-->

		<div id = "over">
			<video autoplay muted loop id = "bgvid">
				<source src="bgvid.webm" type="video/mp4">
			</video>
		</div>
		<br>
		<div class = "sec1">
			<!-- <img id = "bg" src = "bg.png" width="400" height="500"> -->
			<div class ="innersec1">
				<img src = "dshardwarer.png" width="550" height="210">
				<p>Your only limit is your imagination.</p>
			</div>
			<div class = "innersec2">
				<p><span style="font-size:50px;"><b>Montez le PC de vos rêves grâce à notre sélection.</b></span><br> Le guide ultime pour dédié aux composants électroniques et hardware PC, utile aux professionnels, et accessible aux étudiants comme aux passionnés de tech. Explorez notre sélection de processeurs, RAM, disques et périphériques récents.</p>
				<div class = "iconscomp">
					<img src="cpu.png" alt= "cpu" width="80" height="80">
					<img src="sdd.png" alt="ssd pic" width="80" height="80">
					<img src="gpu.png" alt="gpu pic" width="80" height="80">
					<img src="ram.png" alt="ram pic" width="80" height="80">
					<img src="fan.png" alt="fan pic" width="80" height="80">
					<img src="motherboard.png" alt="mbord pic" width="80" height="80">
					<img src="battery.png" alt="battery pic" width="80" height="80">
				</div>
				<br>
				<a href="{{ route('register') }}" id = "buttonlog">Se connecter</a>
			</div>
			
		</div>
		<div class = "sec2">
				<div class = "box one">
					<div  class= "boxname" ><b>CPUs</b></div>
					<img src = "cpus.png" width="230" height="170">
					<p>L'unité de traitement, chargé d'exécuter des instructions et gérer des processus système.</p>
					<div  class= "boxname" ><b>GPUs</b></div>
					<img src = "gpus.png" width="230" height="210">
					<p>Unité de traitement graphique, spécialisée dans le rendu d'images et de vidéos, utilisée pour les jeux et les applications graphiques.</p>
				</div>
				<div class = "box two">
					<div  class= "boxname" ><b>HDD</b></div>
					<img src = "hdd.png" width="190" height="180">
					<p>Un disque dur traditionnel utilisé pour stocker des données de manière permanente, même sans alimentation.</p>
					<div  class= "boxname" ><b>SSD</b></div>
					<img src = "ssds.png" width="230" height="170">
					<p>Un disque à état solide, plus rapide que les HDD, utilisé pour stocker des données de manière permanente.</p>
				</div>
				<div class = "box three">
					<div  class= "boxname" ><b>RAM</b></div>
					<img src = "viper.webp" width="230" height="170">
					<p>La mémoire vive, utilisée pour stocker temporairement les données et les instructions en cours d'exécution.</p>
					<div  class= "boxname" ><b>Motherboard</b></div>
					<img src = "mboard.png" width="230" height="170">
					<p>L'élément responsable de la connectique et des échanges d'électricité entre composants.</p>
				</div>
		</div>
		<br>
		<div>
			<hr class = "line2">
			<div class = "section3">
				<h1>Brands</h1>
				<br>
				<br>
				<div class = "nvidia">
					<a href = "https://www.nvidia.com/en-us/drivers/"><img src = "nvidiapic.png" width="400" height="269"></a>
					<p>Initialement concentrée sur les GPU destinés aux jeux vidéo, Nvidia a élargi leur utilisation à d’autres marchés, notamment l’intelligence artificielle (IA), la visualisation professionnelle et le calcul intensif. Les gammes de produits de l’entreprise incluent les GPU GeForce pour le jeu et les charges créatives, ainsi que des GPU professionnels pour l’informatique en périphérie, la recherche scientifique et les applications industrielles. Au premier trimestre 2025, Nvidia détenait une part de 92% du marché des GPU discrets pour ordinateurs de bureau et portables.</p>
				</div>
				<br>
				<br>
				<div class = "intel">
					<a href = "https://www.intel.com/content/www/us/en/homepage.html"><img src = "intel.png" width="400" height="194"></a>
					<p>Intel fournit des microprocesseurs à la majorité des fabricants de systèmes informatiques et est l’un des développeurs de la série d’instructions x86 que l’on retrouve dans la plupart des ordinateurs personnels (PC). L’entreprise fabrique également des chipsets, des contrôleurs d’interface réseau, de la mémoire flash, des processeurs graphiques (GPU) et d’autres dispositifs liés aux communications et à l’informatique. Intel occupe une position forte sur le marché des PC généralistes et de jeu grâce à sa gamme de processeurs Intel Core.</p>
				</div>
				<br>
				<br>
				<div class = "amd">
					<a href = "https://www.amd.com/en.html"><img src = "amd.png" width="400" height="220"></a>
					<p>Les principaux produits d'AMD incluent des microprocesseurs, des processeurs intégrés, et des processeurs graphiques pour les serveurs, les postes de travail, les PC et les applications de systèmes intégrés, ainsi que des chipsets pour les cartes mères. L'entreprise s'est également étendue vers de nouveaux marchés, tels que les centres de données, le jeu et l'informatique à haute performance. Les processeurs AMD sont utilisés dans une large gamme de dispositifs informatiques, y compris les PC, les serveurs, les ordinateurs portables et les consoles de jeu.  </p>
				</div>
				<br>
				<br>
				<div class = "samsung">
					<a href = "https://www.samsung.com"><img src = "samsung.png" width="400" height="150"></a>
					<p>Samsung Electronics est une importante multinationale sud-coréenne et un leader mondial de la technologie, spécialisée dans l’électronique grand public, les semi-conducteurs et les télécommunications. Fondée en 1969 (sous le nom de Samsung Electronics), elle est reconnue pour ses smartphones Galaxy, ses téléviseurs haut de gamme et ses puces mémoire. L’entreprise opère à travers les divisions Device eXperience (DX) et Device Solutions (DS) afin de stimuler l’innovation.</p>
				</div>
				<br>
				<br>
    
			</div>
		</div>
		 @include('footer')
	</body>
</html>
	</body>
</html>