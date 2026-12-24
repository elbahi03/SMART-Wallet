<?php
require __DIR__ . '/config/db.php';
session_start();
$erreurs = [];

$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$password = htmlspecialchars($_POST['password'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($name === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Email invalide.';
    if (strlen($password) < 8) $erreurs[] = '8 caractères minimum.';

    if (!$erreurs) {
        $verif = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $verif->execute([':email' => $email]);
        if ($verif->fetch()) {
            $erreurs[] = 'Cet email est déjà utilisé.';
            $_SESSION['erreur'] = $erreurs;
            header('Location: register.php');
        } else {
            $pdo->prepare('INSERT INTO users (name, email, password)
                VALUES (:name, :email, :password)')
                ->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':password' => password_hash($password, PASSWORD_DEFAULT)
                ]);

            $reqq = $pdo->prepare('SELECT * FROM users WHERE email = :email');
            $reqq->execute([':email' => $email]);
            $donnee_user = $reqq->fetch();
            $_SESSION['user_id'] = $donnee_user['id'];
            $_SESSION['user_name'] = $donnee_user['name'];
            header('Location: dashboard.php');
            exit;
        }
    } else {
        $_SESSION['erreur'] = $erreurs;
        header('Location: register.php');
    }
} else {
    header('Location: register.php');
};
