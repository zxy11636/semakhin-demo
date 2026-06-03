<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
$_currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SiteTemplate</title>
  <link rel="stylesheet" href="/project/assets/css/style.css" />
</head>

<body>

  <header class="site-header" id="site-header">
    <div class="container header-inner">

      <a href="<?= SITE_URL ?>/index.php" class="logo" aria-label="На главную">
        <span class="logo-icon">◈</span>
        <span class="logo-text"><?= SITE_NAME ?></span>
      </a>

      <nav class="main-nav" id="main-nav" aria-label="Основная навигация">
        <a href="<?= SITE_URL ?>/index.php" class="nav-link">Главная</a>
        <?php if (isLoggedIn()): ?>
          <a href="<?= SITE_URL ?>/pages/cabinet.php" class="nav-link">Кабинет</a>
          <a href="<?= SITE_URL ?>/pages/logout.php" class="nav-link nav-link--accent">Выйти</a>
        <?php else: ?>
          <a href="<?= SITE_URL ?>/pages/login.php" class="nav-link">Войти</a>
          <a href="<?= SITE_URL ?>/pages/register.php" class="nav-link nav-link--accent">Регистрация</a>
        <?php endif; ?>
      </nav>

      <button class="burger" id="burger-btn" aria-label="Открыть меню" aria-expanded="false" aria-controls="main-nav">
        <span></span><span></span><span></span>
      </button>

    </div>
  </header>

  <main class="site-main" id="main-content">