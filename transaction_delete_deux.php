<?php
require __DIR__ . '/config/db.php';
session_start();

$id_delete = $_POST['id_delete'] ?? 0;

if ($id_delete <= 0) {
    exit('Données invalides');
}else {
    $delete = $pdo->prepare('DELETE
                             FROM transactions
                             WHERE id = :id ');
    $delete->execute([
        ':id'=> $id_delete  
    ]);
    $delete->fetch();
    header('Location: expenses.php?supprimer="delete avec succès"');
}