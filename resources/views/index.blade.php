 <!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="{{asset('css/style.css')}}" rel="stylesheet" media="all" type="text/css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
        <title> LaReussite.com </title>
    </head>
    <body class="body">

        <header>
            <div class="logo"><i class="fas fa-utensils"></i> LaReussite</div>
            <nav class="navbar">
                <a href="{{route('index')}}" class="active"> Acceuil </a>
                <a href="{{route('index')}}#review"> Revues </a>
                <a href="{{route('menu')}}"> Menu </a>
                <a href="{{route('reserve')}}"> Reservation </a>
                <a href="{{route('order')}}"> Commander </a>
                <a href="{{route('apply')}}"> Postuler </a>
            </nav>
            <div class="icons">
                <i class="fas fa-bars" id="menu-bars"></i>
                <i class="fas fa-search" id="search-icon"></i>
                <a href="#" class="fas fa-heart"></a>
                <a href="{{route('order')}}" class="fas fa-shopping-cart"></a>
            </div>
        </header>
        <form action="" id="search-form">
            <input type="search" placeholder="Chercher ici..." name="search-box" id="search-box" value="" onchange="openPage()">
            <label for="search-box" class="fas fa-search"></label>
            <i class=" fas fa-times" id="close"></i>
        </form>
        <br><br><br><br><br><br>
        <section class="home" id="home">
            <h1> Bienvenue au Restaurant La Reussite ! </h1>
            <div class="swiper-container home-slider">
                <div class="swiper-wrapper wrapper">
                    <div class="swiper-slide slide">
                        <div class="content">
                            <span> Nos Sections </span>
                            <h3> Section Normale </h3>
                            <p> La section normale ou reguliere est la premiere section que vous allez voir lorsque vous arrivez a notre restaurant. </p>
                        </div>
                        <div class="image">
                            <img src="{{ asset('images/RegularSection.jpg')}}" alt="indisponible">
                        </div>
                    </div>
                    <div class="swiper-slide slide">
                        <div class="content">
                            <span> Nos Sections </span>
                            <h3> Section Classique </h3>
                            <p> La section classique est interne a la section normale. Les tables et sieges sont plus classiques. </p>
                        </div>
                        <div class="image">
                            <img src="{{ asset('images/ClassicSection.jpg')}}" alt="indisponible">
                        </div>
                    </div>
                    <div class="swiper-slide slide">
                        <div class="content">
                            <span> Nos Sections </span>
                            <h3> Section VIP </h3>
                            <p> Cette section est la plus interne et d'apres son nom, elle est tres reservee. </p>
                        </div>
                        <div class="image">
                            <img src="{{ asset('images/VIPSection.jpg')}}" alt="indisponible">
                        </div>
                    </div>
                    <div class="swiper-slide slide">
                         <div class="content">
                            <span> Nos Sections </span>
                            <h3> Salle de Reunion/Fete </h3>
                            <p> Cette salle a ete construit pour des evenements comme des reunions ou conferences, ou des fetes. </p>
                        </div>
                        <div class="image">
                            <img src="{{ asset('images/Party2.jpg')}}" alt="indisponible">
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>

        <section class="dishes" id="dishes">
            <h3 class="sub-heading"> Nos Plats </h3>
            <h1 class="heading"> Plats Populaires </h1>
            <div class="box-container">
                <div class="box">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="{{ route('menu')}}" class="fas fa-eye"></a>
                    <img src="{{asset('images/Okok1.jpg')}}" alt="indisponible">
                    <h3> Okok </h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span> 1,000 FCFA </span>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                </div>
                <div class="box">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-eye"></a>
                    <img src="{{asset('images/Fufu2.jpg')}}" alt="indisponible">
                    <h3 class="legume"> Couscous Legumes </h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span> 1,000 FCFA </span>
                    <a href="{{route('order')}}" class="btn commande"> Commander </a>
                </div>
                <div class="box">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-eye"></a>
                    <img src="{{asset('images/Koki2.png')}}" alt="indisponible">
                    <h3> Koki </h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span> 1,000 FCFA </span>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                </div>
                <div class="box">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-eye"></a>
                    <img src="{{asset('images/Jollof1.webp')}}" alt="indisponible">
                    <h3> Riz Saute </h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span> 1,000 FCFA </span>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                </div>
                <div class="box">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-eye"></a>
                    <img src="{{asset('images/Eru1.jpg')}}" alt="">
                    <h3> Eru </h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span> 1,000 FCFA </span>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                </div>
                <div class="box">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-eye"></a>
                    <img src="{{ asset('images/Stew1.jpg')}}" alt="">
                    <h3> Riz sauce-tomate </h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span> 1,000 FCFA </span>
                    <a href="{{route('order')}}" class="btn"> Commander </a>
                </div>
            </div>
            <a href="{{route('menu')}}" target="blank" class="btn"> Voir Plus </a>
        </section>
        <section class="about" id="about">
            <h3 class="sub-heading"> A Propos de Nous </h3>
            <h1 class="heading"> Pourquoi Nous Choisir? </h1>
            <div class="row">
                <div class="image">
                    <img src="{{asset('images/Jollof4.jpg')}}" alt="">
                </div>
                <div class="content">
                    <h3> Meilleurs Repas au Cameroun </h3>
                    <p> LaReussite est un restaurant ou vous pouvez trouver et manger toutes sortes de repas. Notre application web a ete construit pour
                        bien gerer le restaurant afin de satisfaire des besoins des personnes qui ont du mal a nous consulter directement.
                        Maintenant vous pouvez faire des reservations de table ou de salle pour vos reunions, ou mieux, vous pouvez passer vos
                        commandes de repas pour que ca soit livree chez vous.
                    </p>
                    <p> Nous offrons aussi des opportunites d'emploi pour ceux qui sont interesses a postuler. Nous sommes bases a Dschang , Douala et Yaounde.
                        Vous pouvez nous contacter pour plus d'information (Consultez le bout du page). </p>
                    <span> LaReussite; </span><span class="text"> Le Plaisir de Manger ! </span>
                    <div class="icons-container">
                        <div class="icons">
                            <i class="fas fa-shipping-fast"></i>
                            <span> Livraison a domicile </span>
                        </div>
                        <div class="icons">
                            <i class="fas fa-dollar-sign"></i>
                            <span> Paiement facile </span>
                        </div>
                        <div class="icons">
                            <i class="fas fa-headset"></i>
                            <span> Services 24h/24, 7j/7 </span>
                        </div>
                    </div>
                    <a href="{{route('menu')}}" class="btn"> Voir notre Menu </a>
                </div>
            </div>
        </section>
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
</html>
