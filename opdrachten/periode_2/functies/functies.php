<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Basics</title>
</head>
<body>
    <h2><u>functies in PHP</u></h2>
    <?php

    function volledigeNaam($voornaam, $tussenvoegsel, $achternaam, $leeftijd, $woonplaats, $studie, $hobby, $favorieteKleur)
    {
        return "<p>Mijn naam is $voornaam $tussenvoegsel $achternaam. Ik ben $leeftijd jaar oud, woon in $woonplaats, volg de studie $studie, mijn hobby is $hobby en mijn favoriete kleur is $favorieteKleur.</p>";
    }

    echo volledigeNaam('Jens', 'van', 'Ekris', 16, 'Utrecht', 'Software Development', 'programmeren', 'orange');



    function calc($first_number, $calculator, $second_number)
    {
        switch ($calculator) {
            case "+":
                $answer = $first_number + $second_number;
                echo "<p>$first_number + $second_number = $answer</p>";
                break;
            case "-":
                $answer = $first_number - $second_number;
                echo "<p>$first_number - $second_number = $answer</p>";
                break;
            case "x":
                $answer = $first_number * $second_number;
                echo "<p>$first_number x $second_number = $answer</p>";
                break;
            case "/":
                $answer = $first_number / $second_number;
                echo "<p>$first_number / $second_number = $answer</p>";
                break;
            default:
                echo "nee";
        }
    }
    calc(1, "/", 1);
    
    function grootsteGetal($getallen) {
    $grootste = max($getallen);
    return "<p>Het grootste getal uit het array is: $grootste</p>";
    }

    echo grootsteGetal([20, 4, 2, -23, 400]);





    function aantalLetters($naam, $letter) {
    $aantal = mb_substr_count(mb_strtolower($naam), mb_strtolower($letter));

    return "<p>De letter $letter wordt $aantal keer gebruikt in de naam $naam.</p>";
}

    echo aantalLetters('Arjan de Ruijter', 'r');


    ?>
</body>
</html>