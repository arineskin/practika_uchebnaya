<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? APP_NAME;
$flash = get_flash();
$currentUser = current_user();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=<?= e(asset_version()) ?>">
</head>
<body>
<div class="site-shell">
    <header class="site-header">
        <div class="brand-block">
            <a class="brand-mark" href="<?= e(url()) ?>">PB</a>
            <div>
                <p class="brand-kicker">Digital stories & ideas</p>
                <a class="brand-name" href="<?= e(url()) ?>"><?= e(APP_NAME) ?></a>
            </div>
        </div>
        <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-nav">
            Меню
        </button>
        <nav class="site-nav" id="mobile-nav" data-menu>
            <a href="<?= e(url()) ?>">Главная</a>
            <?php if ($currentUser): ?>
                <span class="nav-user">Привет, <?= e($currentUser['name']) ?></span>
                <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                    <a href="<?= e(url('admin/index.php')) ?>">Админка</a>
                <?php endif; ?>
                <a href="<?= e(url('logout.php')) ?>">Выход</a>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Вход</a>
                <a class="nav-accent" href="<?= e(url('register.php')) ?>">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if ($flash): ?>
        <div class="flash flash--<?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <main class="page-content">
