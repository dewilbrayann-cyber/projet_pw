<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel = "stylesheet" href = "footer.css">
</head>
<body>
    
<footer class="footer">
    <section id="section">
        
 
    <div class="footer-section">
        <img src="dshardwarer2.png" alt="" id="img">
        <p>Le catalogue pour appendre <br> plus sur les composants  <br>electronique pour ordinateur</p>
   </div> 
   <div class="footer-section">
        <h3>Navigation</h3>
        <ul>
            <li><a href = "{{ route('accueil') }}" >Accueil</a></li>
            <li><a href = "{{ route('composants') }}">Produit</a></li>
            <li><a  href = "{{ route('FAQ') }}">FAQ</a></li>
            <li><a  href = "{{ route('about') }}">A propos</a></li>
        </ul>
   </div>      
    </div>
    <div class="footer-section">
       <h3>Support</h3>
       <ul>
       <li><a  href = "{{ route('FAQ') }}">Aide</a></li>
       <li><a href="#">Condition</a></li>
       </ul>
    </div>
    <div class="footer-section">
        <h3>Contact</h3>
        <p>Dschang Cameroun</p>
        <p>dewilbrayann@gmail.com</p>
        <p>+237 681 54 61 18</p>
    </div>
    </section>
    <div class="footer-bottom">
        <p>&copy; 2026 MLID.UniveDschang Tous droits réservés</p>
    </div>
 
    
</footer>
    
</body>
</html>
