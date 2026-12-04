<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "opg_web";
 
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

$stmt = $conn->prepare("SELECT naziv, cijena FROM proizvodi WHERE id = ?");
$stmt->bind_param("i", $id);          // i = cijeli broj, d = decimalni, s = tekst
$stmt->execute();
$proizvod = $stmt->get_result()->fetch_assoc();   // null ako nema retka
