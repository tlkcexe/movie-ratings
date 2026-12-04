<?php
// Αναμένει τις μεταβλητές $pageTitle και $heading από τη σελίδα που το καλεί.
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1><?= e($heading) ?></h1>
        <nav>
            <a href="index.php">Αρχική</a>
            <a href="admin.php">Διαχείριση</a>
            <?php if (is_admin()): ?>
                <a href="logout.php">Αποσύνδεση</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?php if ($flash): ?>
            <p class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
        <?php endif; ?>
