<?php
require "zastita.php";
require "spoj.php";

$greske = [];
$ime = $prezime = $email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ime = trim($_POST["ime"] ?? "");
    $prezime = trim($_POST["prezime"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $lozinka = $_POST["lozinka"] ?? "";
    $lozinka2 = $_POST["lozinka2"] ?? "";

    if ($ime === "" || $prezime === "") $greske[] = "Unesite ime i prezime.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $greske[] = "E-mail adresa nije ispravna.";
    if (mb_strlen($lozinka) < 8) $greske[] = "Lozinka mora imati barem 8 znakova.";
    if ($lozinka !== $lozinka2) $greske[] = "Lozinke se ne podudaraju.";

    // Provjera postoji li e-mail (samo ako je oblik ispravan)
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("SELECT id FROM korisnici WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $greske[] = "Korisnik s tom e-mail adresom već postoji.";
        }
    }

    if (!$greske) {
        $sazetak = password_hash($lozinka, PASSWORD_DEFAULT);
        $uloga = "kupac";
        $stmt = $conn->prepare("INSERT INTO korisnici (ime, prezime, email, lozinka, uloga) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $ime, $prezime, $email, $sazetak, $uloga);
        $stmt->execute();

        postaviSesiju(["ime" => $ime, "prezime" => $prezime, "email" => $email, "uloga" => $uloga]);
        header("Location: ispis.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Registracija</title>
</head>
<body>
    <h1>Registracija</h1>
    <?php if ($greske): ?>
        <ul style="color:red">
            <?php foreach ($greske as $g): ?><li><?= e($g) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="POST">
        <p><label>Ime: <input type="text" name="ime" value="<?= e($ime) ?>"></label></p>
        <p><label>Prezime: <input type="text" name="prezime" value="<?= e($prezime) ?>"></label></p>
        <p><label>E-mail: <input type="text" name="email" value="<?= e($email) ?>"></label></p>
        <p><label>Lozinka: <input type="password" name="lozinka"></label></p>
        <p><label>Ponovite lozinku: <input type="password" name="lozinka2"></label></p>
        <p><button type="submit">Registriraj se</button></p>
    </form>
    <p><a href="index.php">Natrag</a> | <a href="prijava.php">Prijava</a></p>
</body>
</html>