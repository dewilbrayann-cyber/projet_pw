

function displayGPU(){
    document.getElementById("gpubtn").style.color = "red";
    document.getElementById("gpubtn").style.borderColor = "red";
    document.getElementById("gpubtn").style.textShadow = "0px 0px 7px rgb(255, 80, 80)";
    document.getElementById("cpubtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("cpubtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("rambtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("rambtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("diskbtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("diskbtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("mbbtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("mbbtn").style.borderColor = "rgb(97, 91, 122)";
    hideAllButGPU();
}

function hideAllButGPU(){
    document.getElementById("gpu").style.display = "flex";
    document.getElementById("sub-heading-gpu").style.display = "block";

    document.getElementById("cpu").style.display = "none";
    document.getElementById("sub-heading-cpu").style.display = "none";

    document.getElementById("ram").style.display = "none";
    document.getElementById("sub-heading-ram").style.display = "none";

    document.getElementById("disk").style.display = "none";
    document.getElementById("sub-heading-disk").style.display = "none";

    document.getElementById("motherboard").style.display = "none";
    document.getElementById("sub-heading-mb").style.display = "none";
}

function displayCPU(){
    document.getElementById("cpubtn").style.color = "red";
    document.getElementById("cpubtn").style.borderColor = "red";
    document.getElementById("cpubtn").style.textShadow = "0px 0px 7px rgb(255, 80, 80)";
    document.getElementById("gpubtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("gpubtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("rambtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("rambtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("diskbtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("diskbtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("mbbtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("mbbtn").style.borderColor = "rgb(97, 91, 122)";
    hideAllButCPU();
}

function hideAllButCPU(){
    document.getElementById("cpu").style.display = "flex";
    document.getElementById("sub-heading-cpu").style.display = "block";

    document.getElementById("gpu").style.display = "none";
    document.getElementById("sub-heading-gpu").style.display = "none";

    document.getElementById("ram").style.display = "none";
    document.getElementById("sub-heading-ram").style.display = "none";

    document.getElementById("disk").style.display = "none";
    document.getElementById("sub-heading-disk").style.display = "none";

    document.getElementById("motherboard").style.display = "none";
    document.getElementById("sub-heading-mb").style.display = "none";
}

function displayRAM(){
    document.getElementById("rambtn").style.color = "red";
    document.getElementById("rambtn").style.borderColor = "red";
    document.getElementById("rambtn").style.textShadow = "0px 0px 7px rgb(255, 80, 80)";
    document.getElementById("gpubtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("gpubtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("cpubtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("cpubtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("diskbtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("diskbtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("mbbtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("mbbtn").style.borderColor = "rgb(97, 91, 122)";
    hideAllButRAM(); 
}

function hideAllButRAM(){
    document.getElementById("ram").style.display = "flex";
    document.getElementById("sub-heading-ram").style.display = "block";

    document.getElementById("gpu").style.display = "none";
    document.getElementById("sub-heading-gpu").style.display = "none";

    document.getElementById("cpu").style.display = "none";
    document.getElementById("sub-heading-cpu").style.display = "none";

    document.getElementById("disk").style.display = "none";
    document.getElementById("sub-heading-disk").style.display = "none";

    document.getElementById("motherboard").style.display = "none";
    document.getElementById("sub-heading-mb").style.display = "none";
}

function displayDisk(){
    document.getElementById("diskbtn").style.color = "red";
    document.getElementById("diskbtn").style.borderColor = "red";
    document.getElementById("diskbtn").style.textShadow = "0px 0px 7px rgb(255, 80, 80)";
    document.getElementById("gpubtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("gpubtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("cpubtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("cpubtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("rambtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("rambtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("mbbtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("mbbtn").style.borderColor = "rgb(97, 91, 122)";
    hideAllButDisk();
}

function hideAllButDisk(){
    document.getElementById("disk").style.display = "flex";
    document.getElementById("sub-heading-disk").style.display = "block";

    document.getElementById("gpu").style.display = "none";
    document.getElementById("sub-heading-gpu").style.display = "none";

    document.getElementById("cpu").style.display = "none";
    document.getElementById("sub-heading-cpu").style.display = "none";

    document.getElementById("ram").style.display = "none";
    document.getElementById("sub-heading-ram").style.display = "none";

    document.getElementById("motherboard").style.display = "none";
    document.getElementById("sub-heading-mb").style.display = "none";
}

function displayMB(){
    document.getElementById("mbbtn").style.color = "red";
    document.getElementById("mbbtn").style.borderColor = "red";
    document.getElementById("mbbtn").style.textShadow = "0px 0px 7px rgb(255, 80, 80)";
    document.getElementById("gpubtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("gpubtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("cpubtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("cpubtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("rambtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("rambtn").style.borderColor = "rgb(97, 91, 122)";
    document.getElementById("diskbtn").style.color = "rgb(209, 209, 209)";
    document.getElementById("diskbtn").style.borderColor = "rgb(97, 91, 122)";
    hideAllButMB();
}

function hideAllButMB(){
    document.getElementById("motherboard").style.display = "flex";
    document.getElementById("sub-heading-mb").style.display = "block";

    document.getElementById("gpu").style.display = "none";
    document.getElementById("sub-heading-gpu").style.display = "none";

    document.getElementById("cpu").style.display = "none";
    document.getElementById("sub-heading-cpu").style.display = "none";

    document.getElementById("ram").style.display = "none";
    document.getElementById("sub-heading-ram").style.display = "none";

    document.getElementById("disk").style.display = "none";
    document.getElementById("sub-heading-disk").style.display = "none";
}

//Modale

const productData = {
    // -------- CPU --------
    "i9-14900k": {
        name: "Intel Core i9-14900K", brand: "Intel",
        img: "Intel Core i9-14900K.png",
        specs: ["Architecture : Raptor Lake Refresh", "Boost : jusqu'à 6.0 GHz", "Cœurs / Threads : 24 / 32", "Cache L3 : 36 Mo", "TDP : 125W / 253W (MTP)", "Socket : LGA1700", "Mémoire : DDR4 / DDR5"]
    },
    "ryzen9-7950x": {
        name: "AMD Ryzen 9 7950X", brand: "AMD",
        img: "AMD Ryzen 9 7950X.png",
        specs: ["Architecture : Zen 4", "Boost : jusqu'à 5.7 GHz", "Cœurs / Threads : 16 / 32", "Cache L3 : 64 Mo", "TDP : 170W", "Socket : AM5", "Mémoire : DDR5"]
    },
    "i7-14700k": {
        name: "Intel Core i7-14700K", brand: "Intel",
        img: "Intel Core i7-14700K.png",
        specs: ["Architecture : Raptor Lake Refresh", "Boost : jusqu'à 5.6 GHz", "Cœurs / Threads : 20 / 28", "Cache L3 : 33 Mo", "TDP : 125W / 253W (MTP)", "Socket : LGA1700", "Mémoire : DDR4 / DDR5"]
    },
    "ryzen7-7800x3d": {
        name: "AMD Ryzen 7 7800X3D", brand: "AMD",
        img: "AMD Ryzen 7 7800X3D.png",
        specs: ["Architecture : Zen 4 + 3D V-Cache", "Boost : jusqu'à 5.0 GHz", "Cœurs / Threads : 8 / 16", "Cache L3 : 96 Mo (3D V-Cache)", "TDP : 120W", "Socket : AM5", "Mémoire : DDR5"]
    },
    "i5-14600k": {
        name: "Intel Core i5-14600K", brand: "Intel",
        img: "Intel Core i5-14600K.webp",
        specs: ["Architecture : Raptor Lake Refresh", "Boost : jusqu'à 5.3 GHz", "Cœurs / Threads : 14 / 20", "Cache L3 : 24 Mo", "TDP : 125W / 181W (MTP)", "Socket : LGA1700", "Mémoire : DDR4 / DDR5"]
    },
    "ryzen7-7700x": {
        name: "AMD Ryzen 7 7700X", brand: "AMD",
        img: "AMD Ryzen 7 7700X.png",
        specs: ["Architecture : Zen 4", "Boost : jusqu'à 5.4 GHz", "Cœurs / Threads : 8 / 16", "Cache L3 : 32 Mo", "TDP : 105W", "Socket : AM5", "Mémoire : DDR5"]
    },
    "i5-14400": {
        name: "Intel Core i5-14400", brand: "Intel",
        img: "Intel Core i5-14400.webp",
        specs: ["Architecture : Raptor Lake Refresh", "Boost : jusqu'à 4.7 GHz", "Cœurs / Threads : 10 / 16", "Cache L3 : 20 Mo", "TDP : 65W / 148W (MTP)", "Socket : LGA1700", "Mémoire : DDR4 / DDR5"]
    },
    "ryzen5-7600x": {
        name: "AMD Ryzen 5 7600X", brand: "AMD",
        img: "AMD Ryzen 5 7600X.png",
        specs: ["Architecture : Zen 4", "Boost : jusqu'à 5.3 GHz", "Cœurs / Threads : 6 / 12", "Cache L3 : 32 Mo", "TDP : 105W", "Socket : AM5", "Mémoire : DDR5"]
    },
    "i3-14100": {
        name: "Intel Core i3-14100", brand: "Intel",
        img: "Intel Core i3-14100.webp",
        specs: ["Architecture : Raptor Lake Refresh", "Boost : jusqu'à 4.7 GHz", "Cœurs / Threads : 4 / 8", "Cache L3 : 12 Mo", "TDP : 60W / 110W (MTP)", "Socket : LGA1700", "Mémoire : DDR4 / DDR5"]
    },
    "ryzen5-9600x": {
        name: "AMD Ryzen 5 9600X", brand: "AMD",
        img: "AMD Ryzen 5 9600X.png",
        specs: ["Architecture : Zen 5", "Boost : jusqu'à 5.4 GHz", "Cœurs / Threads : 6 / 12", "Cache L3 : 32 Mo", "TDP : 65W", "Socket : AM5", "Mémoire : DDR5"]
    },
    "ryzen9-9950x3d": {
        name: "AMD Ryzen 9 9950X3D", brand: "AMD",
        img: "AMD Ryzen 9 9950X3D.png",
        specs: ["Architecture : Zen 5 + 3D V-Cache", "Boost : jusqu'à 5.7 GHz", "Cœurs / Threads : 16 / 32", "Cache L3 : 128 Mo (3D V-Cache)", "TDP : 170W", "Socket : AM5", "Mémoire : DDR5"]
    },
    "ryzen7-9800x3d": {
        name: "AMD Ryzen 7 9800X3D", brand: "AMD",
        img: "AMD Ryzen 7 9800X3D.png",
        specs: ["Architecture : Zen 5 + 3D V-Cache", "Boost : jusqu'à 5.7 GHz", "Cœurs / Threads : 8 / 16", "Cache L3 : 96 Mo (3D V-Cache)", "TDP : 120W", "Socket : AM5", "Mémoire : DDR5"]
    },


   

    // -------- GPU --------
    "rtx-4090": {
        name: "NVIDIA GeForce RTX 4090",
        brand: "NVIDIA",
        img: "NVIDIA GeForce RTX 4090.png",
        specs: [
            "Architecture : Ada Lovelace",
            "VRAM : 24 Go GDDR6X",
            "Fréquence boost : 2520 MHz",
            "CUDA Cores : 16 384",
            "TDP : 450W",
            "Interface : PCIe 4.0 x16",
            "Connecteurs : 3× DP 1.4a, 1× HDMI 2.1"
        ]
    },
    

    // -------- RAM --------
    "corsair-vengeance-ddr5": {
        name: "Corsair Vengeance DDR5 32GB",
        brand: "Corsair",
        img: "Corsair Vengeance DDR5 32GB.png",
        specs: [
            "Type : DDR5",
            "Capacité : 32 Go (2× 16 Go)",
            "Fréquence : 6000 MHz",
            "Latence : CL36",
            "Tension : 1.35V",
            "Profil XMP 3.0 supporté"
        ]
    },
    // ...
};

/*

function ouvrirModale(productKey) {
    const p = productData[productKey];
     //vérifie si le produit existe

    document.getElementById("modal-name").textContent = p.name; // récupère le nom du produit et l'affiche dans la fenêtre odale
    document.getElementById("modal-brand").textContent = p.brand; // récupère le nom de la marque et boom
    document.getElementById("modal-img").src = p.img; //affiche l'image associée

    const ul = document.getElementById("modal-specs"); // récupère l'élément html où la liste sera affichée
    ul.innerHTML = ""; //vide l'élément html représenté par "modal-specs"
    p.specs.forEach(spec => { //parcoure les specs du produit
        const li = document.createElement("li"); //crée les li
        li.textContent = spec; //donne à un li un élément de specs [spec]
        ul.appendChild(li); //append
    });

    document.getElementById("modal-overlay").classList.add("active"); //active le "active" dans le css
    document.body.style.overflow = "hidden"; //empêche le scroll de la page quand la modale est ouverte
}

function fermerModale() {
    document.getElementById("modal-overlay").classList.remove("active"); //désactive le "active" dans le css
    document.body.style.overflow = ""; //rétablit le scroll
}

// Fermer avec Échap
document.addEventListener("keydown", e => {
    if (e.key === "Escape") fermerModale();
});

*/

//Pour la batte de recherche

document.getElementById('searchbar').addEventListener('input', function () {
    const query = this.value.toLowerCase().trim(); 

    // Afficher toutes les sections si recherche non vide
    if (query.length > 0) {
        ['cpu','gpu','ram'].forEach(id => {
            document.getElementById(id).style.display = 'flex'; 
            document.getElementById('sub-heading-' + id).style.display = 'block'; 
        });
    }

    // Filtrer chaque boîte
    document.querySelectorAll('.box').forEach(box => { 
        const nom = box.querySelector('.innerbox1-1-1 p').textContent.toLowerCase(); 
        box.style.display = nom.includes(query) ? 'flex' : 'none'; 
    });

    // Cacher les sections vides
    ['cpu','gpu','ram'].forEach(id => {
        const section = document.getElementById(id);
        const visibles = [...section.querySelectorAll('.box')]
            .filter(b => b.style.display !== 'none');
        const heading = document.getElementById('sub-heading-' + id);
        if (visibles.length === 0) {
            section.style.display = 'none';
            heading.style.display = 'none';
        }
    });

    // Si recherche vide, revenir à l'état par défaut (CPU affiché)
    if (query.length === 0) {
        displayCPU();
    }
});

function ouvrirSite(lien){
    window.open(lien, '_blank');
}

async function ouvrirModale(cle) {

    // 1. Appel à l'API Laravel
    const response = await fetch(`/api/products/${cle}`);
    // "await" = on attend que le serveur réponde avant de continuer


    // 2. Conversion de la réponse en objet JS
    const p = await response.json();
    // p contient maintenant : { id, cle, nom, marque, categorie, image, specs, ... }

    // 3. Injection dans la modale
    document.getElementById("modal-name").textContent  = p.nom;
    document.getElementById("modal-brand").textContent = p.marque;
    document.getElementById("modal-img").src = `/${p.image}`;

    // 4. p.specs est un tableau (Laravel l'a converti depuis le JSON)
    const ul = document.getElementById("modal-specs");
    ul.innerHTML = "";

    p.specs.forEach(spec => {
        const li = document.createElement("li");
        li.textContent = spec;
        ul.appendChild(li);
    });

    // 5. Affichage de la modale
    document.getElementById("modal-overlay").classList.add("active");
    document.body.style.overflow = "hidden";
}

function fermerModale() {
    document.getElementById("modal-overlay").classList.remove("active"); //désactive le "active" dans le css
    document.body.style.overflow = ""; //rétablit le scroll
}

// Fermer avec Échap
document.addEventListener("keydown", e => {
    if (e.key === "Escape") fermerModale();
});
