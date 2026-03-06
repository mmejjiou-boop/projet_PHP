<?php
require_once 'fonctions/user.php';

if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    delete_user($id);
}
header("Location: index.php");
exit;
