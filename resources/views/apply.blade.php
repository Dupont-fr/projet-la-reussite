<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="{{asset('css/style.css')}}" rel="stylesheet" media="all" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <title> Application de restaurant</title>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> LaReussite </div>
        <nav class="navbar">
            <a href="{{route('index')}}"> Acceuil </a>
            <a href="{{route('index')}}#review"> Revues </a>
            <a href="{{route('menu')}}"> Menu </a>
            <a href="{{ route('reserve')}}"> Reservation </a>
            <a href="{{route('order')}}"> Commande </a>
            <a href="#" class="active"> Postuler </a>
        </nav>
        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
        </div>
    </header>
    <br><br><br><br>
    <section class="submit" id="apply">
        <h3 class="sub-heading"> Postuler </h3>
        <h1 class="heading"> Remplir votre application ici </h1>
        <form action="{{ route('apply.store') }}" method="post">
            @csrf
            <h3> Informations personnelles </h3>
            <div class="input-box">
                <div class="input">
                    <span> Votre nom : </span>
                    <input type="text" name="nom" id="nom" placeholder="Nom" minlength="2" required>
                </div>
                <div class="input">
                    <span> Votre prenom : </span>
                    <input type="text" name="prenom" id="prenom" placeholder="Prenom" minlength="2" required>
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Votre age : </span>
                    <input type="number" name="age" id="age" placeholder="Age" min="18" required>
                </div>
                <div class="input">
                    <span> Date de naissance : </span>
                    <input type="date" name="date" id="date" required>
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Votre ville : </span>
                    <input type="text" name="ville" id="ville" placeholder="Ville" required>
                </div>
                <div class="input">
                    <span> Votre adresse : </span>
                    <input type="text" name="adresse" id="adresse" placeholder="Adresse" required>
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Adresse email : </span>
                    <input type="email" name="email" id="email" placeholder="nom@exemple.com" required>
                </div>
                <div class="input">
                    <span> Mot de passe : </span>
                    <input type="password" name="password" id="password" placeholder="Mot de passe" required>
                </div>
            </div>
            <br><br>
            <h3> Informations d'emploi </h3>
            <div class="input-box">
                <div class="input">
                    <span> Dans quel departement souhaitez-vous travailler? </span>
                    <div class="input1">
                        <label><span> Serveur </span><input type="radio" name="departement" id="serveur" value="serveur" checked="checked"></label>
                        <label><span> Cuisinier </span><input type="radio" name="departement" id="cuisinier" value="cuisinier"></label>
                        <label><span> Nettoyage </span><input type="radio" name="departement" id="nettoyage" value="nettoyage"></label>
                        <label><span> Vaisseile </span><input type="radio" name="departement" id="vaisseile" value="vaisseile"></label>
                        <label><span> Livraison </span><input type="radio" name="departement" id="livreur" value="livreur"></label>
                        <label><span> Caissier </span><input type="radio" name="departement" id="caissier" value="caissier"></label>
                    </div>
                </div>
            </div><br>
            <div class="input-box">
                <div class="input">
                    <span> Avez-vous d'experience? </span>
                    <div class="input1">
                        <label><span> Oui </span><input type="radio" id="oui" name="experience" value="oui" checked="checked"></label>
                        <label><span> Non </span><input type="radio" id="non" name="experience" value="non"></label>
                    </div>
                </div>
            </div><br>
            <div class="input-box">
                <div class="input">
                    <span> Si oui, ou avez-vous travaille? </span>
                    <textarea name="travail" rows="10" cols="30" placeholder="Repondez ici"></textarea>
                </div>
                <div class="input">
                    <span> Que devons-nous esperer de vous? </span>

                    <textarea name="description" rows="10" cols="30" placeholder="Auplus 500 caracteres" maxlength="500" required></textarea>
                </div>
            </div>
            <input type="submit" value="Soumettre" class="btn">
        </form>
    </section>
     <section class="footer">
            <div class="box-container">
                <div class="box">
                    <h3> Liens Rapides </h3>
                    <a href="#"> Acceuil </a>
                    <a href="#review"> Revues </a>
                    <a href="{{route('menu')}}"> Menu </a>
                    <a href="{{route('reserve')}}"> Reservation </a>
                    <a href="{{route('order')}}"> Commander </a>
                    <a href="{{route('apply')}}"> Postuler </a>
                </div>
                <div class="box">
                <h3> Localisations </h3>
                <a href="#">
                    <i class="fas fa-map-marker-alt"></i>
                    Yaounde </a>
                <a href="#">
                    <i class="fas fa-map-marker-alt"></i>
                     Dschang </a>
                <a href="#">
                    <i class="fas fa-map-marker-alt"></i>
                     Douala </a>
                <a href="#">
                    <i class="fas fa-map-marker-alt"></i>
                     Bafoussam </a>
            </div>
            <div class="box">
                <h3> Info Contact </h3>
                <a href="tel:+237 693 051 928 ">
                    <i class="fas fa-phone "></i>
                    +237 693 051 928 </a>
                <a href="tel:+237 693 051 928 ">
                    <i class="fas fa-phone "></i>
                     +237 674 398 804 </a>
                <a href="mailto:ismaeljiongo286@gmail.com">
                    <i class="fas fa-envelope "></i>
                     ismaeljiongo286@gmail.com </a>
                <a href="mailto: franctalla013@gmail.com">
                     <i class="fas fa-envelope "></i>
                    franctalla013@gmail.com</a>
                <a href="#">
                    <i class="fas fa-map-marker-alt"></i>
                     Dschang, Cameroon - Uds </a>
            </div>
        </div>
            <div class="box1">
                <h3> Nous Suivre </h3>
                <div class="wrapper1">
                    <div class="button" id="button1">
                        <div class="icons">
                            <i class="fab fa-facebook-f"></i>
                        </div>
                        <span>Facebook</span>
                    </div>
                </div>
                <div class="wrapper1">
                    <div class="button" id="button2">
                        <div class="icons">
                            <i class="fab fa-twitter"></i>
                        </div>
                        <span>Twitter</span>
                    </div>
                </div>
                <div class="wrapper1">
                    <div class="button" id="button3">
                        <div class="icons">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <span>Instagram</span>
                    </div>
                </div>
                <div class="wrapper1">
                    <div class="button" id="button4">
                        <a href="https://wa.me/237693051928" target="_blank">
                           <div class="icons">
                            <i class="fab fa-whatsapp"></i>
                         </div>
                          <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
            <footer>
                <p class="copyright">&copy; 2025-LA REUSSITE</p>
                <a href="{{route('droits')}}" class="cgv">Tous droits reservés</a>
            </footer>
            </section>
        <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
        <script src="{{asset('js/script.js')}}"></script>
    </body>
</html>
