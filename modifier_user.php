<?php
require_once 'fonctions/user.php';
$user = afficher_un_user($_GET['id']);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier Utilisateur</title>
</head>

<body>
    <h1>Modifier vos données</h1>

    <form action="handle_update_user.php" method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars($user['id'] ?? '') ?>">
        <input type=" email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="Changer votre email" required>

        <input type="password" name="password" placeholder="Changer votre mot de passe">
        <label>
            <input type="checkbox" name="is_admin" <?= $user['is_admin'] ? 'checked' : '' ?>>
            Admin
        </label>

        <button type="submit">Modifier</button>
    </form>

    <a href="index.php">Retour</a>
</body>

</html>