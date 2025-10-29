<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    /* Exercicespratiques
🎯Exercice1:Créeruneclasse

Créez une classe Produit avec nom, prix et quantité. Ajoutez des méthodes pour calculer la valeur totale du stock.*/

class Produit { public $nom = "chargeur"; public $prix = 25.0; public $quantite = 100; public function calculerStock() {
    return $this->prix * $this->quantite;
} }

/*Commencer🎯 Exercice 2 : Héritage

Créez une hiérarchie Vehicule → Voiture → VoitureSport avec des propriétés et méthodes spécifiques*/

/*🎯 Exercice 3 : Interface

Créez une interface Payable et implémentez-la dans différentes classes (Facture, Salaire, etc.).*/

   class Voiture { public $couleur; public function demarrer() { } }
   //Créez une classe JeuVideo avec nom, prix et plateforme. Instanciez "Call of Duty" à 60€ sur PS5.
   class JeuVideo { public $nom; public $prix; public $plateforme; public $stock; 
   public function verifierStock() {
         if ($this->stock < 1) {
              return "Rupture";
         } else {
              return "En stock";
         }      
   } 
}

$jeux->verifierStock();

    $jeux = new JeuVideo() ;
    $jeux->nom = "Call of Duty";
    $jeux->prix = 60;
    $jeux->plateforme = "PS5";
    echo "Jeux: " . $jeux->nom . ", Prix: " . $jeux->prix . "€, Plateforme: " . $jeux->plateforme;

    // Ajoutez une méthode pour vérifier si le jeu est en stock. Si stock < 1, afficher "Rupture".

     


    // Créez 5 jeux différents et affichez leurs informations complètes.
    $jeux1 = new JeuVideo();
    $jeux1->nom = "Assassin's Creed";
    $jeux1->prix = 25;
    $jeux1->plateforme = "PS5";
    $jeux1->stock = 5;  

    $jeux2 = new JeuVideo();
    $jeux2->nom = "Hogwarts Legacy";
    $jeux2->prix = 60;
    $jeux2->plateforme = "PS4";
    $jeux2->stock = 0;

    $jeux3 = new JeuVideo();
    $jeux3->nom = "Mario Kart 8";
    $jeux3->prix = 50;
    $jeux3->plateforme = "Nintendo Switch";
    $jeux3->stock = 10;

    $jeux4 = new JeuVideo();
    $jeux4->nom = "Spider Man";
    $jeux4->prix = 55;
    $jeux4->plateforme = "Nintendo Switch";
    $jeux4->stock = 2;

    $jeux5 = new JeuVideo();
    $jeux5->nom = "Tomb Raider";
    $jeux5->prix = 65;
    $jeux5->plateforme = "PS5";
    $jeux5->stock = 0;

    $jeuxArray = [$jeux1, $jeux2, $jeux3, $jeux4, $jeux5];

    foreach ($jeuxArray as $jeu) {
        echo "<br>Jeux: " . $jeu->nom . ", Prix: " . $jeu->prix . "€, Plateforme: " . $jeu->plateforme . ", Stock: " . $jeu->verifierStock();
    }




    ?>
</body>
</html>