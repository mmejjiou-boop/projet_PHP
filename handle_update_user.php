<?php
require_once 'fonctions/user.php';

if (isset($_POST['id']) && isset($_POST['email']) && isset($_POST['password'])) {
    $id = (int) $_POST['id'];
    modifier_user($id, $_POST['email'], md5($_POST['password']), isset($_POST['is_admin']));
}
header("Location: index.php");
exit;
