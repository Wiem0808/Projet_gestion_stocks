<?php
session_start();
global $connexion;
include 'connexion.php';
$nom_base = 'gestion_stock_mw';

if (
    !empty($_POST['nom_article']) &&
    !empty($_POST['id_categorie']) &&
    !empty($_POST['quantite']) &&
    !empty($_POST['prix_unitaire']) &&
    !empty($_POST['date_fabrication']) &&
    !empty($_POST['date_expiration']) &&
    !empty($_FILES['image']['name'])
) {
    $sql = "INSERT INTO $nom_base.article(nom_article, id_categorie, quantite, prix_unitaire, date_fabrication, date_expiration, image)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $req = $connexion->prepare($sql);
    $name = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $folder = "../public/images/";
    $destination = $folder . $name;

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if (move_uploaded_file($tmp, $destination)) {
        $req->execute(array(
            $_POST['nom_article'],
            $_POST['id_categorie'],
            $_POST['quantite'],
            $_POST['prix_unitaire'],
            $_POST['date_fabrication'],
            $_POST['date_expiration'],
            $destination
        ));

        if ($req->rowCount() != 0) {
            $_SESSION['message']['text'] = "Article ajouté avec succès";
            $_SESSION['message']['type'] = "success";
        } else {
            $_SESSION['message']['text'] = "Une erreur est survenue lors de l'ajout de l'article";
            $_SESSION['message']['type'] = "danger";
        }
    } else {
        $_SESSION['message']['text'] = "Une erreur s'est produite lors de l'importation de l'image de l'article";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Veuillez remplir tous les champs";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/article.php');
exit();
?>
