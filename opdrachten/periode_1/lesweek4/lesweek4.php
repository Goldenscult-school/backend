<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Lesweek4</title>
</head>
<body>
    
    <h1>Week 4 php</h1>
    <?php
    $getal =8;
    if ($getal == 5) {
    echo "<p>de waarde is gelijk aan 5</p>";
    } elseif ($getal < 5) {
    echo "<p>de waarde is kleiner dan 5 namelijk $getal</p>";
    } else {
    echo "<p>de waarde is groter dan 5 namelijk $getal</p>";
    }


    $dagdeel = "ochtend";
    if ($dagdeel == "ochtend") {
    echo "<p>ik wens je een helemorgen</p>";
    } elseif ($dagdeel == "middag") {
    echo "<p>ik wens je een hele goedemiddag</p>";
    } else {
    echo "<p>ik wens je een hele goede avond</p>";}


    $userrole = "hacker";
    switch ($userrole) {
        case "admin":
            echo "<p>welkom terug op de admin pagina</p>";
            break;
        case "customer":
            echo "<p>welkom terug op de customer pagina</p>";
            break;
        case "moderator":
            echo "<p>welkom terug op de moderator pagina</p>";
            break;
        case "hacker":
            echo "<p>je bent niet zo welkom hacker</p>";
            break;
        case "superuser":
            echo "<p>welkom terug op de superuser pagina</p>";
            break;
        default:
            echo "<p>dezegebruikers rol is niet bekend in het systeem</p>";
    }

    $diplomachecker = "VMBO TL";
    switch ($diplomachecker) {
        case "VMBO Basis":
            echo "<p>Ik heb mijn $diplomachecker diploma gehaald</p>";
            break;
        case "VMBO Kader":
            echo "<p>Ik heb mijn $diplomachecker diploma gehaald</p>";
            break;
        case "VMBO gemengd":
            echo "<p>Ik heb mijn $diplomachecker diploma gehaald</p>";
            break;
        case "VMBO TL":
            echo "<p>Ik heb mijn $diplomachecker diploma gehaald</p>";
            break;
        case "Havo":
            echo "<p>Ik heb mijn $diplomachecker diploma gehaald</p>";
            break;
        case "VWO":
            echo "<p>Ik heb mijn $diplomachecker diploma gehaald</p>";
            break;
        default:
            echo "<p>Uw diploma is niet bekend in het systeem</p>";
    }



    $dag = 'woensdag';

    $boodschap = match ($dag) {
        'maandag' => 'De week is begonnen, tijd om te knallen',
        'dinsdag' => 'Tweede dag van de week, je bent goed op weg!',
        'woensdag' => 'Het is woensdag - halverwege de week!',
        'donderdag' => 'Nog even doorzetten, het weekend komt eraan!',
        'vrijdag' => 'Vrijdag! Bijna weekend',
        'zaterdag' => 'Weekend! Tijd om te relaxen',
        'zondag' => 'Rustdag... of lekker gamen natuurlijk',
        default => 'Onbekende dag, controleer je invoer.'
    };


    echo "<p>$boodschap</p>";
    


    $cijfer = 10;

    $tekstuele_beoordeling = match (true) {
        $cijfer <= 5.5    => "Je beoordeling: onvoldoende",
        $cijfer <= 7      => "Je beoordeling: voldoende",
        $cijfer <= 9      => "Je beoordeling: goed",
        $cijfer <= 10     => "Je beoordeling: uitstekend",
        default           => "Ongeldig cijfer",
    };
    echo $tekstuele_beoordeling;
    ?>
</body>
</html>