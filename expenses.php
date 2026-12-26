<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/garde.php';


$req = $pdo->prepare("
    SELECT
        t.id,
        t.category_id,
        t.amount,
        t.description,
        t.type,
        t.transaction_date,
        c.name AS categorie
    FROM transactions AS t
    LEFT JOIN categories AS c
        ON c.id = t.category_id AND c.user_id = t.user_id
    WHERE t.user_id = :user and type = 'expense'
");

$req->execute([':user' => $_SESSION['user_id']]);
$transactions = $req->fetchAll();

// Catégories de l'utilisateur, pour la liste du formulaire
$reqCat = $pdo->prepare("SELECT id, name FROM categories WHERE user_id = :user ORDER BY name");
$reqCat->execute([':user' => $_SESSION['user_id']]);
$categories = $reqCat->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes revenus</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem; color: #1d2b24; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: .7rem; text-align: left; border-bottom: 1px solid #d5ddd8; }
        button { padding: .45rem .9rem; border: 1px solid #1f6b4a; border-radius: 4px;
                 background: #1f6b4a; color: #fff; cursor: pointer; }
        button.annuler { background: #fff; color: #1f6b4a; }

        /* Ne pas mettre "display" sur [popover] : il resterait toujours visible */
        [popover] { width: min(360px, 90vw); padding: 1.5rem; border: 0; border-radius: 8px;
                    box-shadow: 0 10px 40px rgb(0 0 0 / .25); }
        [popover]::backdrop { background: rgb(0 0 0 / .45); }
        [popover] h2 { margin-top: 0; }
        [popover] label { display: block; margin-bottom: .8rem; }
        [popover] input, [popover] select { display: block; box-sizing: border-box;
                    width: 100%; margin-top: .25rem; padding: .5rem; }
        .actions { display: flex; justify-content: flex-end; gap: .5rem; }
    </style>
</head>
<body>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>Amount</th>
            <th>Description</th>
            <th>Type</th>
            <th>Date</th>
            <th>Category</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($transactions as $transaction): ?>
            <?php $id = (int) $transaction['id']; ?>
            <tr>
                <td><?= htmlspecialchars($transaction['amount']) ?></td>
                <td><?= htmlspecialchars($transaction['description'] ?? '') ?></td>
                <td><?= htmlspecialchars($transaction['type']) ?></td>
                <td><?= htmlspecialchars($transaction['transaction_date']) ?></td>
                <td><?= htmlspecialchars($transaction['categorie'] ?? 'N/A') ?></td>
                <td>
                    <button type="button" popovertarget="edit-<?= $id ?>">Modifier</button>

                    <div id="edit-<?= $id ?>" popover>
                        <h2>Modifier la transaction</h2>
                        <form action="form_update_deux.php" method="post">
                            <input type="hidden" name="id" value="<?= $id ?>">

                            <label>Amount
                                <input type="number" name="amount" step="0.01" min="0" required
                                       value="<?= htmlspecialchars($transaction['amount']) ?>">
                            </label>

                            <label>Description
                                <input type="text" name="description"
                                       value="<?= htmlspecialchars($transaction['description'] ?? '') ?>">
                            </label>

                            <label>Type
                                <select name="type">
                                    <option value="income" <?= $transaction['type'] === 'income' ? 'selected' : '' ?>>income</option>
                                    <option value="expense" <?= $transaction['type'] === 'expense' ? 'selected' : '' ?>>expense</option>
                                </select>
                            </label>

                            <label>Date
                                <input type="date" name="transaction_date" required
                                       value="<?= date('Y-m-d', strtotime($transaction['transaction_date'])) ?>">
                            </label>

                            <label>Catégorie
                                <select name="category_id">
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= (int) $category['id'] ?>"
                                            <?= $category['id'] == $transaction['category_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>

                            <div class="actions">
                                <button type="button" class="annuler"
                                        popovertarget="edit-<?= $id ?>" popovertargetaction="hide">Annuler</button>
                                <button type="submit">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </td>
                <td>
                    <form action="transaction_delete_deux.php" method="post" >
                        <input type="hidden" name="id_delete" value="<?=  $transaction['id'] ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

</body>
</html>