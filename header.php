<?php
// includes/header.php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config.php';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' — ' . SITE_NAME : SITE_NAME; ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/fav.png">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-container">
        <div class="logo-area">
            <div class="logo-symbol">⛧</div>
            <a href="/" class="site-title">
                <h1><?php echo SITE_NAME; ?></h1>
                <span>журнал о сверхъестественном</span>
            </a>
        </div>
        
        <nav class="main-nav">
            <a href="/" class="nav-btn <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Главная</a>
            <a href="/articles.php" class="nav-btn <?php echo basename($_SERVER['PHP_SELF']) == 'articles.php' ? 'active' : ''; ?>">Статьи</a>
            <a href="/stories.php" class="nav-btn <?php echo basename($_SERVER['PHP_SELF']) == 'stories.php' ? 'active' : ''; ?>">Истории</a>
            <a href="/contacts.php" class="nav-btn <?php echo basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active' : ''; ?>">Контакты</a>
            <?php if (isLoggedIn()): ?>
                <a href="/profile.php" class="nav-btn">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></a>
                <?php if (isAdmin()): ?>
                    <a href="/admin/" class="nav-btn" style="background-color: #4a1a1a;">⚡ Админ</a>
                <?php endif; ?>
                <a href="/logout.php" class="nav-btn">Выйти</a>
            <?php else: ?>
                <a href="/login.php" class="nav-btn" >Вход</a>
                <a href="/register.php" class="nav-btn">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="main-content">