<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/garde.php';


$req = $pdo->prepare("
    SELECT
        t.amount,
        t.description,
        t.type,
        t.transaction_date,
        (
            SELECT c.name
            FROM categories AS c
            WHERE c.id = t.category_id
            AND c.user_id = t.user_id
        ) AS categorie
    FROM transactions AS t
    WHERE t.user_id = :user
    AND t.type = 'income'
");

$req->execute([
    ':user' => $_SESSION['user_id']
]);

$transactions = $req->fetchAll();

// print_r($transactions);

?>
<table>
    <thead>
        <tr>
            <th>Amount</th>
            <th>Description</th>
            <th>Type</th>
            <th>Date</th>
            <th>Category</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($transactions as $transaction): ?>
            <tr>
                <td><?= htmlspecialchars($transaction['amount']) ?></td>
                <td><?= htmlspecialchars($transaction['description']) ?></td>
                <td><?= htmlspecialchars($transaction['type']) ?></td>
                <td><?= htmlspecialchars($transaction['transaction_date']) ?></td>
                <td><?= htmlspecialchars($transaction['categorie'] ?? 'N/A') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

