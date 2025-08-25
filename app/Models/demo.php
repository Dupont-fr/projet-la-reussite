   <?php
   $prix_produits=[
           'poulet'=>1000,
           'shawarma'=>1000,
           'gateau'=>5000,
           'okok'=>1000,
           'couscous legume'=>1000,
           'koki'=>1000,
           'riz saute'=>1000,
           'eru'=>1000,
           'poulet dg'=>1000,
           'riz sauce tomate'=>1000,
           'sauce arachide'=>1000,
           'ndole'=>1000,
           'spaghetti'=>    1000,
           'beignet haricot'=>500,
           'tareau'=>1000,
           'mets de pistache'=>1000,
           'kwacoco bible'=>1000,
           'cup cakes'=>200,
           'pilie'=>150,
           'rolles'=>150,
           'oeufs ecossais'=>300,
           'creme glasse'=>600,
           'jus de pomme'=>500,
           'jus orange'=>500,
           'bierre'=>850,
           'vin et whisky'=>10000,
           'autre jus'=>500

         ];

            $produit = $request->commande;
            $quantite = $request->quantite;
            $prix_unitaire = $prix_produits[$produit] ?? 0;
            $prix_total = $prix_unitaire * $quantite;
            $items = explode(',', $request->commande);

            $commandeArray = [];
            foreach ($items as $item) {
                if (strpos($item, ':') !== false) {
                list($cle, $valeur) = explode(':', $item);
                            $commandeArray[trim($cle)] = (int) trim($valeur);
                }
            }
?>
