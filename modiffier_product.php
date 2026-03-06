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
    <h1>Modifier votre voyage</h1>

    <form action="handle_product.php" method="post">
        <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id'] ?? '') ?>">
        <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" placeholder="Nom du voyage" required>
        <input type="date" name="departure_date" value="<?= htmlspecialchars($product['departure_date'] ?? '') ?>" required>
        <input type="number" name="price" value="<?= htmlspecialchars($product['price'] ?? '') ?>" placeholder="prix" required>
        <input type="number" name="max_passagers" value="<?= htmlspecialchars($product['max_passagers'] ?? '') ?>" placeholder="Nb de passager max" required>
        <button type="submit">Modifier</button>


    </form>

    <a href="index.php">Retour</a>


</body>

</html>