<?php require_once __DIR__ . '/../../core/helpers.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>

<body>
    <header class="topbar"><a class="brand" href="<?= e(BASE_URL) ?>/index.php">Digital Zakat And Charity Distribution
            System</a>
        <nav><a href="<?= e(BASE_URL) ?>/index.php">Home</a><?php if (!empty($_SESSION['user'])): ?><a
                    href="<?= e(BASE_URL) ?>/dashboard.php">Dashboard</a><a
                    href="<?= e(BASE_URL) ?>/donate.php">Donate</a><a href="<?= e(BASE_URL) ?>/history.php">History</a><a
                    href="<?= e(BASE_URL) ?>/profile.php">Profile</a><a
                    href="<?= e(BASE_URL) ?>/logout.php">Logout</a><?php else: ?><a
                    href="<?= e(BASE_URL) ?>/login.php">Login</a><a class="nav-cta"
                    href="<?= e(BASE_URL) ?>/register.php">Become a Donor</a><?php endif; ?></nav>
    </header>
    <main class="container">
        <?php if ($m = flash('success')): ?>
            <div class="alert success"><?= e($m) ?></div><?php endif; ?><?php if ($m = flash('error')): ?>
            <div class="alert error"><?= e($m) ?></div><?php endif; ?>