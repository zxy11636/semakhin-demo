<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

if (isLoggedIn()) {
  header('Location: ' . SITE_URL . '/index.php');
  exit;
}

$errors  = [];
$success = '';
$old     = ['username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $username  = trim($_POST['username']  ?? '');
  $email     = trim($_POST['email']     ?? '');
  $password  = $_POST['password']       ?? '';
  $password2 = $_POST['password2']      ?? '';

  if (mb_strlen($username) < 3 || mb_strlen($username) > 60) {
    $errors[] = 'Имя пользователя должно содержать от 3 до 60 символов.';
  }
  if (!preg_match('/^[A-Za-zА-Яа-яЁё0-9_\-]+$/u', $username)) {
    $errors[] = 'Имя может содержать только буквы, цифры, _ и -.';
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный e-mail адрес.';
  }
  if (!validatePassword($password)) {
    $errors[] = 'Пароль должен содержать минимум 8 символов, включая букву и цифру.';
  }
  if ($password !== $password2) {
    $errors[] = 'Пароли не совпадают.';
  }

  $old['username'] = htmlspecialchars($username);
  $old['email']    = htmlspecialchars($email);

  if (empty($errors)) {
    $result = registerUser($username, $email, $password);
    if ($result['success']) {
      $success = $result['message'];
    } else {
      $errors[] = $result['message'];
    }
  }
}

$pageTitle = 'Регистрация';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-section">
  <div class="auth-container">
    <div class="auth-card">

      <div class="auth-header">
        <div class="auth-icon" aria-hidden="true">◈</div>
        <h1 class="auth-title">Создать аккаунт</h1>
        <p class="auth-sub">Уже есть аккаунт? <a href="<?= SITE_URL ?>/pages/login.php">Войдите</a></p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert--error" role="alert">
          <ul class="alert-list">
            <?php foreach ($errors as $e): ?>
              <li><?= $e ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert--success" role="alert">
          <?= htmlspecialchars($success) ?>
          <br><a href="<?= SITE_URL ?>/pages/login.php" class="btn btn--primary" style="margin-top:1rem;display:inline-block;">Войти</a>
        </div>
      <?php else: ?>

        <form class="auth-form" method="POST" action="" novalidate id="register-form">

          <div class="form-group">
            <label for="username" class="form-label">Имя пользователя</label>
            <input
              type="text"
              id="username"
              name="username"
              class="form-input"
              value="<?= $old['username'] ?>"
              placeholder="Ваш никнейм"
              required
              autocomplete="username"
              minlength="3"
              maxlength="60" />
            <span class="form-hint">От 3 до 60 символов: буквы, цифры, _ и -</span>
          </div>

          <div class="form-group">
            <label for="email" class="form-label">E-mail</label>
            <input
              type="email"
              id="email"
              name="email"
              class="form-input"
              value="<?= $old['email'] ?>"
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
                placeholder="Минимум 8 символов"
                required
                autocomplete="new-password" />
              <button type="button" class="toggle-password" data-target="password" aria-label="Показать/скрыть пароль">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
              </button>
            </div>
            <div class="password-strength" id="password-strength">
              <div class="strength-bar">
                <div class="strength-fill" id="strength-fill"></div>
              </div>
              <span class="strength-label" id="strength-label"></span>
            </div>
          </div>

          <div class="form-group">
            <label for="password2" class="form-label">Подтвердите пароль</label>
            <div class="input-wrap">
              <input
                type="password"
                id="password2"
                name="password2"
                class="form-input"
                placeholder="Повторите пароль"
                required
                autocomplete="new-password" />
              <button type="button" class="toggle-password" data-target="password2" aria-label="Показать/скрыть пароль">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
              </button>
            </div>
            <span class="form-hint match-hint" id="match-hint"></span>
          </div>

          <button type="submit" class="btn btn--primary btn--full">
            Зарегистрироваться
          </button>

        </form>

      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>