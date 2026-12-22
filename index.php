<?php
require __DIR__ . '/config/db.php';
$titre = 'Smart Wallet';
require __DIR__ . '/includes/header.php';
?>
<h1><?= htmlspecialchars($titre) ?></h1>
<?php require __DIR__ . '/includes/footer.php'; ?>