<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

if (isLoggedIn()) {
  header('Location: ' . SITE_URL . '/index.php');
  exit;
}

$errors = [];
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email    = trim($_POST['email']    ?? '');
  $password = $_POST['password']      ?? '';

  if (empty($email) || empty($password)) {
    $errors[] = 'Заполните все поля.';
  } else {
    $result = loginUser($email, $password);
    if ($result['success']) {
      header('Location: ' . SITE_URL . '/pages/cabinet.php');
      exit;
    } else {
      $errors[]  = $result['message'];
      $oldEmail  = htmlspecialchars($email);
    }
  }
}

$pageTitle = 'Вход';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-section">
  <div class="auth-container">
    <div class="auth-card">

      <div class="auth-header">
        <div class="auth-icon" aria-hidden="true">◈</div>
        <h1 class="auth-title">Добро пожаловать</h1>
        <p class="auth-sub">Нет аккаунта? <a href="<?= SITE_URL ?>/pages/register.php">Зарегистрируйтесь</a></p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert--error" role="alert">
          <?= htmlspecialchars($errors[0]) ?>
        </div>
      <?php endif; ?>

      <form class="auth-form" method="POST" action="" novalidate>

        <div class="form-group">
          <label for="email" class="form-label">E-mail</label>
          <input
            type="email"
            id="email"
            name="email"
            class="form-input"
            value="<?= $oldEmail ?>"
            placeholder="example@mail.com"
            required
            autocomplete="email" />
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Пароль</label>
          <div class="input-wrap">
            <input
              type="password"
              id="password"
              name="password"
              class="form-input"
              placeholder="Ваш пароль"
              required
              autocomplete="current-password" />
            <button type="button" class="toggle-password" data-target="password" aria-label="Показать/скрыть пароль">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn--primary btn--full">
          Войти
        </button>

      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>