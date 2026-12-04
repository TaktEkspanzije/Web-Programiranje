<?php
require "zastita.php";
require "spoj.php";

$greska = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $lozinka = $_POST["lozinka"] ?? "";

    $stmt = $conn->prepare("SELECT ime, prezime, email, lozinka, uloga FROM korisnici WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $korisnik = $stmt->get_result()->fetch_assoc();

    if ($korisnik && password_verify($lozinka, $korisnik["lozinka"])) {
        postaviSesiju($korisnik);
        if ($korisnik["uloga"] === "trgovac") {
            header("Location: dodaj_proizvod.php");
        } else {
            header("Location: ispis.php");
        }
        exit;
    }
    $greska = "Neispravan e-mail ili lozinka.";
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Prijava</title>
</head>
<body>
    <h1>Prijava</h1>
    <?php if ($greska): ?>
        <p style="color:red"><?= e($greska) ?></p>
    <?php endif; ?>
    <form method="POST">
        <p><label>E-mail: <input type="text" name="email" value="<?= e($email) ?>"></label></p>
        <p><label>Lozinka: <input type="password" name="lozinka"></label></p>
        <p><button type="submit">Prijavi se</button></p>
    </form>
    <p><a href="index.php">Natrag</a> | <a href="registracija.php">Registracija</a></p>
</body>
</html>