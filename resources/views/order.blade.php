<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{asset('css/style.css')}}" rel="stylesheet" media="all" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <title> Order </title>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> LaReussite </div>
        <nav class="navbar">
            <a href="{{route('index')}}"> Acceuil </a>
            <a href="{{route('review')}}#review"> Revues </a>
            <a href="{{route('menu')}}"> Menu </a>
            <a href="{{route('reserve')}}"> Reservation </a>
            <a href="#" class="active"> Commande </a>
            <a href="{{route('apply')}}"> Postuler </a>
        </nav>
        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
        </div>
    </header>
    <br><br><br><br>
    <section class="submit" id="order">
        <h3 class="sub-heading"> Commander Maintenant </h3>
        <h1 class="heading"> Facile et Rapide </h1>
        <form id="commande" action="{{route('order.store')}}" method="post">
            @csrf
            <div class="input-box">
                <div class="input">
                    <span> Votre Nom :</span>
                    <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" required>
                </div>
                <div class="input">
                    <span> Votre Numero de Telephone :</span>
                    <input type="text" name="telephone" id="telephone" placeholder="Votre numero de telephone" required>
                </div>
            </div>
            <div class="input-box" id="input-box2">
                <div class="input">
                    <span> Votre commande :</span>
                    <input type="text" name="commande" id="commande" placeholder="Entrez votre commande" required>
                </div>
                <div class="input">
                    <span> Commande Additionnel :</span>
                    <input type="text" name="commande1" id="commande1" placeholder="Commande additionnel">
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Combien de Plats/Bouteilles :</span>
                    <input type="number" name="quantite" id="quantite" placeholder="Nombre de plats/bouteilles" required>
                </div>
                <div class="input">
                    <span> Date et heure :</span>
                    <input type="datetime-local" name="date_heure" id="date_heure">
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Votre Adresse :</span>
                    <textarea name="adresse" id="adresse" placeholder="Entrez votre adresse" id="adresse" cols="30" rows="10" required></textarea>
                </div>
                <div class="input">
                    <span> Commentaire :</span>
                    <textarea name="commentaire"  placeholder="Vous pouvez donner des additions et des specifications a votre commande ici"
                     id="commentaire" cols="30" rows="10"></textarea>
                </div>
            </div>
            <input type="submit" value="Envoyer" class="btn">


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
                <h3> Locations </h3>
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
        <script src="{{asset('script.js')}}"></script>
    </body>
</html>
