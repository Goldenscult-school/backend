<?php
include('config/config.php');

$dsn = "mysql:host=$dbHost;
        dbname=$dbName;
        charset=utf8mb4";

$pdo = new PDO($dsn, $dbUser, $dbPass);

$sql = "SELECT HAVE.Id
              ,HAVE.Rollercoaster
              ,HAVE.AmusementPark
              ,HAVE.Country
              ,HAVE.Topspeed
              ,HAVE.Height
              ,DATE_FORMAT(HAVE.YearOfConstruction, '%d-%m-%Y') AS YOFC
        FROM rollercoaster AS HAVE
        ORDER BY HAVE.Height DESC";


$statement = $pdo->prepare($sql);


$statement->execute();


$result = $statement->fetchAll(PDO::FETCH_OBJ);


//var_dump($result);
?>








<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Basics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
</head>
<body>
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-6">
                <h3>Top 5 Hoogste achtbanen van Europa</h3>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-8">
                <!-- Tabel met de hoogste achtbanen -->
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                        <th>Naam Achtbaan</th>
                        <th>Naam Pretpark</th>
                        <th>Land</th>
                        <th>Topsnelheid (km/u)</th>
                        <th>Hoogte (m)</th>
                        <th>Bouwjaar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result as $rollercoaster) : ?>
                        <tr>
                            <td><?= $rollercoaster->Rollercoaster ?></td>
                            <td><?= $rollercoaster->AmusementPark ?></td>
                            <td><?= $rollercoaster->Country ?></td>
                            <td><?= $rollercoaster->Topspeed ?></td>
                            <td><?= $rollercoaster->Height ?></td>
                            <td><?= $rollercoaster->YOFC ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <th></th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>