<?php
require "zastita.php";
zahtijevajTrgovca();

$akcija = "unos.php";
$gumb = "Dodaj proizvod";
$p = ["naziv" => "", "opis" => "", "kolicina" => 0, "cijena" => ""];
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Dodaj proizvod</title>
</head>
<body>
    <h1>Dobro došli, <?= e($_SESSION["ime"]) ?> <?= e($_SESSION["prezime"]) ?>!</h1>
    <p><a href="ispis.php">Popis proizvoda</a> | <a href="odjava.php">Odjava</a></p>
    <h2>Novi proizvod</h2>
    <?php require "obrazac_proizvod.php"; ?>
</body>
</html>