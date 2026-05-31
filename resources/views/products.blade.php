<html>
    <head>
        <title>Products</title>
        <meta charset = "UTF-8">
        <link rel = "stylesheet" href = "products.css">
    </head>
    <body>
        <img src = "dshardwarer.png" height=60px width="150px" id = "logo">

        <!--------------------------------------------------LA NAVBAR------------------------------------------------------------>
        <div class = "navbar">
            <a href = "{{ route('accueil') }}">Accueil</a>
            <a href = "{{ route('composants') }}" style="border-bottom: 3px solid rgb(58, 58, 255); color:rgb(97, 97, 243)">Produits</a>
            <a href = "{{ route('FAQ') }}">FAQ</a>
            <a href = "{{ route('about') }}">About Us</a>
            <div id = "navline">&VerticalSeparator;</div>               <!--C'est la ligne dans la nav-->
            <img src = "controller.png" width="40px" height="40px" id = "quizpic">
            <div id="quiztext">Quiz</div>
            <img src = "profile.png" width="40px" height="40px" id = "profilepic">
            <a href="{{ route('profile.edit') }}" id="profiletext">Profil</a>
        </div>

         
        <hr class = "line">   <!--Cette ligne délimite la nav du corps-->

        
        <!-------------------------------------------------LE CORPS------------------------------------------------------>

        <div class = "corps">
                <!-----------C'est la section d'introduction--------->
            <div class = "heading-body"> 
                <h1>Nos Produits</h1>
                <p>Découvrez notre sélection de composants PC.</p>
            </div>

            <!------------Barre de recherche, on sait jamais---------->
            <div class = "barre-recherche">
                <form>
                    <input type = "text" placeholder = "Recherchez un composant... (Ex:Ryzen)" id="searchbar">
                    <button type = "button" id = "searchbutton">
                        <img src = "search.png" width="30px" height="30px">
                    </button>
                </form>
            </div>


            <!--------------Catégories------------------>
            <div id = "category" class = "cats">
                <button onclick="displayCPU()" id = "cpubtn">CPU</button>
                <button onclick="displayGPU()" id = "gpubtn">GPU</button>
                <button onclick="displayRAM()" id = "rambtn">RAM</button>
                <button onclick="displayDisk()" id = "diskbtn">HDD/SSD</button>
                <button onclick="displayMB()" id = "mbbtn">Motherboard</button>
            </div>
            <script src = "products.js" type = "text/javascript"></script>

            
            <!---------------------------------------Produits------------------------------------->
            <div id="products-body">

                        {{-- CPU --}}
                        <div id="sub-heading-cpu">Processeurs (CPU)</div>
                        <div id="cpu">
                            @foreach($composants->where('categorie', 'cpu') as $c)
                            <div class="box">
                                <div class="innerbox1-1">
                                    <img src="/{{ $c->image }}" width="100px" height="100px">
                                    <div class="innerbox1-1-1">
                                        <p>{{ $c->nom }}</p>
                                        <span>{{ $c->marque }}</span><br>
                                       @if(is_array($c->specs))
                                            @foreach($c->specs as $spec)
                                                <span>{{ $spec }}</span><br>
                                            @endforeach
                                        @else
                                            {{-- Si c'est du texte brut ou du JSON mal formaté --}}
                                            <span>{{ is_string($c->specs) ? $c->specs : '' }}</span><br>
                                        @endif
                                    </div>
                                </div>
                                <div class="innerbox1-2">
                                    <button class="button1" onclick="ouvrirModale('{{ $c->cle }}')">Voir détails</button>
                                    <button onclick="ouvrirSite('{{ $c->url_fabricant }}')">Site fabriquant</button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{-- GPU --}}
                        <div id="sub-heading-gpu">Cartes Graphiques (GPU)</div>
                        <div id="gpu">
                            @foreach($composants->where('categorie', 'gpu') as $c)
                            <div class="box">
                                <div class="innerbox1-1">
                                    <img src="/{{ $c->image }}" width="100px" height="100px">
                                    <div class="innerbox1-1-1">
                                        <p>{{ $c->nom }}</p>
                                        <span>{{ $c->marque }}</span><br>
                                        @if(is_array($c->specs))
                                            @foreach($c->specs as $spec)
                                                <span>{{ $spec }}</span><br>
                                            @endforeach
                                        @else
                                            {{-- Si c'est du texte brut ou du JSON mal formaté --}}
                                            <span>{{ is_string($c->specs) ? $c->specs : '' }}</span><br>
                                        @endif
                                    </div>
                                </div>
                                <div class="innerbox1-2">
                                    <button class="button1" onclick="ouvrirModale('{{ $c->cle }}')">Voir détails</button>
                                    <button onclick="ouvrirSite('{{ $c->url_fabricant }}')">Site fabriquant</button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{-- RAM --}}
                        <div id="sub-heading-ram">Mémoire RAM</div>
                        <div id="ram">
                            @foreach($composants->where('categorie', 'ram') as $c)
                            <div class="box">
                                <div class="innerbox1-1">
                                    <img src="/{{ $c->image }}" width="100px" height="100px">
                                    <div class="innerbox1-1-1">
                                        <p>{{ $c->nom }}</p>
                                        <span>{{ $c->marque }}</span><br>
                                       @if(is_array($c->specs))
                                            @foreach($c->specs as $spec)
                                                <span>{{ $spec }}</span><br>
                                            @endforeach
                                        @else
                                            {{-- Si c'est du texte brut ou du JSON mal formaté --}}
                                            <span>{{ is_string($c->specs) ? $c->specs : '' }}</span><br>
                                        @endif
                                    </div>
                                </div>
                                <div class="innerbox1-2">
                                    <button class="button1" onclick="ouvrirModale('{{ $c->cle }}')">Voir détails</button>
                                    <button onclick="ouvrirSite('{{ $c->url_fabricant }}')">Site fabriquant</button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{-- HDD/SSD --}}
                        <div id="sub-heading-disk">Stockage (HDD/SSD)</div>
                        <div id="disk">
                            @foreach($composants->where('categorie', 'hdd') as $c)
                            <div class="box">
                                <div class="innerbox1-1">
                                    <img src="/{{ $c->image }}" width="100px" height="100px">
                                    <div class="innerbox1-1-1">
                                        <p>{{ $c->nom }}</p>
                                        <span>{{ $c->marque }}</span><br>
                                       @if(is_array($c->specs))
                                            @foreach($c->specs as $spec)
                                                <span>{{ $spec }}</span><br>
                                            @endforeach
                                        @else
                                            {{-- Si c'est du texte brut ou du JSON mal formaté --}}
                                            <span>{{ is_string($c->specs) ? $c->specs : '' }}</span><br>
                                        @endif
                                    </div>
                                </div>
                                <div class="innerbox1-2">
                                    <button class="button1" onclick="ouvrirModale('{{ $c->cle }}')">Voir détails</button>
                                    <button onclick="ouvrirSite('{{ $c->url_fabricant }}')">Site fabriquant</button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{-- Motherboard --}}
                        <div id="sub-heading-mb">Cartes mères</div>
                        <div id="motherboard">
                            @foreach($composants->where('categorie', 'motherboard') as $c)
                            <div class="box">
                                <div class="innerbox1-1">
                                    <img src="/{{ $c->image }}" width="100px" height="100px">
                                    <div class="innerbox1-1-1">
                                        <p>{{ $c->nom }}</p>
                                        <span>{{ $c->marque }}</span><br>
                                       @if(is_array($c->specs))
                                            @foreach($c->specs as $spec)
                                                <span>{{ $spec }}</span><br>
                                            @endforeach
                                        @else
                                            {{-- Si c'est du texte brut ou du JSON mal formaté --}}
                                            <span>{{ is_string($c->specs) ? $c->specs : '' }}</span><br>
                                        @endif
                                    </div>
                                </div>
                                <div class="innerbox1-2">
                                    <button class="button1" onclick="ouvrirModale('{{ $c->cle }}')">Voir détails</button>
                                    <button onclick="ouvrirSite('{{ $c->url_fabricant }}')">Site fabriquant</button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>{{-- fin products-body --}}

                    {{-- Modale --}}
                    <div id="modal-overlay" onclick="fermerModale()">
                        <div id="modal" onclick="event.stopPropagation()">
                            <button id="modal-close" onclick="fermerModale()">✕</button>
                            <img id="modal-img" src="" width="150px" height="150px">
                            <div>
                                <div id="modal-name"></div>
                                <div id="modal-brand"></div>
                                <hr id="modal-hr">
                                <ul id="modal-specs"></ul>
                            </div>
                        </div>
                    </div>

                </div>{{-- fin corps --}}


                <br>
            <!-----téléchargements utiles---->
            <div id = "sub-heading-downloads">Téléchargements utiles</div>
            <div class = "downloads">
                
                <!--vcredist-->
                <div class = "vcredist" onclick = "ouvrirSite('https://www.techpowerup.com/download/')">
                    <img src = "vcredist.png">
                    <div class = "innerdownloadtext">
                        <p>Visual C++ Redistributable Runtime Tout-En-Un</p>
                        <span>Pack de librairies et dépendances C++ pour applications graphiques en tous genres.</span>
                    </div>
                </div>
                
                <!--directX-->
                <div class = "vcredist" onclick = "ouvrirSite('https://www.techpowerup.com/download/')">
                    <img src = "dxicon.png" height="128px" width="128px">
                    <div class = "innerdownloadtext">
                        <p>DirectX</p>
                        <span>Fichier d'installation des libraries pour Direct 3D, de la version 9 à la version 12.</span>
                    </div>
                </div>

                <!--NVIDIA drivers-->
                <div class = "vcredist" onclick = "ouvrirSite('https://www.techpowerup.com/download/')">
                    <img src = "nvidicon.png" height="128px" width="128px">
                    <div class = "innerdownloadtext">
                        <p>Pilotes</p>
                        <span>Pack exhaustif de pilotes NVIDIA.</span>
                    </div>
                </div>

                <!--AMD drivers-->
                <div class = "vcredist" onclick = "ouvrirSite('https://www.techpowerup.com/download/')">
                    <img src = "amdicon.png" height="128px" width="128px">
                    <div class = "innerdownloadtext">
                        <p>Pilotes AMD Radeon</p>
                        <span>Pack de pilotes AMD Radeon.</span>
                    </div>
                </div>
            </div>
                
             @include('footer')
       
            
         </div>
                

         </body>
      </html>
                                    