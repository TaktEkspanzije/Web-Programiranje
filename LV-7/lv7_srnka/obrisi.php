<?php
require "zastita.php";
zahtijevajTrgovca();
require "spoj.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
    if ($id !== false) {
        $stmt = $conn->prepare("DELETE FROM proizvodi WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        postaviPoruku("Proizvod je obrisan.");
    }
}
header("Location: ispis.php");
exit;