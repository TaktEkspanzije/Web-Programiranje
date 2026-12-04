<?php
session_start();

function e($tekst) {
    return htmlspecialchars((string)$tekst, ENT_QUOTES, 'UTF-8');
}

function zahtijevajPrijavu() {
    if (empty($_SESSION["prijavljen"])) {
        header("Location: prijava.php");
        exit;
    }
}

function zahtijevajTrgovca() {
    zahtijevajPrijavu();
    if (($_SESSION["uloga"] ?? "") !== "trgovac") {
        header("Location: ispis.php");
        exit;
    }
}

function postaviSesiju($korisnik) {
    session_regenerate_id(true);
    $_SESSION["prijavljen"] = true;
    $_SESSION["email"]      = $korisnik["email"];
    $_SESSION["ime"]        = $korisnik["ime"];
    $_SESSION["prezime"]    = $korisnik["prezime"];
    $_SESSION["uloga"]      = $korisnik["uloga"];
}

function postaviPoruku($poruka) {
    $_SESSION["poruka"] = $poruka;
}

function dohvatiPoruku() {
    $p = $_SESSION["poruka"] ?? null;
    unset($_SESSION["poruka"]);
    return $p;
}