<!-- filepath: resources/views/payement.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <section class="submit" id="payement">
        <h3 class="sub-heading"> Paiement </h3>
        <h1 class="heading"> Finalisez votre commande </h1>
        <form action="{{ route('payement.store') }}" method="post">
            @csrf
            <div class="input-box">
                <div class="input">
                    <span>Montant à payer :</span>
                    <input type="text" name="prix" value="{{ $prix ?? '' }}" readonly>
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span>Nom sur la carte :</span>
                    <input type="text" name="nom_carte" placeholder="Nom complet" required>
                </div>
                <div class="input">
                    <span>Numéro de carte :</span>
                    <input type="text" name="numero_carte" maxlength="16" placeholder="1234 5678 9012 3456" required>
                </div>
            </div>
            <div class="input-box">
                <div class="input">
                    <span>Date d'expiration :</span>
                    <input type="text" name="expiration" maxlength="5" placeholder="MM/AA" required>
                </div>
                <div class="input">
                    <span>Code CVV :</span>
                    <input type="text" name="cvv" maxlength="4" placeholder="CVV" required>
                </div>
            </div>
            <input type="submit" value="Payer" class="btn">
        </form>
    </section>
</body>
</html>
