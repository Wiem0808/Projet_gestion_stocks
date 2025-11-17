# Application de Gestion de Stock – README

Ce projet est une application PHP dédiée à la gestion des stock.

## 📌 Description

Cette application est un système complet de **gestion de stock**, développée en **PHP** avec une base de données **MySQL**. Elle permet de gérer les articles, les catégories, les fournisseurs, les clients et les ventes, tout en assurant un suivi efficace des niveaux de stock.

## 🚀 Fonctionnalités principales

* Gestion des articles (ajout, modification, suppression)
* Gestion des catégories
* Gestion des clients
* Gestion des fournisseurs
* Gestion des ventes (effectuer et annuler une vente)
* Gestion des commandes
* Calcul automatique des prix et quantités
* Génération et impression des reçus de vente
* Tableau de bord pour visualiser l'état global du stock

## 🛠️ Technologies utilisées

* **PHP** (backend)
* **MySQL** (base de données)
* **HTML / CSS / JavaScript** pour l'interface


## 📦 Installation

1. Cloner ou télécharger le projet.
2. Importer la base de données (`.sql`) dans MySQL.
3. Configurer la connexion à la base de données dans `config.php`.
4. Démarrer un serveur local (WAMP, XAMPP, Laragon...).
5. Ouvrir l'application dans le navigateur via :

   ```
   http://localhost/8080
   ```

## 📁 Structure du projet

Voici une première partie de la structure du projet :

```
model/
├── Login.php
├── ajoutArticle.php
├── ajoutCategorie.php
├── ajoutClient.php
├── ajoutCommande.php
├── ajoutFournisseur.php
├── ajoutVente.php
├── annuleVente.php
├── connexion.php
├── function.php
├── logout.php
├── modifArticle.php
├── modifCategorie.php
├── modifClient.php
├── modifFournisseur.php
```


## 👤 Auteur

developed by Hsairi Wiem

N’hésite pas à me donner plus d’informations pour enrichir le README !
