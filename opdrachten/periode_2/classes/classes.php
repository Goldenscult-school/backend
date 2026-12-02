<?php
    require_once 'character.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../../css/style.css">
    <title>Lesweek1</title>
</head>
<body>
    <h2> classes in php </h2>

    <?php

    $character = [
        'naam' => 'mario',
        'levens' => 3,
        'munten' => 10
    ];

    echo "<p>de character {$character['naam']} heeft {$character['levens']} levens en {$character['munten']} munten</p>";

    $character1 = [
        'naam1' => 'peach',
        'levens1' => 1,
        'munten1' => 100
    ];

    echo "<p>de personage heet {$character1['naam1']} en heeft maar {$character1['levens1']} levens en {$character1['munten1']} munten</p>";





    echo "==========================";
    // 2. Objecten aanmaken via de class
    $mario = new character();
    $mario->setNaam('mario');
    $mario->setLevens(1);
    $mario->setMunten(5);

    echo "<p>de character {$mario->getNaam()} heeft {$mario->getLevens()} levens en heeft {$mario->getMunten()} munten</p>";

    $zelda = new character();
    $zelda->setNaam('zelda');
    $zelda->setLevens(3);
    $zelda->setMunten(10);

    echo "<p>de character {$zelda->getNaam()} heeft {$zelda->getLevens()} levens en heeft {$zelda->getMunten()} munten</p>";

    $luigi = new character();
    $luigi->setNaam('luigi');
    $luigi->setLevens(5);
    $luigi->setMunten(2);

    echo "<p> de character {$luigi->getNaam()} heeft {$luigi->getLevens()} levens en heeft {$luigi->getMunten()} munten</p>";

    $yoshi = new character();
    $yoshi->setNaam('yoshi');
    $yoshi->setLevens(9);
    $yoshi->setMunten(15);

    echo $yoshi->charactergegevens();
    ?>
    
</body>
</html>
