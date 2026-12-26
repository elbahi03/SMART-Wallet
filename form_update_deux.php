<?php
require __DIR__ . '/config/db.php';
session_start();

$id = (int) ($_POST['id'] ?? 0);
$amount = trim($_POST['amount'] ?? '');
$description = trim($_POST['description'] ?? '');
$type = $_POST['type'] ?? '';
$transaction_date = $_POST['transaction_date'] ?? '';
$user_id = (int) ($_SESSION['user_id'] ?? 0);
$category_id = (int) ($_POST['category_id'] ?? 0);
$date = DateTime::createFromFormat('!Y-m-d', $transaction_date);

if (
    $id <= 0
    || $amount <= 0
    || $description === '' || mb_strlen($description) > 255
    || !in_array($type, ['income', 'expense'], true)
    || !$date || $date->format('Y-m-d') !== $transaction_date
    || $category_id <= 0
) {
    exit('Données invalides');
}

$check_category = $pdo->prepare(
    'SELECT id FROM categories
     WHERE id = :category_id AND user_id = :user_id'
);

$check_category->execute([
    'category_id' => $category_id,
    'user_id' => $user_id
]);

if (!$check_category->fetch()) {
    exit('Catégorie invalide');
}

$update_ligne = $pdo->prepare(
    'UPDATE transactions
     SET amount = :amount,
         description = :description,
         type = :type,
         transaction_date = :transaction_date,
         category_id = :category_id
     WHERE id = :id AND user_id = :user_id'
);

$update_ligne->execute([
    'amount' => $amount,
    'description' => $description,
    'type' => $type,
    'transaction_date' => $transaction_date,
    'category_id' => $category_id,
    'id' => $id,
    'user_id' => $user_id
]);

if ($update_ligne->rowCount() > 0) {
    header('Location: expenses.php?modification="Transaction modifiée avec succès"');
} else {
    header('Location: expenses.php?modification="false"');
}
?>
