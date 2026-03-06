<?php
session_start();
require_once 'fonctions/user.php';
$user = afficher_un_user_email($_POST['email']);

if (!$user) {
    header('location: login.php');
    exit;
}

if (md5($_POST['password']) === $user['hashed_password']) {
    $_SESSION['email'] = $user['email'];
    $_SESSION['is_admin'] = (bool)$user['is_admin'];
    header('location: dashboard.php');
    exit;
} else {
    header('location: login.php');
    exit;
}
