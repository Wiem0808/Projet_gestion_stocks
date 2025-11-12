<?php
include 'connexion.php';

function getArticle($id = null) {
    global $connexion;
    if (!empty($id)) {
        $sql = "SELECT nom_article, libelle_categorie, quantite, prix_unitaire, date_fabrication, date_expiration, id_categorie, a.id,image
         FROM article AS a, categorie_article AS c WHERE a.id_categorie = c.id AND a.id = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id));
        return $req->fetch();
    } else {
        $sql = "SELECT nom_article, libelle_categorie, quantite, prix_unitaire, date_fabrication, date_expiration, id_categorie,a.id ,image 
      FROM article AS a, categorie_article AS c WHERE a.id_categorie = c.id";
        $req = $connexion->query($sql);
        return $req->fetchAll();
    }
}

function getClient($id = null) {
    global $connexion;
    if (!empty($id)) {
        $sql = "SELECT * FROM client WHERE id = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id));
        return $req->fetch();
    } else {
        $sql = "SELECT * FROM client";
        $req = $connexion->query($sql);
        return $req->fetchAll();
    }
}

function getVente($id = null) {
    global $connexion;
    if (!empty($id)) {
        $sql = "SELECT v.id, nom_article, nom, prenom, v.quantite, prix, date_vente, v.id, prix_unitaire, adresse, telephone
                FROM client AS c, vente AS v, article AS a
                WHERE v.id_article = a.id AND v.id_client = c.id AND v.id = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id));
        return $req->fetch();
    } else {
        $sql = "SELECT v.id, nom_article, nom, prenom, v.quantite, prix, date_vente, v.id_article, v.id_client
                FROM client AS c, vente AS v, article AS a WHERE v.id_article = a.id AND v.id_client = c.id";
        $req = $connexion->query($sql);
        return $req->fetchAll();
    }
}

function getCommande($id = null) {
    global $connexion;
    if (!empty($id)) {
        $sql = "SELECT co.id, nom_article, nom, prenom, co.quantite, prix, date_commande, co.id_article, prix_unitaire, adresse, telephone
                FROM fournisseur AS f, commande AS co, article AS a
                WHERE co.id_article = a.id AND co.id_fournisseur = f.id AND co.id = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id));
        return $req->fetch();
    } else {
        $sql = "SELECT co.id, nom_article, nom, prenom, co.quantite, prix, date_commande, co.id_article, co.id_fournisseur
                FROM fournisseur AS f, commande AS co, article AS a WHERE co.id_article = a.id AND co.id_fournisseur = f.id";
        $req = $connexion->query($sql);
        return $req->fetchAll();
    }
}

function getFournisseur($id = null) {
    global $connexion;
    if (!empty($id)) {
        $sql = "SELECT * FROM fournisseur WHERE id = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id));
        return $req->fetch();
    } else {
        $sql = "SELECT * FROM fournisseur";
        $req = $connexion->query($sql);
        return $req->fetchAll();
    }
}

function getAllCommande() {
    global $connexion;
    $sql = "SELECT COUNT(*) AS nbre FROM commande";
    $req = $connexion->query($sql);
    $req->execute();
    return $req->fetch();
}

function getAllVente() {
    global $connexion;
    $sql = "SELECT COUNT(*) AS nbre FROM vente WHERE etat = ?";
    $req = $connexion->prepare($sql);
    $req->execute(array(1));
    return $req->fetch();
}

function getAllArticle() {
    global $connexion;
    $sql = "SELECT COUNT(*) AS nbre FROM article";
    $req = $connexion->query($sql);
    $req->execute();
    return $req->fetch();
}

function getCA() {
    global $connexion;
    $sql = "SELECT SUM(prix) AS prix FROM vente";
    $req = $connexion->query($sql);
    $req->execute();
    return $req->fetch();
}

function getLastVente() {
    global $connexion;
    $sql = "SELECT nom_article, prenom, nom, v.quantite, prix, date_vente, v.id, id_article FROM client AS c, vente AS v, article AS a WHERE v.id_client = c.id AND etat = ? ORDER BY date_vente DESC LIMIT 10";
    $req = $connexion->prepare($sql);
    $req->execute(array(1));
    return $req->fetchAll();
}

function getMostVente() {
    global $connexion;
    $sql = "SELECT nom_article, SUM(prix) AS prix 
            FROM client AS c, vente AS v, article AS a WHERE v.id_client = c.id AND etat = ?
            GROUP BY a.id                                     
            ORDER BY SUM(prix) DESC LIMIT 10";
    $req = $connexion->prepare($sql);
    $req->execute(array(1));
    return $req->fetchAll();
}

function getCategorie($id = null) {
    global $connexion;
    if (!empty($id)) {
        $sql = "SELECT * FROM categorie_article WHERE id = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id));
        return $req->fetch();
    } else {
        $sql = "SELECT * FROM categorie_article";
        $req = $connexion->query($sql);
        return $req->fetchAll();
    }
}
?>
