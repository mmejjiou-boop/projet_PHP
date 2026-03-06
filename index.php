<?php
require_once 'fonctions/user.php';
$files = afficher_user();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
   <meta charset="UTF-8">
   <title>Users</title>
</head>

<body>
   <h1>Créé un compte</h1>
   <form method="post">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Mot de passe" required>
      <label>
         <input type="checkbox" name="is_admin">
         Admin
      </label>
      <button type="submit">Ajouter</button>
   </form>

   <h2>Liste des utilisateurs</h2>
   <ul>
      <?php foreach ($files as $user) { ?>
         <li>
            <?= htmlspecialchars($user['email']) ?> - <?= $user['is_admin'] ? 'Admin' : 'User' ?>
            <form action="handle_delete_user.php" method="post">
               <input type="hidden" name="id" value="<?= $user['id'] ?>">
               <button type="submit">supprimer</button>
               <a href="modifier_user.php ?id=<?= $user['id'] ?>">modifier</a>
            </form>
         </li>
      <?php } ?>
   </ul>
   <a href="liste_product.php">voulez vous reserver un voyeage ?</a>
</body>

</html>