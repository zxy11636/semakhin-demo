<?php
?>

</main>

<footer class="site-footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <span class="logo-icon">◈</span>
      <span class="logo-text"><?= SITE_NAME ?></span>
    </div>
    <nav class="footer-nav" aria-label="Навигация в подвале">
      <a href="<?= SITE_URL ?>/index.php">Главная</a>
      <?php if (isLoggedIn()): ?>
        <a href="<?= SITE_URL ?>/pages/cabinet.php">Кабинет</a>
        <a href="<?= SITE_URL ?>/pages/logout.php">Выйти</a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/pages/login.php">Войти</a>
        <a href="<?= SITE_URL ?>/pages/register.php">Регистрация</a>
      <?php endif; ?>
    </nav>
    <p class="footer-copy">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Все права защищены.</p>
  </div>
</footer>

<script src="/project/assets/js/main.js"></script>
</body>

</html>