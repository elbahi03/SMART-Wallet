<?php
require __DIR__ . '/config/db.php';
session_start();

$erreurs = [];

$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$password = htmlspecialchars($_POST['password'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) header('Location: login.php?erreur=1');
    if (strlen($password) < 8) header('Location: login.php?erreur=1');

    if (!$erreurs) {
        $req = $pdo->prepare('SELECT * FROM users WHERE email = :email');
        $req->execute([':email' => trim($email ?? '')]);
        $membre = $req->fetch();
        if ($membre && password_verify($password ?? '', $membre['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $membre['id'];
            $_SESSION['user_name'] = $membre['name'];
            header('Location: dashboard.php');
            exit;
        } else header('Location: login.php?erreur=1');
    }
}
