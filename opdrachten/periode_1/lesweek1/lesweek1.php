<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Lesweek1</title>
</head>
<body>
    <h1>Voorstel.</h1>
    <!-- ../ om terug te gaan in files -->
    <?php
        # met echo zet je tekst op het scherm
        #echo "Jens";
        # informatie in je werkgeheugen stoppen */
        $voornaam = "Jens";
        $achternaam = "Ekris";
        $leeftijd = 16;
        $eighteen = 18;

        /**
         * en deze later weer weergeven op het scherm.
         */
        echo "Mijn naam is " . $voornaam . " van " . $achternaam;

        echo ", en ik ben " . $leeftijd . " jaar oud. Ik woon in Maarssen en mijn favoriete game is Sea of Thieves";
    ?>


</body>
</html>