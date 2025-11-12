<?php
include 'entete.php';
if (!empty($_GET['id'])) {
    $article = getArticle($_GET['id']);
}
?>

<div class="home-content">
    <div class="overview-boxes">
        <div class="box">
            <form action="<?= !empty($_GET['id']) ? "../model/modifArticle.php" : "../model/ajoutArticle.php" ?>" method="post" enctype="multipart/form-data">
                <label for="nom_article">Nom de l'article</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($article['nom_article']) : "" ?>" type="text" name="nom_article" id="nom_article" placeholder="Veuillez saisir le nom">
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($article['id']) : "" ?>" type="hidden" name="id" id="id">
                <label for="id_categorie">Catégorie</label>
                <select name="id_categorie" id="id_categorie">
                    <?php
                    $categories = getCategorie();
                    if (!empty($categories) && is_array($categories)) {
                        foreach ($categories as $value) {
                            ?>
                            <option <?= !empty($_GET['id']) && $article['id_categorie'] == $value['id'] ? "selected" : "" ?> value="<?= htmlspecialchars($value['id']) ?>"><?= htmlspecialchars($value['libelle_categorie']) ?></option>
                            <?php
                        }
                    }
                    ?>
                </select>
                <label for="quantite">Quantité</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($article['quantite']) : "" ?>" type="number" name="quantite" id="quantite" placeholder="Veuillez saisir la quantité">
                <label for="prix_unitaire">Prix unitaire</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($article['prix_unitaire']) : "" ?>" type="number" name="prix_unitaire" id="prix_unitaire" placeholder="Veuillez saisir le prix">
                <label for="date_fabrication">Date de fabrication</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($article['date_fabrication']) : "" ?>" type="datetime-local" name="date_fabrication" id="date_fabrication">
                <label for="date_expiration">Date d'expiration</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($article['date_expiration']) : "" ?>" type="datetime-local" name="date_expiration" id="date_expiration">

                <label for="image">Image</label>
                <input type="file" name="image" id="image">

                <button type="submit">Valider</button>
                <?php
                if (!empty($_SESSION['message']['text'])) {
                    ?>
                    <div class="alert <?= htmlspecialchars($_SESSION['message']['type']) ?>">
                        <?= htmlspecialchars($_SESSION['message']['text']) ?>
                    </div>
                    <?php
                }
                ?>
            </form>
        </div>
        <div class="box">
            <table class="mtable">
                <tr>
                    <th>Nom article</th>
                    <th>Catégorie</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Date fabrication</th>
                    <th>Date expiration</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
                <?php
                $articles = getArticle();
                if (!empty($articles) && is_array($articles)) {
                    foreach ($articles as $value) {
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($value['nom_article']) ?></td>
                            <td><?= htmlspecialchars($value['libelle_categorie']) ?></td>
                            <td><?= htmlspecialchars($value['quantite']) ?></td>
                            <td><?= htmlspecialchars($value['prix_unitaire']) ?></td>
                            <td><?= date('d/m/y H:i:s', strtotime($value['date_fabrication'])) ?></td>
                            <td><?= date('d/m/y H:i:s', strtotime($value['date_expiration'])) ?></td>
                            <td><img width="100" height="100" src="<?= htmlspecialchars($value['image']) ?>" alt="<?= htmlspecialchars($value['nom_article']) ?>"></td>
                            <td><a href="?id=<?= htmlspecialchars($value['id']) ?>"><i class='bx bx-edit-alt'></i></a></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </table>
        </div>
    </div>
</div>

<?php
include 'pied.php';
?>
<?php
