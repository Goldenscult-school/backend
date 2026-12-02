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
    <h2>loops</h2>

    <?php
    for ($i = 0; $i < 11; $i++) {
        $output = $i * 7;
        echo "<p>$i x 7 = $output</p>";
    }




    for ($i = 0; $i < 6; $i++) {
        echo str_repeat("*",$i);
        echo "<br>";
    }

    $huisdieren = [
        'Hond',
        'Kat',
        'vis'
    ];
    foreach ($huisdieren as $huisdier) {
        echo "<p>huisdier: $huisdier</p>";
    }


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


    echo "<br>";
    echo "<p>Mijn top 9 snoep lijst:</p>";
    echo "<br>";
    echo "==========================";
    echo "<br>";
    foreach ($snoep as $snoep_lijst) {
        echo "<p>snoep: $snoep_lijst</p>";
    }

    $leeftijden = [
        'Sarah' => 56,
        'Sieben' => 34,
        'Leontien' => 23
    ];


    echo "<br>";

    foreach ($leeftijden as $naam => $leeftijd) {
        echo "<p>Naam: $naam, Leeftijd: $leeftijd</p>";
    }

    echo "<br>";

    $sportclub = [     
        'ajax' => "Enschede",     
        'utrecht' => "utrecht",     
        'psv' => "amsterdam",     
        'feyenoord' => "rotterdam",     
        'fc twente' => "enschede"   
    ];   

    foreach ($sportclub as $naam => $stad) {     
        echo "<p>Sportclub: $naam, Stad: $stad</p>";
    }
    ECHO "<br>";

    $teller = 0;
    while ($teller < 6) {
        echo "<p>$teller</p>";
        $teller++;
    }


    echo "<br>";

    echo "<p>lijst van dieren</p>";
    $counter = 1;
    $lijst_van_dieren = ['','Hond', 'Kat', 'Olfiant', 'Leeuw', 'Aap', 'Paard', 'slang', 'Koe'];
    while ($counter < 8) {
        echo "<p>$counter . $lijst_van_dieren[$counter]</p>";
        $counter++;
    }

    echo "<br>";

    $teller = 5;

    do {
        echo "<p>$teller</p>";
        $teller++;
    } while ($teller < 3);


    echo "<br>";

    echo "<p>mijn favoriete snack</p>";

    $teller = 0;
    $snacks = ['friet', 'kroket', 'kaassoufle', 'frikandel', 'loempia', 'bitterbal'];

    do {
        echo "<p>$snacks[$teller]</p>";
        $teller++;
    } while ($teller < 6);

    $personen = [
        "Sven" => 17,
        "Lotte" => 19,
        "Jamal" => 22,
        "Emma" => 25,
        "Noah" => 28
    ];

    foreach ($personen as $naam => $leeftijd) {
        echo "$naam is $leeftijd jaar oud.<br>";

          // Stop de loop zodra iemand ouder is dan 20
        if ($leeftijd > 20) {
            echo "<strong>Break!</strong> De loop is gestopt bij $naam, want hij/zij is ouder dan 20.<br>";
            break; // verlaat de foreach-loop
        }
    }

        $i = 1;

    while ($i <= 10) {
        $resultaat = $i * 7;
        echo "$i x 7 = $resultaat<br>";
        // Stop de loop wanneer 5 is bereikt
        if ($i == 5) {
            echo "<p>De loop is gestopt.</p>";
            break;
    
        }
        $i++;
    }
        


    ?>
</body>
</html>