<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Zadatak 3 - Rezultati</title>
</head>
<body>

<?php
// Čitanje vrijednosti iz $_GET niza uz provjeru postojanja i uklanjanje suvišnih razmaka
$ime = trim($_GET["ime"] ?? "");
$prezime = trim($_GET["prezime"] ?? "");

// Provjera jesu li oba podatka poslana i nisu li prazni
if ($ime !== "" && $prezime !== "") {
    // Siguran ispis uz htmlspecialchars radi sprječavanja XSS napada
    $sigurnoIme = htmlspecialchars($ime, ENT_QUOTES, 'UTF-8');
    $sigurnoPrezime = htmlspecialchars($prezime, ENT_QUOTES, 'UTF-8');
    
    echo "<h1>Pozdrav, $sigurnoIme $sigurnoPrezime!</h1>";
    echo "<hr>";
    echo '<p><a href="lv6_zadatak3_obrazac.php">Natrag na obrazac</a></p>';
    
} else {
    // Ako podaci nedostaju ili su prazni
    echo "<h1>Dogodila se pogreška.</h1>";
    echo "<p>Molimo unesite i ime i prezime.</p>";
    echo '<p><a href="lv6_zadatak3_obrazac.php">Natrag na obrazac</a></p>';
}
?>

</body>
</html>