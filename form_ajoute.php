<?php
require __DIR__ . '/includes/garde.php';
require __DIR__ . '/config/db.php';

$amount = trim($_POST['amount'] ?? '');
$description = trim($_POST['description'] ?? '');
$type = $_POST['type'] ?? '';
$transaction_date = $_POST['transaction_date'] ?? '';
$user_id = (int) ($_SESSION['user_id'] ?? 0);
$category_id = (int) ($_POST['category_id'] ?? 0);
$date = DateTime::createFromFormat('!Y-m-d', $transaction_date);

if (
    $amount <= 0
    || $description === '' || mb_strlen($description) > 255
    || !in_array($type, ['income', 'expense'], true)
    || !$date || $date->format('Y-m-d') !== $transaction_date
    || $category_id <= 0
) {
    exit('Données invalides');
}else {
    $data = $pdo->prepare('INSERT INTO transactions (amount, description, type, transaction_date, user_id, category_id)
                           VALUE (:amount, :description, :type, :transaction_date, :user_id, :category_id)');
    $data->execute([
        'amount' => $amount,
        'description' => $description,
        'type' => $type,
        'transaction_date' => $transaction_date,
        'user_id' => $user_id,
        'category_id' => $category_id
    ]);
    $data->fetch();
    if($type === "income"){
          header('Location: incomes.php');
          exit;
    }else{
        header('Location: expenses.php');
        exit;
    }
}
