<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Lesweek2</title>
</head>
<body>
    <h2>datatypen in php</h2>

    <?php

    // String variabele
    $sport = 'Tennis';
    echo "<p>Mijn sport is $sport</p>";

    // Integer variabele
    $leeftijd = 56;
    echo "<p>Mijn leeftijd is $leeftijd</p>";

    // Float
    $prijs = -302.49;
    echo "Ik heb $prijs gewonnen in de loterij";

    // Boolean variabele kan true of false zijn of 1 of 0
    $ikBenMiljonair = false;
    echo "Ben ik miljonair over 30 jaar? antwoord: $ikBenMiljonair";



    // Hieronder een voorbeeld van een samengesteld datatype: het array
// (meerdere waarden in één variabele)
// Dit is een indexed array

    $snoep = [

        'Mars',
        'Snicker',
        'Milky Way',
        'Nuts',
        'Lion',
        'Twix',
        'KitKat',
        'Bounty',
        'Galaxy'
];

echo "<p>Op de eerste plaats van de snoeplijst staat: $snoep[2]</p>";




    $games = [
        'Kings Valley',
        'Tomb Raider',
        'Donkey Kong',
        'War of the world',
        'Texmex'
    ];

    echo "<h1>Mijn favoriete games</h1>";
    echo "====================<br><br>";

    echo "1. $games[0]<br>";
    echo "2. $games[1]<br>";
    echo "3. $games[2]<br>";
    echo "4. $games[3]<br>";
    echo "5. $games[4]<br>";



    
    $persoonsgegevens = [
    'naam' => 'Jens',
    'tussenvoegsel' => 'van',
    'achternaam' => 'Ekris',
    'straatnaam' => 'Zwaanenkamp',
    'huisnummer' => 69,
    'postcode' => '6969SM',
    'woonplaats' => 'Maarssen'
    ];

    echo "<p>Mijn naam is: {$persoonsgegevens['naam']} {$persoonsgegevens['tussenvoegsel']} {$persoonsgegevens['achternaam']}</p>";

    echo "<p>Mijn adres is: {$persoonsgegevens['straatnaam']} {$persoonsgegevens['huisnummer']}</p>";

    echo "<p>Mijn postcode is: {$persoonsgegevens['postcode']}</p>";

    echo "<p>Mijn woonplaats is: {$persoonsgegevens['woonplaats']}</p>";







    $autos = [

        'Bugatti Veyron' => 456,
        'Fiat Diablo' => 234,
        'Koenigsegg Agera' => 447,
        'Hennessey Venom GT' => 435,
        'Bugatti Chiron' => 420
    ];

    echo "<p>==========================================</p>";
    echo "<p>Top 5 snelste sportauto's ter wereld</p>";
    echo "<p>==========================================</p>";

    echo "1. Bugatti Veyron => {$autos['Bugatti Veyron']} km/h<br>";
    echo "2. Fiat Diablo => {$autos['Fiat Diablo']} km/h<br>";
    echo "3. Koenigsegg Agera => {$autos['Koenigsegg Agera']} km/h<br>";
    echo "4. Hennessey Venom GT => {$autos['Hennessey Venom GT']} km/h<br>";
    echo "5. Bugatti Chiron => {$autos['Bugatti Chiron']} km/h<br>";



    $sneakers = [
        'Adidas Galaxy 7' => 231.45,
        'Nike Air Max' => 189.99,
        'Adidas Superstar' => 119.95,
        'Nike Air Force 1' => 129.99,
        'Puma RS-X' => 149.95,
        'New Balance 574' => 109.99,
        'Asics Gel-Kayano' => 179.95,
        'Nike Vaporfly' => 187.67
    ];

    echo "**************************<br>";
    echo "* Mijn favoriete sneakers *<br>";
    echo "* ************************<br>";

    $nummer = 1;

    foreach ($sneakers as $schoen => $prijs) {
        echo "Schoen $nummer: $schoen - " . number_format($prijs, 2, ',', '.') . " €<br>";
        $nummer++;
    }





    ?>


</body>
</html>

