<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="{{asset('css/style.css')}}" rel="stylesheet" media="all" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <title>Revues</title>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-utensils"></i> LaReussite </div>
        <nav class="navbar">
            <a href="{{route('index')}}"> Acceuil </a>
            <a href="{{route('index')}}#review" class="active"> Revues </a>
            <a href="{{route('menu')}}"> Menu </a>
            <a href="{{route('menu')}}"> Reservation </a>
            <a href="{{route('order')}}"> Commande </a>
            <a href="{{route('apply')}}"> Postuler </a>
        </nav>
        <div class="icons">
            <i class="fas fa-bars" id="menu-bars" title="Voir nos pages"></i>
            <i class="fas fa-search" id="search-icon" title="Rechercher un repas"></i>
            <i class="fas fa-heart" id="heart" title="Cliquez si vous aimez notre site"></i>
            <a href="{{route('order')}}" class="fas fa-shopping-cart" title="cliquer pour passer une commande"></a>
        </div>
    </header>
    <form action="" id="search-form">
        <input type="search" placeholder="Chercher votre repas ici..." name="search-box" id="search-box" value="" onchange="openPage()">
        <label for="search-box" class="fas fa-search"></label>
        <i class=" fas fa-times" id="close"></i>
    </form>
    <br><br><br><br><br><br>

    <section class="review" id="review">
    <h3 class="sub-heading"> Avis des Clients  </h3>
        <h1 class="heading"> Ce qu'ils Disent </h1>
         <div class="rating">
                <a href="#" class="btn"> Ajouter une Revue </a>
            </div><br>
         <div class="swiper-container review-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide slide">
                        <i class="fas fa-quote-right"></i>
                        <div class="user">
                            <img src="{{asset('images/unnamed.jpg')}}" alt="">
                            <div class="user-info">
                                <h3> Caporal Talla </h3>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p> Excellent repas. J'aime bien le Eru et ca ne m'a pas fait mal au ventre. Merci LaReussite </p>
                    </div>
                    <div class="swiper-slide slide">
                        <i class="fas fa-quote-right"></i>
                        <div class="user">
                            <img src="{{asset('images/unnamed.jpg')}}" alt="">
                            <div class="user-info">
                                <h3> AZIZ </h3>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p> J'ai aime le repas mais il faut unpeu diminuer la quantite du sel dans l'okok. Le couscous legumes est tres delicieux</p>
                    </div>
                    <div class="swiper-slide slide">
                        <i class="fas fa-quote-right"></i>
                        <div class="user">
                            <img src="{{asset('images/unnamed.jpg')}}" alt="">
                            <div class="user-info">
                                <h3> ISMAEL </h3>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p> L'Okok est un peu trop sale. Mais j'aime le shawarma </p>
                    </div>
                    <div class="swiper-slide slide">
                        <i class="fas fa-quote-right"></i>
                        <div class="user">
                            <img src="{{asset('images/unnamed.jpg')}}" alt="">
                            <div class="user-info">
                                <h3> ABDEL </h3>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p> J'aime ce restaurant d'abord parceque les repas sont tres moins cheres par rapport aux autres restaurants.
                        je reviendrai ici prochainnement. C'est sur</p>
                    </div>
                    <div class="swiper-slide slide">
                        <i class="fas fa-quote-right"></i>
                        <div class="user">
                            <img src="{{asset('images/unnamed.jpg')}}" alt="">
                            <div class="user-info">
                                <h3> Dupont  </h3>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p> Tres bon service ici </p>
                    </div>
                    <div class="swiper-slide slide">
                        <i class="fas fa-quote-right"></i>
                        <div class="user">
                            <img src="{{asset('images/unnamed.jpg')}}" alt=" image indispo">
                            <div class="user-info">
                                <h3> TALLA </h3>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p> Le jus d'orange est naturel? </p>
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
