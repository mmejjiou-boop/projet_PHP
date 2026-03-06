<?php
require_once 'handle_product.php';

$lesProducts = afficher_produit();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits</title>
</head>
<style>

</style>

<body>
    <h1>reserver un voyage</h1>
    <form method="post">
        <input type="text" name="name" placeholder="Nom du produit" required>
        <input type="date" name="departure_date" required>
        <input type="number" step="0.01" name="price" placeholder="Prix" required>
        <input type="number" name="max_passagers" placeholder="Nombre maximum de passagers" required>
        <button type="submit">Ajouter</button>
    </form>

    <h2>Liste des produits</h2>
    <ul>
        <?php foreach ($lesProducts as $product) { ?>
            <li>
                <?= htmlspecialchars($product['name']) ?> - <?= htmlspecialchars($product['departure_date']) ?> - <?= htmlspecialchars($product['price']) ?> € - <?= htmlspecialchars($product['max_passagers']) ?> places
                <form action="handle_product.php" method="post">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <button type="submit">supprimer</button>
                    <a href="modiffier_product.php">modifier</a>
                </form>
            </li>
        <?php } ?>
    </ul>
    <a href="index.php">retour à l'accuil</a>
</body>

</html>