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
    <p><a href="./incomes.php"></a>Voir votre Revenus</p>
    <p><a href="./expenses.php"></a>Voir votre dépenses</p>
</body>

</html>