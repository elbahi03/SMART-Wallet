<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <p>se connecter :</p>
        <form action="virifier_login.php" method="post">
            <label for="email">Votre email :</label>
            <input type="text" name="email" require>
            <label for="password">Votre mot de passe :</label>
            <input type="text" name="password">
            <button type="submit">connecter</button>
        </form>
        <a href="register.php">Vous n'avons pas un compte ?</a>
    </div>
</body>
</html>