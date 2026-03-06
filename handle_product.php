<?php
require_once 'fonctions/product.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        delete_product($id);
        header("Location: index_product.php");
        exit;
    }

    if (isset($_POST['name'], $_POST['departure_date'], $_POST['price'], $_POST['max_passagers'])) {
        $name = $_POST['name'];
        $departure_date = $_POST['departure_date'];
        $price = (float) $_POST['price'];
        $max_passagers = (int) $_POST['max_passagers'];

        if ($name !== '' && $departure_date !== '') {
            ajouter_produit($name, $departure_date, $price, $max_passagers);
        }

        header("Location: liste_product.php");
        exit;
    }

    if (isset($_POST['name'], $_POST['departure_date'], $_POST['price'], $_POST['max_passagers']) && !isset($_POST['product_id'])) {
        $name = $_POST['name'];
        $departure_date = $_POST['departure_date'];
        $price = (float) $_POST['price'];
        $max_passagers = (int) $_POST['max_passagers'];

        ajouter_produit($name, $departure_date, $price, $max_passagers);
        header("Location: liste_product.php");
        exit;
    }
}
