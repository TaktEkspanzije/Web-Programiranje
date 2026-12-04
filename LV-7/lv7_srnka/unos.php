<?php
require "zastita.php";
zahtijevajTrgovca();
require "spoj.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dodaj_proizvod.php");
    exit;
}

$naziv = trim($_POST["naziv"] ?? "");
$opis = trim($_POST["opis"] ?? "");
$kolicina = filter_var($_POST["kolicina"] ?? "", FILTER_VALIDATE_INT);
$cijenaTekst = str_replace(",", ".", trim($_POST["cijena"] ?? ""));

$greske = [];
if ($naziv === "" || mb_strlen($naziv) > 100) $greske[] = "Naziv je obavezan (najviše 100 znakova).";
if (mb_strlen($opis) > 1000) $greske[] = "Opis je predug (najviše 1000 znakova).";
if ($kolicina === false || $kolicina < 0) $greske[] = "Količina mora biti cijeli broj, 0 ili veći.";
if (!is_numeric($cijenaTekst) || $cijenaTekst < 0) $greske[] = "Cijena mora biti broj, 0 ili veći.";

$uspjeh = false;
if (!$greske) {
    $cijena = (float)$cijenaTekst;
    $stmt = $conn->prepare("INSERT INTO proizvodi (naziv, opis, kolicina, cijena) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssid", $naziv, $opis, $kolicina, $cijena);
    $stmt->execute();
    $uspjeh = true;
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Unos proizvoda</title>
</head>
<body>
    <?php if ($uspjeh): ?>
        <h1>Proizvod je uspješno dodan.</h1>
    <?php else: ?>
        <h1>Proizvod nije dodan.</h1>
        <ul style="color:red">
            <?php foreach ($greske as $g): ?><li><?= e($g) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <p><a href="dodaj_proizvod.php">Novi unos</a> | <a href="ispis.php">Popis proizvoda</a></p>
</body>
</html>