<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Composant;

class ComposantsSeeder extends Seeder
{
    public function run()
    {
       
       
       //On d"sactive temporairement les verifications de clés étrangères
       //Sans ça, MYSQL refuse de vider la table composants
       // Car la table consultations y est liée
       \DB::statement('SET FOREIGN_KEY_CHECkS=0;');

       //On vide completement la table composants
       //Pour "viter les doublons si on relance le seeder
       Composant::truncate();

       //On réactive les vérifications de clés étrangères
       //Important ! Sans ça, les relation entre tables ne sont plus protégées
       \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

       //on crée les fabriquants 
       $intel = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Intel'],
        ['adresse' => 'Etats-Unis'],
       );
       $amd =  \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'AMD'],
        ['adresse' => 'Etats-Unis'],
        );
       $nvidia = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Nvidia'],
        ['adresse' => 'Etats-Unis'],
        );
       $samsung = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Samsung'],
        ['adresse' => 'Cor"e du sud'],
        );
       $msi = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'MSI'],
        ['adresse' => 'Taiwan'],
        );
        $asus = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'ASUS'],
        ['adresse' => 'Taiwan'],
        );
        $gigabyte = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Gigabyte'],
        ['adresse' => 'Taiwan'],
        );
        $asrock = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'ASRock'],
        ['adresse' => 'Taiwan'],
        );
        $corsair = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Corsair'],
        ['adresse' => 'Etat-Unis'],
        );
        $kingston = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Kingston'],
        ['adresse' => 'Etat-Unis'],
        );
        $wd = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Western Digital'],
        ['adresse' => 'Etats-Unis'],
        );
        $seagate = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Seagate'],
        ['adresse' => 'Etats-Unis'],
        );
        $lexar = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Lexar'],
        ['adresse' => 'Etats-Unis'],
        );
        $patriot = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'Patriot'],
        ['adresse' => 'Etats-Unis'],
        );
        $teamgroup = \App\Models\Fabricant::firstOrCreate(
        ['nom' => 'TeamGroup'],
        ['adresse' => 'Taiwan'],
        );


        //On crée les categories
        $cpu = \App\Models\Categorie::firstOrCreate(['Intitule' => 'cpu']);
        $gpu = \App\Models\Categorie::firstOrCreate(['Intitule' => 'gpu']);
        $ram = \App\Models\Categorie::firstOrCreate(['Intitule' => 'ram']);
        $hdd = \App\Models\Categorie::firstOrCreate(['Intitule' => 'hdd']);
        $mb = \App\Models\Categorie::firstOrCreate(['Intitule' => 'motherboard']);
        
        
        $produits = [

            // ======== CPU ========
            [
                'cle' => 'i9-14900k',
                'nom' => 'Intel Core i9-14900K',
                'marque' => 'Intel',
                'categorie' => 'cpu',
                'image' => 'Intel Core i9-14900K.png',
                'url_fabricant' => 'https://www.intel.fr',
                'specs' => [
                    'Architecture : Raptor Lake Refresh',
                    'Boost : jusqu\'à 6.0 GHz',
                    'Cœurs / Threads : 24 / 32',
                    'Cache L3 : 36 Mo',
                    'TDP : 125W / 253W (MTP)',
                    'Socket : LGA1700',
                    'Mémoire : DDR4 / DDR5',
                    'Description : Le Core i9-14900K est le processeur le plus puissant d\'Intel pour les gamers et les créateurs de contenu. Avec ses 24 cœurs (8 Performance + 16 Efficient) et sa fréquence boost allant jusqu\'à 6.0 GHz, il offre des performances exceptionnelles dans les jeux et les applications lourdes. Son cache L3 de 36 Mo et son TDP de 125W (253W en MTP) garantissent une réactivité optimale même sous charge intense. Compatible avec les cartes mères LGA1700, il supporte à la fois la mémoire DDR4 et DDR5 pour une flexibilité maximale dans le choix de votre configuration. Idéal pour ceux qui recherchent le meilleur du gaming et de la création sur PC.'
                ],
            ],
            [
                'cle' => 'ryzen9-7950x',
                'nom' => 'AMD Ryzen 9 7950X',
                'marque' => 'AMD',
                'categorie' => 'cpu',
                'image' => 'AMD Ryzen 9 7950X.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : Zen 4',
                    'Boost : jusqu\'à 5.7 GHz',
                    'Cœurs / Threads : 16 / 32',
                    'Cache L3 : 64 Mo',
                    'TDP : 170W',
                    'Socket : AM5',
                    'Mémoire : DDR5',
                    'Description : Le Ryzen 9 7950X est un processeur haute performance d\'AMD, idéal pour les créateurs de contenu et les gamers exigeants. Avec son architecture Zen 4 et son cache L3 de 64 Mo, il offre des performances exceptionnelles dans les tâches intensives. Son TDP de 170W garantit une efficacité énergétique optimale.'
                ],
            ],
            [
                'cle' => 'i7-14700k',
                'nom' => 'Intel Core i7-14700K',
                'marque' => 'Intel',
                'categorie' => 'cpu',
                'image' => 'Intel Core i7-14700K.png',
                'url_fabricant' => 'https://www.intel.fr',
                'specs' => [
                    'Architecture : Raptor Lake Refresh',
                    'Boost : jusqu\'à 5.6 GHz',
                    'Cœurs / Threads : 20 / 28',
                    'Cache L3 : 33 Mo',
                    'TDP : 125W / 253W (MTP)',
                    'Socket : LGA1700',
                    'Mémoire : DDR4 / DDR5',
                    'Description : Le Core i7-14700K est un processeur polyvalent d\'Intel, idéal pour les utilisateurs qui recherchent un équilibre entre performance et efficacité énergétique. Avec ses 20 cœurs (8 Performance + 12 Efficient) et sa fréquence boost allant jusqu\'à 5.6 GHz, il offre des performances solides dans les jeux et les applications variées. Son cache L3 de 33 Mo et son TDP de 125W (253W en MTP) garantissent une réactivité optimale même sous charge intense. Compatible avec les cartes mères LGA1700, il supporte à la fois la mémoire DDR4 et DDR5 pour une flexibilité maximale dans le choix de votre configuration.'
                ],
            ],
            [
                'cle' => 'ryzen7-7800x3d',
                'nom' => 'AMD Ryzen 7 7800X3D',
                'marque' => 'AMD',
                'categorie' => 'cpu',
                'image' => 'AMD Ryzen 7 7800X3D.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : Zen 4 + 3D V-Cache',
                    'Boost : jusqu\'à 5.0 GHz',
                    'Cœurs / Threads : 8 / 16',
                    'Cache L3 : 96 Mo (3D V-Cache)',
                    'TDP : 120W',
                    'Socket : AM5',
                    'Mémoire : DDR5',
                    'Description : Le Ryzen 7 7800X3D est un processeur haute performance d\'AMD, idéal pour les gamers et les créateurs de contenu. Avec son architecture Zen 4 et son cache L3 de 96 Mo (3D V-Cache), il offre des performances exceptionnelles dans les tâches intensives. Son TDP de 120W garantit une efficacité énergétique optimale.'
                ],
            ],
            [
                'cle' => 'i5-14600k',
                'nom' => 'Intel Core i5-14600K',
                'marque' => 'Intel',
                'categorie' => 'cpu',
                'image' => 'Intel Core i5-14600K.webp',
                'url_fabricant' => 'https://www.intel.fr',
                'specs' => [
                    'Architecture : Raptor Lake Refresh',
                    'Boost : jusqu\'à 5.3 GHz',
                    'Cœurs / Threads : 14 / 20',
                    'Cache L3 : 24 Mo',
                    'TDP : 125W / 181W (MTP)',
                    'Socket : LGA1700',
                    'Mémoire : DDR4 / DDR5',
                    'Description : Le rapport qualité/prix roi chez Intel. Taille pour le jeu compétitif et la productivité quotidienne sans dépenser une fortune. Avec ses 14 cœurs (6 Performance + 8 Efficient) et sa fréquence boost allant jusqu\'à 5.3 GHz, il offre des performances solides dans les jeux et les applications variées. Son cache L3 de 24 Mo et son TDP de 125W (181W en MTP) garantissent une réactivité optimale même sous charge intense. Compatible avec les cartes mères LGA1700, il supporte à la fois la mémoire DDR4 et DDR5 pour une flexibilité maximale dans le choix de votre configuration.'
                ],
            ],
            [
                'cle' => 'ryzen7-7700x',
                'nom' => 'AMD Ryzen 7 7700X',
                'marque' => 'AMD',
                'categorie' => 'cpu',
                'image' => 'AMD Ryzen 7 7700X.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : Zen 4',
                    'Boost : jusqu\'à 5.4 GHz',
                    'Cœurs / Threads : 8 / 16',
                    'Cache L3 : 32 Mo',
                    'TDP : 105W',
                    'Socket : AM5',
                    'Mémoire : DDR5',
                    'Description : 8 cœurs Zen 4 véloces, parfaits pour le gaming et le streaming simultané à un prix accessible sur plateforme AM5. Avec son architecture Zen 4 et son cache L3 de 32 Mo, il offre des performances exceptionnelles dans les tâches intensives. Son TDP de 105W garantit une efficacité énergétique optimale.'
                ],
            ],
            [
                'cle' => 'i5-14400',
                'nom' => 'Intel Core i5-14400',
                'marque' => 'Intel',
                'categorie' => 'cpu',
                'image' => 'Intel Core i5-14400.webp',
                'url_fabricant' => 'https://www.intel.fr',
                'specs' => [
                    'Architecture : Raptor Lake Refresh',
                    'Boost : jusqu\'à 4.7 GHz',
                    'Cœurs / Threads : 10 / 16',
                    'Cache L3 : 20 Mo',
                    'TDP : 65W / 148W (MTP)',
                    'Socket : LGA1700',
                    'Mémoire : DDR4 / DDR5',
                    'Description : Solution économique et efficace d\'Intel. Idéal pour un PC polyvalent bureau/gaming sans prétention à l\'overclocking. Il offre des performances solides dans les jeux et les applications variées. Son cache L3 de 20 Mo et son TDP de 65W.'
                ],
            ],
            [
                'cle' => 'ryzen5-7600x', 
                'nom' => 'AMD Ryzen 5 7600X',
                'marque' => 'AMD',
                'categorie' => 'cpu',
                'image' => 'AMD Ryzen 5 7600X.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : Zen 4',
                    'Boost : jusqu\'à 5.3 GHz',
                    'Cœurs / Threads : 6 / 12',
                    'Cache L3 : 32 Mo',
                    'TDP : 105W',
                    'Socket : AM5',
                    'Mémoire : DDR5',
                    'Description : 6 cœurs Zen 4 rapides, parfaits pour le gaming et les tâches quotidiennes sur AM5 à un prix abordable. Avec son architecture Zen 4 et son cache L3 de 32 Mo, il offre des performances exceptionnelles dans les tâches intensives. Son TDP de 105W garantit une efficacité énergétique optimale.'
                ],
            ],
            [
                'cle' => 'i3-14100',
                'nom' => 'Intel Core i3-14100',
                'marque' => 'Intel',
                'categorie' => 'cpu',
                'image' => 'Intel Core i3-14100.webp',
                'url_fabricant' => 'https://www.intel.fr',
                'specs' => [
                    'Architecture : Raptor Lake Refresh',
                    'Boost : jusqu\'à 4.7 GHz',
                    'Cœurs / Threads : 4 / 8',
                    'Cache L3 : 12 Mo',
                    'TDP : 60W / 110W (MTP)',
                    'Socket : LGA1700',
                    'Mémoire : DDR4 / DDR5',
                    'Description : Petit budget, vraies performances. Parfait pour un PC bureautique, multimédia ou comme première build gaming modeste.'
                ],
            ],
            [
                'cle' => 'ryzen5-9600x',
                'nom' => 'AMD Ryzen 5 9600X',
                'marque' => 'AMD',
                'categorie' => 'cpu',
                'image' => 'AMD Ryzen 5 9600X.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : Zen 5',
                    'Boost : jusqu\'à 5.4 GHz',
                    'Cœurs / Threads : 6 / 12',
                    'Cache L3 : 32 Mo',
                    'TDP : 65W',
                    'Socket : AM5',
                    'Mémoire : DDR5',
                    'Description : Architecture Zen 5 de dernière génération à prix abordable. Des gains d\'IPC significatifs par rapport à la génération précédente.'
                ],
            ],
            [
                'cle' => 'ryzen9-9950x3d',
                'nom' => 'AMD Ryzen 9 9950X3D',
                'marque' => 'AMD',
                'categorie' => 'cpu',
                'image' => 'AMD Ryzen 9 9950X3D.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : Zen 5 + 3D V-Cache',
                    'Boost : jusqu\'à 5.7 GHz',
                    'Cœurs / Threads : 16 / 32',
                    'Cache L3 : 128 Mo (3D V-Cache)',
                    'TDP : 170W',
                    'Socket : AM5',
                    'Mémoire : DDR5',
                    'Description : Le monstre ultime d\'AMD. 3D V-Cache combiné à l\'architecture Zen 5 pour des performances sans compromis en jeu comme en production.',
                ],
            ],
            [
                'cle' => 'ryzen7-9800x3d',
                'nom' => 'AMD Ryzen 7 9800X3D',
                'marque' => 'AMD',
                'categorie' => 'cpu',
                'image' => 'AMD Ryzen 7 9800X3D.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : Zen 5 + 3D V-Cache',
                    'Boost : jusqu\'à 5.7 GHz',
                    'Cœurs / Threads : 8 / 16',
                    'Cache L3 : 96 Mo (3D V-Cache)',
                    'TDP : 120W',
                    'Socket : AM5',
                    'Mémoire : DDR5',
                    'Description : Une référence absolue pour le gaming en 2024/2025. Zen 5 + 3D V-Cache offrent les meilleures performances par frame du marché.'
                ],
            ],

            // ======== GPU ========
            [
                'cle' => 'rx-7700xt',
                'nom' => 'AMD Radeon RX 7700 XT',
                'marque' => 'AMD',
                'categorie' => 'gpu',
                'image' => 'AMD Radeon RX 7700 XT.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : RDNA 3',
                    'VRAM : 12 Go GDDR6',
                    'Boost : 2075 MHz',
                    'Compute Units : 54',
                    'TDP : 245W',
                    'Interface : PCIe 4.0 x8',
                    'Sorties : 1× HDMI 2.1, 3× DP 2.1',
                    "Description : Solide entrée de gamme RDNA 3. Cible le 1080p et le 1440p à haute fréquence avec 12 Go de VRAM confortables."
                ],
            ],
            [
                'cle' => 'rx-7800xt',
                'nom' => 'AMD Radeon RX 7800 XT',
                'marque' => 'AMD',
                'categorie' => 'gpu',
                'image' => 'AMD Radeon RX 7800 XT.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : RDNA 3',
                    'VRAM : 16 Go GDDR6',
                    'Boost : 2430 MHz',
                    'Compute Units : 60',
                    'TDP : 263W',
                    'Interface : PCIe 4.0 x8',
                    'Sorties : 1× HDMI 2.1, 3× DP 2.1',
                    'Description : Le meilleur choix AMD pour le 1440p. 16 Go de VRAM et une architecture RDNA 3 efficace pour un budget raisonnable.'
                ],
            ],
            [
                'cle' => 'rx-7900xt',
                'nom' => 'AMD Radeon RX 7900 XT',
                'marque' => 'AMD',
                'categorie' => 'gpu',
                'image' => 'AMD Radeon RX 7900 XT.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : RDNA 3',
                    'VRAM : 20 Go GDDR6',
                    'Boost : 2400 MHz',
                    'Compute Units : 84',
                    'TDP : 315W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 1× HDMI 2.1, 2× DP 2.1, 1× USB-C',
                    'Description : Puissance haut de gamme AMD avec 20 Go de VRAM. Taillée pour le 4K et les jeux gourmands en mémoire graphique.'
                ],
            ],
            [
                'cle' => 'rx-7900xtx',
                'nom' => 'AMD Radeon RX 7900 XTX',
                'marque' => 'AMD',
                'categorie' => 'gpu',
                'image' => 'AMD Radeon RX 7900 XTX.png',
                'url_fabricant' => 'https://www.amd.com',
                'specs' => [
                    'Architecture : RDNA 3',
                    'VRAM : 24 Go GDDR6',
                    'Boost : 2500 MHz',
                    'Compute Units : 96',
                    'TDP : 355W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 1× HDMI 2.1, 2× DP 2.1, 1× USB-C',
                    'Description : Le fleuron AMD de la gamme RX 7000. 24 Go GDDR6 pour le jeu en 4K ultra et les workloads IA/création.'
                ],
            ],
            [
                'cle' => 'rtx-4080-tuf',
                'nom' => 'ASUS TUF Gaming RTX 4080',
                'marque' => 'ASUS',
                'categorie' => 'gpu',
                'image' => 'ASUS TUF Gaming RTX 4080.png',
                'url_fabricant' => 'https://www.asus.com',
                'specs' => [
                    'Architecture : Ada Lovelace',
                    'VRAM : 16 Go GDDR6X',
                    'Boost : 2505 MHz',
                    'CUDA Cores : 9728',
                    'TDP : 320W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 3× DP 1.4a, 1× HDMI 2.1',
                    'Description : Version renforcée et refroidie de la RTX 4080 par ASUS. Excellente pour le 4K gaming avec DLSS 3 et ray tracing activé.'
                ],
            ],
            [
                'cle' => 'rtx-4090-aorus',
                'nom' => 'Gigabyte AORUS RTX 4090 Master',
                'marque' => 'Gigabyte',
                'categorie' => 'gpu',
                'image' => 'Gigabyte AORUS RTX 4090 Master.png',
                'url_fabricant' => 'https://www.gigabyte.com',
                'specs' => [
                    'Architecture : Ada Lovelace',
                    'VRAM : 24 Go GDDR6X',
                    'Boost : 2565 MHz',
                    'CUDA Cores : 16384',
                    'TDP : 450W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 3× DP 1.4a, 1× HDMI 2.1',
                    'Description : Version premium de la carte la plus puissante du marché. Triple ventilateur AORUS pour une thermique exemplaire sous charge maximale.'
                ],
            ],
            [
                'cle' => 'rtx-4070-msi',
                'nom' => 'MSI RTX 4070 Gaming X Trio',
                'marque' => 'MSI',
                'categorie' => 'gpu',
                'image' => 'MSI RTX 4070 Gaming X Trio.webp',
                'url_fabricant' => 'https://www.msi.com',
                'specs' => [
                    'Architecture : Ada Lovelace',
                    'VRAM : 12 Go GDDR6X',
                    'Boost : 2535 MHz',
                    'CUDA Cores : 5888',
                    'TDP : 200W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 3× DP 1.4a, 1× HDMI 2.1',
                    'Description : La RTX 4070 dans son meilleur habillage. Refroidissement triple ventilateur silencieux, parfaite pour le 1440p gaming.'
                ],
            ],
            [
                'cle' => 'rtx-4060',
                'nom' => 'NVIDIA GeForce RTX 4060',
                'marque' => 'NVIDIA',
                'categorie' => 'gpu',
                'image' => 'NVIDIA GeForce RTX 4060.png',
                'url_fabricant' => 'https://www.nvidia.com',
                'specs' => [
                    'Architecture : Ada Lovelace',
                    'VRAM : 8 Go GDDR6',
                    'Boost : 2460 MHz',
                    'CUDA Cores : 3072',
                    'TDP : 115W',
                    'Interface : PCIe 4.0 x8',
                    'Sorties : 3× DP 1.4a, 1× HDMI 2.1',
                    'Description : La carte pour le gaming 1080p sans compromis. Compacte, efficace énergétiquement, et abordable avec DLSS 3.'
                ],
            ],
            [
                'cle' => 'rtx-4070ti-super',
                'nom' => 'NVIDIA GeForce RTX 4070 Ti SUPER',
                'marque' => 'NVIDIA',
                'categorie' => 'gpu',
                'image' => 'NVIDIA GeForce RTX 4070 Ti SUPER.png',
                'url_fabricant' => 'https://www.nvidia.com',
                'specs' => [
                    'Architecture : Ada Lovelace',
                    'VRAM : 16 Go GDDR6X',
                    'Boost : 2610 MHz',
                    'CUDA Cores : 8448',
                    'TDP : 285W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 3× DP 1.4a, 1× HDMI 2.1',
                    'Description : La surprise de la gamme Ada. Plus de CUDA cores et 16 Go de VRAM pour attaquer le 4K à un tarif inférieur aux 4080.'
                ],
            ],
            [
                'cle' => 'rtx-4070',
                'nom' => 'NVIDIA GeForce RTX 4070',
                'marque' => 'NVIDIA',
                'categorie' => 'gpu',
                'image' => 'NVIDIA GeForce RTX 4070.png',
                'url_fabricant' => 'https://www.nvidia.com',
                'specs' => [
                    'Architecture : Ada Lovelace',
                    'VRAM : 12 Go GDDR6X',
                    'Boost : 2475 MHz',
                    'CUDA Cores : 5888',
                    'TDP : 200W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 3× DP 1.4a, 1× HDMI 2.1',
                    'Description : Le sweet spot de la gamme RTX 40. Excellentes performances en 1440p avec une consommation maîtrisée à 200W.'
                ],
            ],
            [
                'cle' => 'rtx-4080-super',
                'nom' => 'NVIDIA GeForce RTX 4080 SUPER',
                'marque' => 'NVIDIA',
                'categorie' => 'gpu',
                'image' => 'NVIDIA GeForce RTX 4080 SUPER.png',
                'url_fabricant' => 'https://www.nvidia.com',
                'specs' => [
                    'Architecture : Ada Lovelace',
                    'VRAM : 16 Go GDDR6X',
                    'Boost : 2550 MHz',
                    'CUDA Cores : 10240',
                    'TDP : 320W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 3× DP 1.4a, 1× HDMI 2.1',
                    'Description : Version améliorée de la 4080 avec plus de cœurs CUDA. La meilleure carte pour le 4K gaming fluide sans aller sur la 4090.'
                ],
            ],
            [
                'cle' => 'rtx-4090',
                'nom' => 'NVIDIA GeForce RTX 4090',
                'marque' => 'NVIDIA',
                'categorie' => 'gpu',
                'image' => 'NVIDIA GeForce RTX 4090.png',
                'url_fabricant' => 'https://www.nvidia.com',
                'specs' => [
                    'Architecture : Ada Lovelace',
                    'VRAM : 24 Go GDDR6X',
                    'Boost : 2520 MHz',
                    'CUDA Cores : 16384',
                    'TDP : 450W',
                    'Interface : PCIe 4.0 x16',
                    'Sorties : 3× DP 1.4a, 1× HDMI 2.1',
                    'Description : La carte graphique la plus puissante du marché grand public. Pour le 4K/144Hz, la création de contenu et l\'IA. Aucun compromis.'
                ],
            ],

            // ======== RAM ========
            [
                'cle' => 'corsair-dominator',
                'nom' => 'Corsair Dominator Platinum RGB',
                'marque' => 'Corsair',
                'categorie' => 'ram',
                'image' => 'Corsair Dominator Platinum RGB.png',
                'url_fabricant' => 'https://www.corsair.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 6000 MHz',
                    'Latence : CL30',
                    'Tension : 1.35V',
                    'Profil XMP 3.0 / EXPO',
                    'Description : Le haut de gamme Corsair. Éclairage RGB premium, fréquence DDR5-6000 et latences serrées CL30 pour les builds d\'exception.'
                ],
            ],
            [
                'cle' => 'corsair-vengeance-ddr5',
                'nom' => 'Corsair Vengeance DDR5 32GB',
                'marque' => 'Corsair',
                'categorie' => 'ram',
                'image' => 'Corsair Vengeance DDR5 32GB.png',
                'url_fabricant' => 'https://www.corsair.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 6000 MHz',
                    'Latence : CL36',
                    'Tension : 1.35V',
                    'Profil XMP 3.0',
                    'Description : La valeur sûre DDR5 de Corsair. DDR5-6000 CL36 compatible XMP 3.0 pour les plateformes Intel et AMD récentes.'
                ],
            ],
            [
                'cle' => 'crucial-pro-ddr5',
                'nom' => 'Crucial Pro DDR5',
                'marque' => 'Crucial',
                'categorie' => 'ram',
                'image' => 'Crucial Pro DDR5.png',
                'url_fabricant' => 'https://www.crucial.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 5600 MHz',
                    'Latence : CL46',
                    'Tension : 1.1V',
                    'Compatible Intel XMP 3.0',
                    'Description : Fiabilité Micron à prix compétitif. Solution solide pour une upgrade DDR5 sans se ruiner, compatible Intel et AMD.'
                ],
            ],
            [
                'cle' => 'gskill-trident-z5',
                'nom' => 'G.Skill Trident Z5 RGB',
                'marque' => 'G.Skill',
                'categorie' => 'ram',
                'image' => 'G.Skill Trident Z5 RGB.png',
                'url_fabricant' => 'https://www.gskill.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 6400 MHz',
                    'Latence : CL32',
                    'Tension : 1.4V',
                    'Profil XMP 3.0',
                    "Description : Les modules DDR5 les plus rapides de cette liste. DDR5-6400 CL32 pour les passionnés d'overclocking et de hautes fréquences."
                ],
            ],
            [
                'cle' => 'hyperx-fury-ddr4',
                'nom' => 'HyperX Fury DDR4',
                'marque' => 'Kingston HyperX',
                'categorie' => 'ram',
                'image' => 'HyperX Fury DDR4.png',
                'url_fabricant' => 'https://www.hyperxgaming.com',
                'specs' => [
                    'Type : DDR4',
                    'Capacité : 16 Go (2× 8 Go)',
                    'Fréquence : 3200 MHz',
                    'Latence : CL16',
                    'Tension : 1.35V',
                    'Profil XMP 2.0',
                    "Description : L'indémodable DDR4 pour les plateformes plus anciennes. Fiable, bien refroidie et compatible avec la quasi-totalité des cartes mères."
                ],
            ],
            [
                'cle' => 'kingston-fury-beast',
                'nom' => 'Kingston Fury Beast DDR5',
                'marque' => 'Kingston',
                'categorie' => 'ram',
                'image' => 'Kingston Fury Beast DDR5.png',
                'url_fabricant' => 'https://www.kingston.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 5600 MHz',
                    'Latence : CL40',
                    'Tension : 1.25V',
                    'Profil XMP 3.0 / EXPO',
                    "Description : Kingston Fury Beast DDR5 — DDR5 accessible et efficace. Profil bas pour une compatibilité maximale avec les gros ventilos CPU, XMP 3.0 et EXPO supportés."
                ],
            ],
            [
                'cle' => 'kingston-fury-renegade',
                'nom' => 'Kingston Fury Renegade DDR5',
                'marque' => 'Kingston',
                'categorie' => 'ram',
                'image' => 'Kingston Fury Renegade.png',
                'url_fabricant' => 'https://www.kingston.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 6000 MHz',
                    'Latence : CL32',
                    'Tension : 1.35V',
                    'Profil XMP 3.0 / EXPO',
                    "Description : Le haut de gamme Kingston. DDR5-6000 CL32 avec un design agressif et des performances stables en overclocking."
                ],
            ],
            [
                'cle' => 'lexar-ares-ddr5',
                'nom' => 'Lexar Ares RGB DDR5',
                'marque' => 'Lexar',
                'categorie' => 'ram',
                'image' => 'Lexar Ares RGB DDR5.png',
                'url_fabricant' => 'https://www.lexar.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 6000 MHz',
                    'Latence : CL30',
                    'Tension : 1.35V',
                    'Profil XMP 3.0 / EXPO',
                    "Description : Belles latences CL30 à DDR5-6000 avec un éclairage RGB soigné. Bon rapport performance/prix dans la gamme premium."
                ],
            ],
            [
                'cle' => 'patriot-viper-venom',
                'nom' => 'Patriot Viper Venom DDR5',
                'marque' => 'Patriot',
                'categorie' => 'ram',
                'image' => 'Patriot Viper Venom DDR5.png',
                'url_fabricant' => 'https://www.patriotmemory.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 6200 MHz',
                    'Latence : CL40',
                    'Tension : 1.35V',
                    'Profil XMP 3.0 / EXPO',
                    "Description : La DDR5 la plus rapide de la sélection à 6200 MHz. Pour les builds orientées performance maximale sur AM5 et LGA1700."
                ],
            ],
            [
                'cle' => 'teamgroup-delta',
                'nom' => 'TeamGroup T-Force Delta RGB',
                'marque' => 'TeamGroup',
                'categorie' => 'ram',
                'image' => 'TeamGroup T-Force Delta RGB.png',
                'url_fabricant' => 'https://www.teamgroupinc.com',
                'specs' => [
                    'Type : DDR5',
                    'Capacité : 32 Go (2× 16 Go)',
                    'Fréquence : 6000 MHz',
                    'Latence : CL38',
                    'Tension : 1.35V',
                    'Profil XMP 3.0 / EXPO',
                    "Description : DDR5-6000 avec un éclairage RGB parmi les plus spectaculaires du marché. Solides performances pour un prix compétitif."
                ],
            ],

            // ======== HDD/SSD ========
            [
                'cle' => 'wd-red-plus-6tb',
                'nom' => 'WD Red Plus 6TB',
                'marque' => 'Western Digital',
                'categorie' => 'hdd',
                'image' => 'WD Red Plus 6TB.png',
                'url_fabricant' => 'https://www.westerndigital.com',
                'specs' => [
                    'Type : HDD 3.5"',
                    'Capacité : 6 To',
                    'Interface : SATA III 6 Gb/s',
                    'Vitesse de rotation : 5400 RPM',
                    'Cache : 256 Mo',
                    'Technologie : CMR',
                    'Usage recommandé : NAS (1 à 8 baies)',
                    'Description : Conçu spécifiquement pour les NAS (systèmes de stockage réseau), le WD Red Plus 6TB offre une fiabilité exemplaire en fonctionnement continu 24h/24. Sa technologie CMR garantit des écritures stables et cohérentes, idéales pour les environnements multi-disques exigeants.',

                ],
            ],
            [
                'cle' => 'wd-blue-1tb',
                'nom' => 'WD Blue 1TB',
                'marque' => 'Western Digital',
                'categorie' => 'hdd',
                'image' => 'WD Blue 1TB.png',
                'url_fabricant' => 'https://www.westerndigital.com',
                'specs' => [
                    'Type : HDD 3.5"',
                    'Capacité : 1 To',
                    'Interface : SATA III 6 Gb/s',
                    'Vitesse de rotation : 7200 RPM',
                    'Cache : 64 Mo',
                    'Technologie : CMR',
                    'Usage recommandé : PC de bureau, stockage secondaire',
                    'Description : Le disque dur polyvalent par excellence pour une utilisation quotidienne. Le WD Blue 1TB offre un bon compromis entre capacité, fiabilité et prix, parfait comme stockage secondaire dans un PC de bureau ou une tour familiale.',

                ],
            ],
            [
                'cle' => 'wd-black-sn850x',
                'nom' => 'WD Black SN850X 1TB',
                'marque' => 'Western Digital',
                'categorie' => 'ssd',
                'image' => 'WD Black SN850X.png',
                'url_fabricant' => 'https://www.westerndigital.com',
                'specs' => [
                    'Type : SSD NVMe M.2 2280',
                    'Capacité : 1 To',
                    'Interface : PCIe 4.0 x4',
                    'Lecture séquentielle : 7300 Mo/s',
                    'Écriture séquentielle : 6600 Mo/s',
                    'NAND : TLC 3D',
                    'Garantie : 5 ans',
                    'Description : L\'un des SSD NVMe les plus rapides du marché grand public. Le WD Black SN850X est taillé pour le gaming haute performance et la création de contenu intensive. Ses vitesses séquentielles frôlent les limites du PCIe 4.0, avec en bonus un mode GameMode 2.0 optimisé pour les consoles PS5 et PC.',

                ],
            ],
            [
                'cle' => 'wd-black-4tb',
                'nom' => 'WD Black Performance 4TB',
                'marque' => 'Western Digital',
                'categorie' => 'hdd',
                'image' => 'WD Black Performance 4TB.png',
                'url_fabricant' => 'https://www.westerndigital.com',
                'specs' => [
                    'Type : HDD 3.5"',
                    'Capacité : 4 To',
                    'Interface : SATA III 6 Gb/s',
                    'Vitesse de rotation : 7200 RPM',
                    'Cache : 256 Mo',
                    'Technologie : CMR',
                    'Usage recommandé : Gaming, stockage de jeux, création de contenu',
                    'Description : Le WD Black Performance est le disque dur le plus rapide de la gamme Western Digital. Avec 7200 RPM et une large mémoire cache, il est pensé pour les gamers et créateurs qui ont besoin d\'un stockage rapide et massif pour leurs bibliothèques de jeux ou fichiers multimédias volumineux.',

                ],
            ],
            [
                'cle' => 'seagate-skyhawk-6tb',
                'nom' => 'Seagate SkyHawk 6TB',
                'marque' => 'Seagate',
                'categorie' => 'hdd',
                'image' => 'Seagate SkyHawk 6TB.png',
                'url_fabricant' => 'https://www.seagate.com',
                'specs' => [
                    'Type : HDD 3.5"',
                    'Capacité : 6 To',
                    'Interface : SATA III 6 Gb/s',
                    'Vitesse de rotation : 5400 RPM',
                    'Cache : 256 Mo',
                    'Flux vidéo simultanés : jusqu\'à 64',
                    'Usage recommandé : DVR/NVR, vidéosurveillance',
                    'Description : Spécialement conçu pour les systèmes de vidéosurveillance, le Seagate SkyHawk 6TB supporte les flux d\'écriture continus générés par les caméras IP. Sa technologie ImagePerfect garantit zéro perte de frame et une tolérance aux vibrations élevée dans les boîtiers multi-disques.',

                ],
            ],
            [
                'cle' => 'seagate-ironwolf-4tb',
                'nom' => 'Seagate IronWolf 4TB',
                'marque' => 'Seagate',
                'categorie' => 'hdd',
                'image' => 'Seagate IronWolf 4TB.png',
                'url_fabricant' => 'https://www.seagate.com',
                'specs' => [
                    'Type : HDD 3.5"',
                    'Capacité : 4 To',
                    'Interface : SATA III 6 Gb/s',
                    'Vitesse de rotation : 5400 RPM',
                    'Cache : 64 Mo',
                    'Charge de travail : 180 To/an',
                    'Usage recommandé : NAS (1 à 8 baies)',
                    'Description : Le Seagate IronWolf est la référence pour les NAS domestiques et professionnels. Conçu pour fonctionner en continu dans des boîtiers multi-disques, il intègre la technologie AgileArray pour optimiser les performances en RAID et réduire les vibrations croisées entre disques.',

                ],
            ],
            [
                'cle' => 'seagate-barracuda-2tb',
                'nom' => 'Seagate BarraCuda 2TB',
                'marque' => 'Seagate',
                'categorie' => 'hdd',
                'image' => 'Seagate BarraCuda 2TB.png',
                'url_fabricant' => 'https://www.seagate.com',
                'specs' => [
                    'Type : HDD 3.5"',
                    'Capacité : 2 To',
                    'Interface : SATA III 6 Gb/s',
                    'Vitesse de rotation : 7200 RPM',
                    'Cache : 256 Mo',
                    'Technologie : CMR',
                    'Usage recommandé : PC de bureau, stockage polyvalent',
                    'Description : Le disque dur incontournable pour les PC de bureau. Le Seagate BarraCuda 2TB combine une grande capacité à un prix imbattable. Fiable et rapide pour son segment, il est parfait comme disque de stockage principal ou secondaire dans n\'importe quelle configuration.',

                ],
            ],
            [
                'cle' => 'samsung-980-pro',
                'nom' => 'Samsung 980 PRO 1TB',
                'marque' => 'Samsung',
                'categorie' => 'ssd',
                'image' => 'Samsung 980 PRO 1TB.png',
                'url_fabricant' => 'https://www.samsung.com',
                'specs' => [
                    'Type : SSD NVMe M.2 2280',
                    'Capacité : 1 To',
                    'Interface : PCIe 4.0 x4',
                    'Lecture séquentielle : 7000 Mo/s',
                    'Écriture séquentielle : 5000 Mo/s',
                    'NAND : V-NAND TLC 3 bits Samsung',
                    'Garantie : 5 ans',
                    'Description : Le Samsung 980 PRO est un SSD NVMe PCIe 4.0 haut de gamme reconnu pour sa fiabilité et ses performances constantes. Grâce au contrôleur maison et à la mémoire V-NAND Samsung, il offre des transferts ultra-rapides adaptés au gaming intensif, à la création vidéo et aux charges de travail professionnelles.',

                ],
            ],
            [
                'cle' => 'kingston-kc3000',
                'nom' => 'Kingston KC3000',
                'marque' => 'Kingston',
                'categorie' => 'ssd',
                'image' => 'Kingston KC3000.png',
                'url_fabricant' => 'https://www.kingston.com',
                'specs' => [
                    'Type : SSD NVMe M.2 2280',
                    'Capacité : 1 To (jusqu\'à 4 To)',
                    'Interface : PCIe 4.0 x4',
                    'Lecture séquentielle : 7000 Mo/s',
                    'Écriture séquentielle : 6000 Mo/s',
                    'Contrôleur : Phison E18',
                    'Garantie : 5 ans',
                    'Description : Le KC3000 est le SSD haut de gamme de Kingston, construit autour du contrôleur Phison E18 pour exploiter pleinement le PCIe 4.0. Avec des vitesses de lecture parmi les plus élevées du marché, il s\'adresse aux professionnels et aux enthusiasts qui ne veulent aucun compromis sur les temps de chargement et de transfert.',

                ],
            ],

            // ======== MOTHERBOARDS ========
            [
                'cle' => 'asrock-b650m-pro-rs',
                'nom' => 'ASRock B650M Pro RS',
                'marque' => 'ASRock',
                'categorie' => 'motherboard',
                'image' => 'ASRock B650M Pro RS.png',
                'url_fabricant' => 'https://www.asrock.com',
                'specs' => [
                    'Format : Micro-ATX',
                    'Socket : AM5',
                    'Chipset : AMD B650',
                    'Mémoire : 4× DDR5, jusqu\'à 192 Go',
                    'Slots M.2 : 2× PCIe 4.0',
                    'USB : USB 3.2 Gen2 Type-C',
                    'Réseau : 2.5 GbE + Wi-Fi 6',
                    'Description : Carte mère Micro-ATX budget-friendly sur socket AM5, idéale pour une build AMD Ryzen 7000/9000 compacte et économique. Malgré son positionnement entrée de gamme, elle propose le Wi-Fi, des slots M.2 rapides et supporte la DDR5 jusqu\'à hautes fréquences — un excellent point de départ sur la plateforme moderne d\'AMD.',

                ],
            ],
            [
                'cle' => 'asrock-x670e-taichi',
                'nom' => 'ASRock X670E Taichi',
                'marque' => 'ASRock',
                'categorie' => 'motherboard',
                'image' => 'ASRock X670E Taichi.png',
                'url_fabricant' => 'https://www.asrock.com',
                'specs' => [
                    'Format : ATX',
                    'Socket : AM5',
                    'Chipset : AMD X670E',
                    'Mémoire : 4× DDR5, jusqu\'à 256 Go',
                    'Slots M.2 : 4× (dont 2× PCIe 5.0)',
                    'GPU : PCIe 5.0 x16',
                    'Réseau : 10 GbE + Wi-Fi 6E',
                    'Description : Le fleuron d\'ASRock sur plateforme AM5. La X670E Taichi est une carte haut de gamme pensée pour les builders exigeants : VRM massif pour l\'overclocking des Ryzen 9, connectivité PCIe 5.0 sur les slots GPU et M.2, et une panoplie de ports USB dernière génération. Une base solide pour une build sans compromis.',

                ],
            ],
            [
                'cle' => 'asus-prime-b760-plus',
                'nom' => 'ASUS PRIME B760-PLUS',
                'marque' => 'ASUS',
                'categorie' => 'motherboard',
                'image' => 'ASUS PRIME B760-PLUS.png',
                'url_fabricant' => 'https://www.asus.com',
                'specs' => [
                    'Format : ATX',
                    'Socket : LGA1700',
                    'Chipset : Intel B760',
                    'Mémoire : 4× DDR5, jusqu\'à 192 Go',
                    'Slots M.2 : 3× PCIe 4.0',
                    'USB : USB 3.2 Gen2 Type-C en façade',
                    'Réseau : 2.5 GbE',
                    'Description : Carte mère ATX Intel LGA1700 accessible et bien équipée. La PRIME B760-PLUS cible les builds Intel Core 12e/13e/14e génération à budget maîtrisé. Elle propose un bon nombre de ports USB, plusieurs slots M.2 et une alimentation processeur solide pour les CPU jusqu\'au i7 sans overclocking.',

                ],
            ],
            [
                'cle' => 'asus-rog-strix-b650e',
                'nom' => 'ASUS ROG STRIX B650-E Gaming WiFi',
                'marque' => 'ASUS',
                'categorie' => 'motherboard',
                'image' => 'ASUS ROG STRIX B650-E Gaming WiFi.png',
                'url_fabricant' => 'https://www.asus.com',
                'specs' => [
                    'Format : ATX',
                    'Socket : AM5',
                    'Chipset : AMD B650E',
                    'Mémoire : 4× DDR5, jusqu\'à 256 Go',
                    'Slots M.2 : 4× PCIe 4.0',
                    'GPU : PCIe 5.0 x16',
                    'Réseau : 2.5 GbE + Wi-Fi 6E',
                    'Description : La ROG STRIX B650-E est la carte gaming haut de gamme d\'ASUS sur chipset B650E. Elle offre des fonctionnalités habituellement réservées au X670E — PCIe 5.0 sur le slot GPU, VRM robuste pour l\'overclocking des Ryzen 9 — dans un package ROG au design soigné et à l\'éclairage ARGB personnalisable.',

                ],
            ],
            [
                'cle' => 'asus-tuf-x670e-plus',
                'nom' => 'ASUS TUF Gaming X670E-PLUS',
                'marque' => 'ASUS',
                'categorie' => 'motherboard',
                'image' => 'ASUS TUF Gaming X670E-PLUS.png',
                'url_fabricant' => 'https://www.asus.com',
                'specs' => [
                    'Format : ATX',
                    'Socket : AM5',
                    'Chipset : AMD X670E',
                    'Mémoire : 4× DDR5, jusqu\'à 256 Go',
                    'Slots M.2 : 4× (dont 1× PCIe 5.0)',
                    'GPU : PCIe 5.0 x16',
                    'Réseau : 2.5 GbE + Wi-Fi 6E',
                    'Description : La gamme TUF d\'ASUS est synonyme de robustesse et de fiabilité à long terme. La X670E-PLUS apporte la connectivité haut de gamme du chipset X670E — PCIe 5.0, DDR5 hautes fréquences, USB4 — dans un boîtier certifié résistant à la chaleur, à l\'humidité et aux surtensions. Un choix durable pour une build AMD performante.',

                ],
            ],
            [
                'cle' => 'gigabyte-b650-aorus-elite',
                'nom' => 'Gigabyte B650 AORUS Elite AX',
                'marque' => 'Gigabyte',
                'categorie' => 'motherboard',
                'image' => 'Gigabyte B650 AORUS Elite AX.png',
                'url_fabricant' => 'https://www.gigabyte.com',
                'specs' => [
                    'Format : ATX',
                    'Socket : AM5',
                    'Chipset : AMD B650',
                    'Mémoire : 4× DDR5, jusqu\'à 192 Go',
                    'Slots M.2 : 4× PCIe 4.0',
                    'VRM : 16+2+2 phases',
                    'Réseau : 2.5 GbE + Wi-Fi 6E',
                    'Description : Un excellent équilibre entre prix et fonctionnalités dans la gamme AORUS de Gigabyte. La B650 Elite AX propose un VRM 16+2+2 phases sérieux, le Wi-Fi 6E intégré, plusieurs slots M.2 thermiquement blindés et une compatibilité DDR5 étendue — le tout dans un habillage noir élégant avec touches RGB.',
                ],
            ],
            [
                'cle' => 'msi-mag-b650-tomahawk',
                'nom' => 'MSI MAG B650 Tomahawk WiFi',
                'marque' => 'MSI',
                'categorie' => 'motherboard',
                'image' => 'MSI MAG B650 Tomahawk WiFi.png',
                'url_fabricant' => 'https://www.msi.com',
                'specs' => [
                    'Format : ATX',
                    'Socket : AM5',
                    'Chipset : AMD B650',
                    'Mémoire : 4× DDR5, jusqu\'à 192 Go',
                    'Slots M.2 : 3× PCIe 4.0',
                    'VRM : 14+2+1 phases',
                    'Réseau : 2.5 GbE + Wi-Fi 6E',
                    'Description : La Tomahawk est l\'une des cartes les plus populaires du marché AMD, et pour cause. La MAG B650 Tomahawk WiFi offre un VRM solide pour les Ryzen 7 et 9, une connectivité complète avec Wi-Fi 6E et 2.5 GbE, et une compatibilité mémoire exemplaire testée sur des centaines de kits DDR5.',

                ],
            ],
            [
                'cle' => 'msi-mpg-z790-carbon',
                'nom' => 'MSI MPG Z790 Carbon WiFi',
                'marque' => 'MSI',
                'categorie' => 'motherboard',
                'image' => 'MSI MPG Z790 Carbon WiFi.png',
                'url_fabricant' => 'https://www.msi.com',
                'specs' => [
                    'Format : ATX',
                    'Socket : LGA1700',
                    'Chipset : Intel Z790',
                    'Mémoire : 4× DDR5, jusqu\'à 192 Go',
                    'Slots M.2 : 5× (dont 1× PCIe 5.0)',
                    'VRM : 20+1+1 phases',
                    'Réseau : 2.5 GbE + Wi-Fi 6E',
                    'Description : La Z790 Carbon WiFi est la carte Intel haut de gamme de MSI dans la gamme MPG. Son design carbone texturé est reconnaissable entre tous, et ses specs ne déçoivent pas : VRM 20+1+1 phases pour overclocker les i9 en toute sérénité, PCIe 5.0, DDR5 rapide et une connectivité USB exhaustive en façade comme en panneau arrière.',

                ],
            ],
            [
                'cle' => 'msi-pro-b760m-wifi',
                'nom' => 'MSI PRO B760M-A WiFi',
                'marque' => 'MSI',
                'categorie' => 'motherboard',
                'image' => 'MSI PRO B760M-A WiFi.png',
                'url_fabricant' => 'https://www.msi.com',
                'specs' => [
                    'Format : Micro-ATX',
                    'Socket : LGA1700',
                    'Chipset : Intel B760',
                    'Mémoire : 4× DDR5, jusqu\'à 192 Go',
                    'Slots M.2 : 2× PCIe 4.0',
                    'Sortie vidéo : 1× DisplayPort (iGPU)',
                    'Réseau : 2.5 GbE + Wi-Fi 6',
                    'Description : Carte mère Micro-ATX Intel compacte et abordable pour les petites builds sans compromis sur l\'essentiel. La PRO B760M-A WiFi intègre le Wi-Fi 6, deux slots M.2 PCIe 4.0 et une sortie DisplayPort pour le GPU intégré Intel — idéale pour un PC compact bureautique ou gaming d\'entrée de gamme.',

                ],
            ],
        ];

     foreach ($produits as $p) {

    // Convertir specs en JSON
    $p['specs'] = json_encode($p['specs']);

    // Trouver la catégorie (insensible à la casse)
    $cat = \App\Models\Categorie::whereRaw('LOWER(Intitule) = LOWER(?)', [$p['categorie']])->first();
    $p['categories_id'] = $cat ? $cat->id : 1;

    // Trouver le fabricant (insensible à la casse)
    $fab = \App\Models\Fabricant::whereRaw('LOWER(nom) = LOWER(?)', [$p['marque']])->first();
    $p['fabricants_id'] = $fab ? $fab->id : 1;

    // Créer le composant
    Composant::create($p);
}
    }
}
    
