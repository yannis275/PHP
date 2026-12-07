<?php

$hote = "mysql:host=host.docker.internal;dbname=social_network;charset=utf8mb4";
$utilisateur = "root";
$motDePasse = "my-secret-pw";

try {
    $connexionBDD = new PDO($hote, $utilisateur, $motDePasse);
} catch (\Throwable $th) {
    die($th->getMessage());
}
