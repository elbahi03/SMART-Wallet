<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Wallet</title>
</head>
<body>
    <div>
        <form method="post" action="virifier.php">
            <label for="name">Nom d'utilisateur :</label>
            <input type="text" name="name" require>
            <label for="email">Votre email</label>
            <input type="email" name="email" require>
            <label for="password">Votre mots de passe :</label>
            <input type="password" name="password" require>
            <button type="submit">Creer votre compte</button>
        </form>
        <a href="./register.php">Vous avez déjà un compte ?</a>
    </div>
</body>
</html>