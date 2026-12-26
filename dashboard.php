<?php
require __DIR__ . '/includes/garde.php';
require __DIR__ . '/config/db.php';
$username = $_SESSION['user_name'];
$debutMois = date('Y-m-01 00:00:00');
$finMois   = date('Y-m-t 23:59:59');

$kpi_total = $pdo->prepare('select (select SUM(amount) from transactions where type = "income" and user_id = :user_id ) AS total_icome,
                             (select SUM(amount) from transactions where type = "expense" and user_id = :user_id) AS total_expense,
                             (select SUM(amount) from transactions where type = "income" and user_id = :user_id) - (select SUM(amount) from transactions where type = "expense" and user_id = :user_id) AS total');
        $kpi_total->execute([
            ':user_id' => $_SESSION['user_id'],
        ]);
$kpi_total = $kpi_total->fetch();
$kpi_mois = $pdo->prepare('select (select SUM(amount) from transactions where type = "income" and user_id = :user_id and transaction_date BETWEEN :debut AND :fin) AS total_icome,
                             (select SUM(amount) from transactions where type = "expense" and user_id = :user_id and transaction_date BETWEEN :debut AND :fin) AS total_expense,
                             (select SUM(amount) from transactions where type = "income" and user_id = :user_id and transaction_date BETWEEN :debut AND :fin) - (select SUM(amount) from transactions where type = "expense" and user_id = :user_id and transaction_date BETWEEN :debut AND :fin) AS total');
        $kpi_mois->execute([
            ':user_id' => $_SESSION['user_id'],
            ':debut' => $debutMois,
            ':fin' => $finMois
        ]);
$kpi_mois = $kpi_mois->fetch();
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
    <h3>Resultat total :</h3>
    <div>
        total Revenus : <?= htmlspecialchars((string) $kpi_total["total_icome"]) ?>
    </div>
    <div>
        total Depences : <?= htmlspecialchars((string) $kpi_total["total_expense"]) ?>
    </div>
    <div>
        total accualle : <?= htmlspecialchars((string) $kpi_total["total"]) ?>
    </div>
     <h3>Resultat de cette mois :</h3>
    <div>
        total Revenus : <?= htmlspecialchars((string) $kpi_mois["total_icome"]) ?>
    </div>
    <div>
        total Depences : <?= htmlspecialchars((string) $kpi_mois["total_expense"]) ?>
    </div>
    <div>
        total accualle : <?= htmlspecialchars((string) $kpi_mois["total"]) ?>
    </div>
    <p><a href="./incomes.php">Voir votre Revenus</a></p>
    <p><a href="./expenses.php">Voir votre dépenses</a></p>
    <p><a href="./transaction_form.php">Ajouter un transactions</a></p>
    <p><a href="">Gere les categories</a></p>
</body>

</html>