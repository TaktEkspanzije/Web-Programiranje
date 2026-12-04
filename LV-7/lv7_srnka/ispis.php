<?php
require "zastita.php";
zahtijevajPrijavu();
require "spoj.php";

$smjer = (($_GET["sort"] ?? "") === "desc") ? "DESC" : "ASC";

$rezultat = $conn->query("SELECT id, naziv, opis, kolicina, cijena FROM proizvodi ORDER BY cijena $smjer");
$jeTrgovac = ($_SESSION["uloga"] === "trgovac");
$poruka = dohvatiPoruku();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Proizvodi</title>
</head>
<body>
    <h1>Proizvodi</h1>
    <p>Prijavljeni ste kao <?= e($_SESSION["ime"]) ?> <?= e($_SESSION["prezime"]) ?>.</p>
    <?php if ($poruka): ?>
        <p style="color:green"><?= e($poruka) ?></p>
    <?php endif; ?>
    <p>
        Poredaj po cijeni:
        <a href="ispis.php?sort=asc">od najmanje</a> |
        <a href="ispis.php?sort=desc">od najveće</a>
    </p>
    <p>
        <?php if ($jeTrgovac): ?><a href="dodaj_proizvod.php">Unos proizvoda</a> | <?php endif; ?>
        <a href="odjava.php">Odjava</a>
    </p>
    <table border="1" cellpadding="6">
        <tr>
            <th>Naziv</th><th>Opis</th><th>Količina</th><th>Cijena (€)</th>
            <?php if ($jeTrgovac): ?><th>Akcije</th><?php endif; ?>
        </tr>
        <?php while ($r = $rezultat->fetch_assoc()): ?>
        <tr>
            <td><?= e($r["naziv"]) ?></td>
            <td><?= e($r["opis"]) ?></td>
            <td><?= e($r["kolicina"]) ?></td>
            <td><?= e(number_format($r["cijena"], 2, ",", ".")) ?></td>
            <?php if ($jeTrgovac): ?>
            <td>
                <a href="uredi.php?id=<?= (int)$r["id"] ?>">Uredi</a>
                <form method="POST" action="obrisi.php" style="display:inline"
                      onsubmit="return confirm('Obrisati proizvod?')">
                    <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                    <button type="submit">Obriši</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>