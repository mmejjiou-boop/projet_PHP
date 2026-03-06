<?php
function ajouter_user(string $email, string $password, bool $is_admin)
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $db->prepare('INSERT INTO user (email, hashed_password, is_admin) VALUES (:email, :hashed_password, :is_admin)');
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':hashed_password', $password_hash, PDO::PARAM_STR);
    $stmt->bindValue(':is_admin', (int)$is_admin, PDO::PARAM_INT);

    return $stmt->execute();
}


function afficher_user()
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");
    $stmt = $db->prepare('SELECT * FROM user');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function afficher_un_user(int $id)
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");
    $stmt = $db->prepare('SELECT * FROM user WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function afficher_un_user_email(string $email)
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");
    $stmt = $db->prepare('SELECT * FROM user WHERE email = :email');
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



function delete_user(int $id)
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");
    $stmt = $db->prepare('DELETE FROM user WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
}

function modifier_user(int $id, string $email, string  $password, bool $admin)
{
    $db = new PDO("mysql:host=localhost;dbname=space;port=8889", "root", "root");
    $stmt = $db->prepare("UPDATE user SET email = :email , hashed_password = :password , is_admin = :admin  WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->bindValue(':password', $password, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':admin', $admin, PDO::PARAM_BOOL);
    $stmt->execute();
}
