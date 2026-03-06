<?php

function ajouter_produit(string $name, string $departure_date, float $price, int $max_passagers)
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");
    $stmt = $db->prepare('INSERT INTO product (name, departure_date, price, max_passagers)VALUES (:name, :departure_date, :price, :max_passagers)');
    $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    $stmt->bindValue(':departure_date', $departure_date, PDO::PARAM_STR);
    $stmt->bindValue(':price', $price, PDO::PARAM_STR);
    $stmt->bindValue(':max_passagers', $max_passagers, PDO::PARAM_INT);
    return $stmt->execute();
}


function afficher_produit()
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");
    $stmt = $db->prepare('SELECT * FROM product');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function delete_product(int $id)
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");
    $stmt = $db->prepare('DELETE FROM product WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
}

function modifier_product($name, $departure_date, $price, $max_passagers)
{
    $pdo = new PDO('mysql:host=localhost;dbname=nom_de_la_base', 'root', '');
    if (!isset($_SESSION)) {
        session_start();
    }

    $product_id = $_SESSION['product_id'] ?? 0;
    $stmt = $pdo->prepare(" UPDATE product SET name = ?, departure_date = ?, price = ?, max_passagers = ?WHERE id = ? ");

    $stmt->execute([$name, $departure_date, $price, $max_passagers, $product_id]);

    return $stmt->rowCount() > 0;
}
