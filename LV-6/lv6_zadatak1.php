<?php

$student = [
    "Matej",
    "Srnka",
    "Stručni studij Računarstvo",
    "134256978",
    "3"
];

$auto = [
    "Citroen" => [
        "model" => "C4",
        "obujam_motora" => "1.2",
        "boja" => "crvena",
        "godina_proizvodnje" => 2004,
        "gorivo" => "Hibrid"
    ],
    "Mercedes" => [
        "model" => "Vito Mixo",
        "obujam_motora" => "2.1",
        "boja" => "bijela",
        "godina_proizvodnje" => 2024,
        "gorivo" => "Dizel"
    ]
];


class Kupac {
    private $ime;
    private $prezime;

    public function postaviIme($ime){
        $this->ime = $ime;
    }

    public function postaviPrezime($prezime){
        $this->prezime = $prezime;
    }

    public function opis(){
        return "Kupac je: " . strtoupper($this->ime) . " " . strtoupper($this->prezime);
    }
}

$kupacOPG = new Kupac();
$kupacOPG->postaviIme("Marijan");
$kupacOPG->postaviPrezime("Srbin");

$broj = 42;

function kvadrat($broj){
    return $broj * $broj;
}

?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadatak 1</title>
</head>
<body>
    
    <ul>
        <?php foreach ($student as $podatak) { ?>
            <li><?= htmlspecialchars($podatak) ?></li>
        <?php } ?>
    </ul>
    <hr>
    
    <?php foreach ($auto["Citroen"] as $kljuc => $vrijednost) { ?>
        <p>
            <?= htmlspecialchars($kljuc) ?>:
            <?= htmlspecialchars((string)$vrijednost) ?>
        </p>
    <?php } ?>
    <hr>

    <p>Model: <?= htmlspecialchars($auto["Mercedes"]["model"]) ?></p>
    <p>Obujam motora: <?= htmlspecialchars($auto["Mercedes"]["obujam_motora"]) ?></p>
    <p>Boja: <?= htmlspecialchars($auto["Mercedes"]["boja"]) ?></p>
    <p>Godina proizvodnje: <?= htmlspecialchars($auto["Mercedes"]["godina_proizvodnje"]) ?></p>
    <p>Gorivo: <?= htmlspecialchars($auto["Mercedes"]["gorivo"]) ?></p>
    <hr>

    <p>Kvadrat broja <?= $broj ?> je <?= kvadrat($broj) ?></p>
    <hr>

    <p><?= htmlspecialchars($kupacOPG->opis()) ?></p>

</body>
</html>
