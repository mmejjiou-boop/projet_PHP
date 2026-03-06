<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>connectez vous</h2>
    <form action="handle_login.php" method="post">
        <p>entrez votre mail:</p>
        <input type="email" name="email" placeholder="Email" required>
        <p>entrez votre mot de passe:</p>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <p>etes vous un admin?</p>
        <input type="checkbox" name="is_admin" require>
        <br><br>
        <button type="submit">me connecter</button>

    </form>
</body>

</html>