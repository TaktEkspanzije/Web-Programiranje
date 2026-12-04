<?php
require "zastita.php";
zahtijevajTrgovca();
require "spoj.php";

$id = filter_var($_POST["id"] ?? $_GET["id"] ?? "", FILTER_VALIDATE_INT);
if ($id === false) {
    postaviPoruku("Neispravan identifikator proizvoda.");
    header("Location: ispis.php");
    exit;
}

$greske = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $naziv = trim($_POST["naziv"] ?? "");
    $opis = trim($_POST["opis"] ?? "");
    $kolicina = filter_var($_POST["kolicina"] ?? "", FILTER_VALIDATE_INT);
    $cijenaTekst = str_replace(",", ".", trim($_POST["cijena"] ?? ""));

    if ($naziv === "" || mb_strlen($naziv) > 100) $greske[] = "Naziv je obavezan (najviše 100 znakova).";
    if (mb_strlen($opis) > 1000) $greske[] = "Opis je predug (najviše 1000 znakova).";
    if ($kolicina === false || $kolicina < 0) $greske[] = "Količina mora biti cijeli broj, 0 ili veći.";
    if (!is_numeric($cijenaTekst) || $cijenaTekst < 0) $greske[] = "Cijena mora biti broj, 0 ili veći.";

    if (!$greske) {
        $cijena = (float)$cijenaTekst;
        $stmt = $conn->prepare("UPDATE proizvodi SET naziv = ?, opis = ?, kolicina = ?, cijena = ? WHERE id = ?");
        $stmt->bind_param("ssidi", $naziv, $opis, $kolicina, $cijena, $id);
        $stmt->execute();
        postaviPoruku("Proizvod je uspješno izmijenjen.");
        header("Location: ispis.php");
        exit;
    }

    $p = ["id" => $id, "naziv" => $naziv, "opis" => $opis, "kolicina" => $_POST["kolicina"] ?? "", "cijena" => $_POST["cijena"] ?? ""];
} else {
    $stmt = $conn->prepare("SELECT id, naziv, opis, kolicina, cijena FROM proizvodi WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();
    if (!$p) {
        postaviPoruku("Proizvod ne postoji.");
        header("Location: ispis.php");
        exit;
    }
}

$akcija = "uredi.php";
$gumb = "Spremi izmjene";
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Uredi proizvod</title>
</head>
<body>
    <h1>Uredi proizvod</h1>
    <?php if ($greske): ?>
        <ul style="color:red">
            <?php foreach ($greske as $g): ?><li><?= e($g) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php require "obrazac_proizvod.php"; ?>
    <p><a href="ispis.php">Natrag na popis</a></p>
</body>
</html>