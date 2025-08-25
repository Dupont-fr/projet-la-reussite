<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="{{asset('css/style.css')}}" rel="stylesheet" media="all" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <title> Login </title>
</head>
<body>
    <section class="login" id="login">
        <h1> Bienvenue au Site du Restaurant La Reussite </h1><br><br><br>
        <fieldset>
            <legend> Connectez-vous </legend>
            <form action="" method="post">
                <div class="input-box">
                    <div class="input">
                        <label for="email"> Votre email : </label>
                        <input type="email" id="email" name="email" placeholder="nom@exemple.com">
                    </div>
                </div>
                <div class="input-box">
                    <div class="input">
                        <label for="password"> Votre mot de passe </label>
                        <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe">
                    </div>
                </div>
                <input type="submit" class="btn" value="Se connecter">
            </form>
        </fieldset>
    </section>

    <section class="footer">
        <div class="box-container">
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
                    <a href=" https://wa.me/237693051928" target="_blank">
                     <div class="icons">
                       <i class="fab fa-whatsapp"></i>
                     </div>
                    <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="credit"> copyright @ 2023 par <span> ISMAEL </span> </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="{{asset('js/script.js')}}"></script>
</body>
</html>
