<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Frequently asked questions</title>
        <link rel="stylesheet" href="FAQ.css">
    </head>
    <body>
        <img src="dshardwarer.png" height="60px" width="150px" id="logo" />

        <!--------------------------------------------------LA NAVBAR------------------------------------------------------------>
        
         <div class = "navbar">
            <a href = "{{ route('accueil') }}">Accueil</a>
            <a href = "{{ route('composants') }}" >Produits</a>
            <a href = "{{ route('FAQ') }}" style="border-bottom: 3px solid rgb(58, 58, 255); color:rgb(97, 97, 243)">FAQ</a>
            <a href = "{{ route('about') }}">About Us</a>
            <div id = "navline">&VerticalSeparator;</div>               <!--C'est la ligne dans la nav-->
            <img src = "controller.png" width="50px" height="50px" id = "quizpic">
            <div id="quiztext">Quiz</div>
            <a href="{{ route('profile.edit') }}" id="profiletext">Profil</a>
        </div>


        <hr class="line" />
        <!--Cette ligne délimite la nav du corps-->

        <div class="ctn">
            <div class="titre">
                <h1>Consultez la Foire aux questions!</h1>
            </div>
            <main class="image">
                <div class="faq-img">
                    <img
                        src="FAQ4.png"
                        alt=""
                        id="image-img"
                        height="400"
                        width="400"
                    />
                </div>
                <div class="ctn-acc">
                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Qu'est-ce que les "cœurs" d'un processeur ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up">
                                    <img src="arrow-up-s-line.png" alt="" />
                                </span>
                                <span class="down">
                                    <img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Un cœur est une unité de calcul
                                indépendante. Un processeur avec 4 cœurs peut
                                faire 4 tâches en même temps. Plus il y a de
                                cœurs, mieux c'est pour le multitâche.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q: C'est quoi la fréquence (GHz) ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt="" />
                                </span>
                                <span class="down">
                                    <img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est la vitesse à laquelle le processeur
                                effectue des opérations par seconde. 3.5 GHz =
                                3,5 milliards d'opérations par seconde. Plus
                                c'est élevé, plus c'est rapide.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi un processeur (CPU) ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up">
                                    <img src="arrow-up-s-line.png" alt="" />
                                </span>
                                <span class="down">
                                    <img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est le "cerveau" de l'ordinateur. Il
                                exécute toutes les instructions des programmes :
                                calculs, affichage, gestion des fichiers, etc.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Quelle est la différence entre Intel et AMD
                                ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up">
                                    <img src="arrow-up-s-line.png" alt="" />
                                </span>
                                <span class="down">
                                    <img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Ce sont les deux grandes marques de CPU pour
                                PC. Intel est historiquement populaire en
                                gaming, AMD propose souvent plus de cœurs pour
                                le même prix. Les deux sont fiables.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi le Turbo Boost / Turbo Core ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est une technologie qui permet au
                                processeur d'augmenter automatiquement sa
                                vitesse quand il en a besoin, sans intervention
                                de l'utilisateur.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi une carte graphique (GPU) ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est un ensemble de technologies Microsoft
                                qui fait le lien entre les jeux et ta carte
                                graphique. DirectX 12 est la version moderne,
                                nécessaire pour les jeux récents.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Quelle différence entre GPU intégré et GPU
                                dédié ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Le GPU intégré est directement dans le
                                processeur — il consomme peu mais est peu
                                puissant. Le GPU dédié est une carte séparée
                                avec sa propre mémoire (VRAM) — bien plus
                                puissant pour les jeux.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">Q : C'est quoi la VRAM ?</h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est la mémoire propre à la carte
                                graphique. Elle stocke les textures et les
                                images du jeu. Plus un jeu est détaillé, plus il
                                a besoin de VRAM (2 Go minimum, 8 Go recommandés
                                pour les jeux modernes).
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Quelle est la différence entre NVIDIA et AMD
                                pour les GPU ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : NVIDIA (gamme GeForce RTX/GTX) et AMD (gamme
                                Radeon RX) sont les deux fabricants principaux.
                                NVIDIA domine le gaming haut de gamme, AMD est
                                souvent plus compétitif en milieu de gamme.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">Q : C'est quoi DirectX ?</h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est un ensemble de technologies Microsoft
                                qui fait le lien entre les jeux et ta carte
                                graphique. DirectX 12 est la version moderne,
                                nécessaire pour les jeux récents.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">Q : C'est quoi la RAM ?</h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est la mémoire temporaire de ton PC. Elle
                                stocke les données des programmes en cours
                                d'utilisation. Quand tu éteins le PC, tout ce
                                qu'il y a en RAM est effacé.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Quelle différence entre RAM et stockage
                                (SSD/HDD) ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : La RAM est très rapide mais temporaire. Le
                                stockage est permanent mais plus lent. La RAM
                                gère ce que tu utilises <b>maintenant</b>, le
                                stockage garde tes fichiers même PC éteint.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Combien de RAM faut-il ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : 8 Go pour une utilisation basique, 16 Go
                                pour le gaming et les études, 32 Go pour la
                                création de contenu ou le développement.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi DDR4, DDR5 ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Ce sont les générations de RAM. DDR5 est la
                                plus récente et la plus rapide. Attention : une
                                carte mère DDR4 n'accepte pas de RAM DDR5, elles
                                sont incompatibles.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi la fréquence de la RAM (ex : 3200
                                MHz) ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est la vitesse à laquelle la RAM échange
                                des données avec le processeur. Une RAM plus
                                rapide améliore légèrement les performances,
                                surtout avec les CPU AMD.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Quelle différence entre SSD et HDD ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Le HDD est un disque dur mécanique — lent
                                mais pas cher pour stocker beaucoup. Le SSD est
                                à mémoire flash — 5 à 10 fois plus rapide, mais
                                plus cher. Le SSD est fortement recommandé pour
                                le système.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi un SSD NVMe ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est un type de SSD encore plus rapide
                                qu'un SSD classique (SATA). Il se branche
                                directement sur la carte mère via un slot M.2.
                                Les PC modernes en ont presque tous.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Combien de stockage faut-il ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : 256 Go minimum pour le système et quelques
                                applications. 512 Go à 1 To est idéal pour la
                                plupart des utilisateurs.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi une carte mère ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est la plaque principale qui relie tous
                                les composants entre eux : CPU, RAM, GPU,
                                stockage, etc. Elle détermine quels composants
                                sont compatibles avec ton PC.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Est-ce que tous les processeurs sont
                                compatibles avec toutes les cartes mères ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Non. Chaque processeur a un "socket"
                                (connecteur physique) spécifique. Un Intel
                                LGA1700 ne rentrera pas dans une carte mère AMD
                                AM5, et vice versa.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi le bloc d'alimentation ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : C'est lui qui convertit le courant
                                électrique du secteur en énergie utilisable par
                                les composants. Il se mesure en Watts (W).
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Comment choisir la puissance de son
                                alimentation ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Il faut additionner la consommation de tous
                                tes composants et ajouter 20% de marge. Un PC
                                gaming standard nécessite généralement entre
                                550W et 750W.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Par quel composant commencer quand on monte
                                un PC ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Toujours commencer par choisir le **CPU**,
                                car il détermine la carte mère, qui détermine la
                                RAM compatible. Ensuite vient le GPU, le
                                stockage et l'alimentation.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : Peut-on upgrader (améliorer) un PC
                                préassemblé ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Oui, dans la plupart des cas. Les upgrades
                                les plus courants sont l'ajout de RAM, le
                                remplacement du HDD par un SSD, ou le changement
                                de GPU.
                            </p>
                        </div>
                    </div>

                    <div class="quests-answ">
                        <div class="visible">
                            <h3 class="titquest">
                                Q : C'est quoi la compatibilité entre composants
                                ?
                            </h3>
                            <button class="quest-btn">
                                <span class="up"
                                    ><img src="arrow-up-s-line.png" alt=""
                                /></span>
                                <span class="down"
                                    ><img src="arrow-down-s-line.png" alt="" />
                                </span>
                            </button>
                        </div>
                        <div class="answer">
                            <p>
                                R : Tous les composants ne fonctionnent pas
                                ensemble. Il faut vérifier que le CPU, la carte
                                mère et la RAM utilisent les mêmes standards.
                                Des sites comme *PCPartPicker* permettent de
                                vérifier ça automatiquement.
                            </p>
                        </div>
                    </div>
                </div>
            </main>
        </div>

       
        <script src="FAQ.js"></script>

    </body>
</html>
