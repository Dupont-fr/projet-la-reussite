<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="{{asset('css/style.css')}}" rel="stylesheet" media="all" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <title> Reservations </title>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> LaReussite </div>
        <nav class="navbar">
            <a href="{{route('index')}}"> Acceuil </a>
            <a href="{{route('index')}}#review"> Revues </a>
            <a href="{{route('menu')}}"> Menu </a>
            <a href="#" class="active"> Reservation </a>
            <a href="{{route('order')}}"> Commande </a>
            <a href="{{route('apply')}}"> Postuler </a>
        </nav>
        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
        </div>
    </header>
    <br><br><br><br>
    <section class="submit" id="reserve">
        <h3 class="sub-heading"> Section de Reservation </h3>
        <h1 class="heading"> Faites vos Reservations ici </h1>
        <form action="{{route('payement')}}" method="get">
            @csrf
            <div class="input-box">
                <div class="input">
                    <span class="span"> Choisissez votre type de reservation </span>
                    <div class="input1">
                        <label><span> Table </span><input type="radio" id="table" name="reservation" value="table" checked="checked"></label>
                        <label><span> Salle </span><input type="radio" id="salle" name="reservation" value="salle"></label>
                    </div>
                </div>
            </div><br>
            <span class="span"> Si vous avez choisi la table </span>
            <div class="input-box">
                <div class="input">
                    <span>choisissez votre section </span>
                    <div class="input1">
                        <label><span> Normale </span><input type="radio" id="normal" name="section" value="normale" checked="checked"></label>
                        <label><span> Classique </span><input type="radio" id="classique" name="section" value="classique"></label>
                        <label><span> VIP </span><input type="radio" id="vip" name="section" value="vip"></label>
                    </div>
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Votre Nom : </span>
                    <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" minlength="2" required>
                </div>
                <div class="input">
                    <span> Votre Numero de Telephone : </span>
                    <input type="text" name="telephone" id="telephone" placeholder="Entrez votre numero de telephone" minlength="2" required>
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Votre commande :</span>
                    <input type="text" name="commande" id="commande" placeholder="Entrez votre commande">
                </div>
                <div class="input">
                    <span> Date et heure :</span>
                    <input type="datetime-local">
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Nombre de Tables : </span>
                    <input type="number" name="table" id="table" placeholder="Auplus 5 tables" min="1" max="5" required>
                </div>
                <div class="input">
                    <span> Nombre de personnes par table : </span>
                    <input type="number" name="personne" id="personne" placeholder="Auplus 4 personnes" min="1" max="4" required>
                </div>
            </div><br>
            <span class="span"> Si vous avez choisi la Salle </span>
            <div class="input-box">
                <div class="input">
                    <span> Votre Raison : </span>
                    <input type="text" name="raison" id="raison" placeholder="Entrez la raison de votre reunion/fete" minlength="2" required>
                </div>
                <div class="input">
                    <span> Votre Theme : </span>
                    <input type="text" name="theme" id="theme" placeholder="Entrez votre theme en couleur(optionnelle)">
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Nombre de Tables : </span>
                    <input type="number" name="table" id="table" placeholder="Auplus 50 tables" min="1" max="50" required>
                </div>
                <div class="input">
                    <span> Nombre de personnes par table : </span>
                    <input type="number" name="personne" id="personne" placeholder="Auplus 6 personnes" min="1" max="6" required>
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span> Vos commandes(Repas et Boissons) :</span>
                    <textarea name="adresse" placeholder="Entrez vos commandes, chaque commande ayant sa quantite"
                    id="commande" cols="30" rows="10" required></textarea>
                </div>
                <div class="input">
                    <span> Commentaire :</span>
                    <textarea name="commentaire" placeholder="Vous pouvez donner des additions et des specifications a vos commandes ici"
                     id="commentaire" cols="30" rows="10"></textarea>
                </div>
            </div>
            <input type="submit" class="btn" value="Reserver">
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
        <script src="{{asset('js/script.js')}}"></script>
    </body>
</html>
