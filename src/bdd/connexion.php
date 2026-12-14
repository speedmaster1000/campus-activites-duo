<?php
$serveur = "127.0.0.1";
$nomBDD = "mhe_campus_activite_duo";
$utilisateur = "root";
$motDePasse = "";
$dsn = "mysql:host=" . $serveur
    . ";port=3306;dbname=" . $nomBDD
    . ";charset=utf8mb4";

$pdo = new PDO($dsn, $utilisateur, $motDePasse);
$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);