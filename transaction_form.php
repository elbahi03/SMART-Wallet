<?php
require __DIR__ . '/includes/garde.php';
require __DIR__ . '/config/db.php';



$categories_data = $pdo->prepare('SELECT * FROM categories
     WHERE user_id = :user_id'
);

$categories_data->execute(
    [
        "user_id" => $_SESSION['user_id']
    ]
);

$categories_list = $categories_data->fetchAll();


?>

<form action="form_ajoute.php" method="post">
    <label>Amount
        <input type="number" name="amount" step="0.01" min="0" required>
    </label>

    <label>Description
        <input type="text" name="description">
    </label>

    <label>Type
        <select name="type">
            <option value="income">income</option>
            <option value="expense">expense</option>
        </select>
    </label>

    <label>Date
        <input type="date" name="transaction_date" required>
    </label>

    <label>Catégorie
        <select name="category_id">
            <?php foreach ($categories_list as $category): ?>
                <option value="<?= (int) $category['id'] ?>">
                    <?= $category['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <div class="actions">
        <button type="submit">Enregistrer</button>
    </div>
</form>