<?php

 session_start();
 $nom_serveur = "localhost";
 $nom_base_de_donnes = "gestion_stock_mw";
 $utilisateur = "root";
 $mot_de_passe = '';


try {
    $connexion = new PDO("mysql:host=$nom_serveur;dbname=$nom_base_de_donnes", $utilisateur, $mot_de_passe);
     $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     return $connexion;
}catch (Exception $e){

    die("Erreur de connexion  : " . $e->getMessage());
}
?>