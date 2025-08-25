 <!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="{{asset('css/style.css')}}" rel="stylesheet" media="all" type="text/css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
        <title> @yield('title','LaReussite.com ')</title>
    </head>
    <body>
        @include('patials.navbar')
        <div class="logo"><i class="fas fa-utensils"></i> LaReussite</div>
        <nav class="navbar">
           @yield('content')

        </nav>
        <div class="icons">
            @yield('content')
        </div>
        
          <script src="{{asset('js/script.js')}}"></script>
          @stack('scripts')
    </body>
