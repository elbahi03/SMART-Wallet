<?php
session_start();
$username = $_SESSION['user_name'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Dashboard </h1>
    <h2>Bonjour <?= htmlspecialchars($username)  ?>.</h2>
    <p><a href="./incomes.php">Voir votre Revenus</a></p>
    <p><a href="./expenses.php">Voir votre dépenses</a></p>
    <p><a href="./transaction_form.php">Ajouter un transactions</a></p>
    <p><a href="">Gere les categories</a></p>
</body>

</html>