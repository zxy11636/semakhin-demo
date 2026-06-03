<?php

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$pdo  = getDB();
$stmt = $pdo->query(
  'SELECT p.*, u.username, c.name AS category_name
     FROM posts p
     LEFT JOIN users      u ON u.id = p.user_id
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.status = "published"
     ORDER BY p.created_at DESC
     LIMIT 12'
);
$posts = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero" aria-labelledby="hero-heading">
  <div class="hero-bg" aria-hidden="true">
    <div class="hero-blob hero-blob--1"></div>
    <div class="hero-blob hero-blob--2"></div>
    <div class="hero-grid"></div>
  </div>
  <div class="container hero-content">
    <span class="hero-badge">Стартовый шаблон</span>
    <h1 class="hero-heading" id="hero-heading">
      Создавайте сайты<br /><em>быстро и чисто</em>
    </h1>
    <p class="hero-sub">
      Полнофункциональный шаблон на чистом PHP&nbsp;8, MySQL и Vanilla JS.
      Адаптируйте под любую тематику за 5–10 минут.
    </p>
    <div class="hero-actions">
      <?php if (!isLoggedIn()): ?>
        <a href="<?= SITE_URL ?>/pages/register.php" class="btn btn--primary">Начать сейчас</a>
        <a href="<?= SITE_URL ?>/pages/login.php" class="btn btn--ghost">Войти</a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/pages/cabinet.php" class="btn btn--primary">Личный кабинет</a>
      <?php endif; ?>
    </div>
    <div class="hero-stats">
      <div class="stat"><span class="stat-num">5+</span><span class="stat-label">минут</span></div>
      <div class="stat-sep"></div>
      <div class="stat"><span class="stat-num">PHP 8</span><span class="stat-label">нативный</span></div>
      <div class="stat-sep"></div>
      <div class="stat"><span class="stat-num">0</span><span class="stat-label">зависимостей</span></div>
    </div>
  </div>
</section>

<section class="posts-section" aria-labelledby="posts-heading">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title" id="posts-heading">Последние записи</h2>
      <p class="section-sub">Данные загружаются из базы данных в реальном времени</p>
    </div>

    <?php if (empty($posts)): ?>
      <p class="empty-state">Записей пока нет. Добавьте их в базу данных.</p>
    <?php else: ?>
      <div class="posts-grid">
        <?php foreach ($posts as $index => $post): ?>
          <article class="card" style="--card-index: <?= $index ?>">
            <div class="card-cover">
              <img
                src="<?= SITE_URL ?>/<?= htmlspecialchars($post['cover']) ?>"
                alt="<?= htmlspecialchars($post['title']) ?>"
                loading="lazy"
                onerror="this.src='<?= SITE_URL ?>/assets/images/default_cover.png'" />
              <?php if ($post['category_name']): ?>
                <span class="card-badge"><?= htmlspecialchars($post['category_name']) ?></span>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <h3 class="card-title"><?= htmlspecialchars($post['title']) ?></h3>
              <?php if ($post['excerpt']): ?>
                <p class="card-excerpt"><?= htmlspecialchars($post['excerpt']) ?></p>
              <?php endif; ?>
              <footer class="card-footer">
                <span class="card-author">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                  </svg>
                  <?= htmlspecialchars($post['username']) ?>
                </span>
                <time class="card-date" datetime="<?= $post['created_at'] ?>">
                  <?= date('d.m.Y', strtotime($post['created_at'])) ?>
                </time>
              </footer>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="features-section" aria-labelledby="features-heading">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title" id="features-heading">Что включено</h2>
    </div>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon" aria-hidden="true">🔐</div>
        <h3>Авторизация</h3>
        <p>Регистрация, вход, выход. password_hash() и PHP Sessions.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon" aria-hidden="true">🗄️</div>
        <h3>База данных</h3>
        <p>PDO + MySQL. Защита от SQL-инъекций через prepared statements.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon" aria-hidden="true">👤</div>
        <h3>Личный кабинет</h3>
        <p>Редактирование профиля, загрузка аватара.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon" aria-hidden="true">📱</div>
        <h3>Адаптивный дизайн</h3>
        <p>Flexbox, Grid, мобильное меню — без внешних библиотек.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon" aria-hidden="true">⚡</div>
        <h3>Чистый стек</h3>
        <p>HTML5, CSS3, Vanilla JS, PHP 8+. Никаких фреймворков.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon" aria-hidden="true">🎨</div>
        <h3>CSS-переменные</h3>
        <p>Легко меняйте цвета и шрифты через :root переменные.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>