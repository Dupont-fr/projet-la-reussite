<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="{{asset('css/style.css')}}" rel="stylesheet" media="all" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <title> Notre Menu </title>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> LaFleur </div>
        <nav class="navbar">
            <a href="{{route('index')}}"> Acceuil </a>
            <a href="{{route('index')}}#review"> Revues </a>
            <a href="#" class="active"> Menu </a>
            <a href="{{route('reserve')}}"> Reservation </a>
            <a href="{{route('order')}}"> Commande </a>
            <a href="{{route('apply')}}"> Postuler </a>
        </nav>
        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
            <a href="{{route('order')}}" class="fas fa-shopping-cart"></a>
        </div>
    </header>
    <br><br><br><br>
    <section class="menu" id="menu">
        <h3 class="sub-heading"> Notre Menu </h3>
        <h1 class="heading"> Specialites d'Aujourd'hui </h1>
        <div class="box-container">
            <div class="box" id="chicken">
                <div class="image">
                    <img src="{{asset('images/Chicken3.jpg')}}" alt="indisponible">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Poulet </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="shawarma">
                <div class="image" >
                    <img src="{{asset('images/Shawarma1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Shawarma </h3>
                    <p> Fait avec la Viande de Boeuf ou le Poulet <br> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="cake3">
                <div class="image">
                    <img src="{{asset('images/Cake3.1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Gateaux </h3>
                    <p> Vous pouvez decrire votre gateau et preciser sa taille. <br> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                    <span class="price"> 5000FCFA </span>
                </div>
            </div>
            <div class="box" id="okok">
                <div class="image">
                    <img src="{{asset('images/Okok2.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Okok </h3>
                    <p> Fait avec du Sel ou du Sucre <br> Complements: Baton manioc, Manioc <br> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="fufu">
                <div class="image">
                    <img src="{{asset('images/Fufu2.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Couscous Legumes </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="koki">
                <div class="image">
                    <img src="{{asset('images/Koki2.png')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Koki </h3>
                    <p> Complements: Plantains murs et non-murs, Manioc<br>Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="jollof">
                <div class="image">
                    <img src="{{asset('images/Jollof1.webp')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Riz Saute </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="eru">
                <div class="image">
                    <img src="{{asset('images/Eru1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Eru </h3>
                    <p> Complements: Water fufu, Tapioca<br>Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="dg">
                <div class="image">
                    <img src="{{asset('images/DG1.1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Poulet DG </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="stew">
                <div class="image">
                    <img src="{{asset('images/Stew1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Riz Sauce-tomate </h3>
                    <p> Complements: Riz blanc, Plantains murs, Manioc, Baton Manioc<br>Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="soup">
                <div class="image">
                    <img src="{{asset('images/Soup1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Sauce d'Arachide </h3>
                    <p> Complements: Plantains murs, Riz blanc, Manioc, Baton manioc<br>Cliquer sur le bouton pour commander</p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="ndole">
                <div class="image">
                    <img src="{{asset('images/Ndole1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Ndole </h3>
                    <p> Complements: Plantains murs, Riz blanc, Manioc, Baton manioc<br>Cliquer sur le bouton pour commander</p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="spaghetti">
                <div class="image">
                    <img src="{{asset('images/Spaghetti1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Spaghetti </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="bhb">
                <div class="image">
                    <img src="{{asset('images/BHB1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Beignet Haricot </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 500FCFA </span>
                </div>
            </div>
            <div class="box" id="achu">
                <div class="image">
                    <img src="{{asset('images/Achu1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Tareau </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="pudding">
                <div class="image">
                    <img src="{{asset('images/Pudding1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Mets de Pistache </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="kwacoco">
                <div class="image">
                    <img src="{{asset('images/Kwacoco1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Kwacoco Bible </h3>
                    <p> Complements: Plantains murs et non murs, Manioc<br>Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="cake1">
                <div class="image">
                    <img src="{{asset('images/Cake1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Cup Cakes </h3>
                    <p> Aromes: Normal, Clocolat, Beure, Vanille, avec ou sans creme<br>Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Add to cart</a>
                    <span class="price"> 200FCFA </span>
                </div>
            </div>
            <div class="box" id="pie">
                <div class="image">
                    <img src="{{asset('images/Pie1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Pillie </h3>
                    <p> Remplissage: Viande de boeuf ou poisson, arche<br>Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 150FCFA </span>
                </div>
            </div>
            <div class="box" id="roll">
                <div class="image">
                    <img src="{{asset('images/Roll1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Rolles </h3>
                    <p> Remplissage: Viande de boeuf ou poisson, arche<br>Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 150FCFA </span>
                </div>
            </div>
            <div class="box" id="scotchegg">
                <div class="image">
                    <img src="{{asset('images/ScotchEgg1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Oeufs Ecossais </h3>
                    <p> Fait soit avec la viande de boeuf, le poisson, ou la farine<br>Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 300FCFA </span>
                </div>
            </div>
            <div class="box" id="icecream">
                <div class="image">
                    <img src="{{asset('images/IceCream1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Creme Glasse </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 600FCFA </span>
                </div>
            </div>
            <div class="box" id="applejuice">
                <div class="image">
                    <img src="{{asset('images/Juice1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Jus de Pomme </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 500FCFA </span>
                </div>
            </div>
            <div class="box" id="orangejuice">
                <div class="image">
                    <img src="{{asset('images/Juice4.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Jus d'Orange </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 500FCFA </span>
                </div>
            </div>
            <div class="box" id="beer">
                <div class="image">
                    <img src="{{asset('images/Drink2.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Bieres </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 650FCFA </span>
                </div>
            </div>
            <div class="box" id="wine">
                <div class="image">
                    <img src="{{asset('images/Drink3.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Vins et Whisky </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 1000FCFA </span>
                </div>
            </div>
            <div class="box" id="juice">
                <div class="image">
                    <img src="{{asset('images/Drink1.jpg')}}" alt="">
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3> Autres Jus </h3>
                    <p> Cliquer sur le bouton pour commander </p>
                    <a href="{{route('order')}}" class="btn">Commander</a>
                    <span class="price"> 500FCFA </span>
                </div>
            </div>
        </div>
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
