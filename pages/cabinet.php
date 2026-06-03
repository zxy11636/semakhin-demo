<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$user    = getCurrentUser();
$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $action = $_POST['action'] ?? '';

  if ($action === 'update_profile') {

    $newUsername = trim($_POST['username'] ?? '');

    if (mb_strlen($newUsername) < 3 || mb_strlen($newUsername) > 60) {
      $errors[] = 'Имя должно содержать от 3 до 60 символов.';
    } elseif (!preg_match('/^[A-Za-zА-Яа-яЁё0-9_\-]+$/u', $newUsername)) {
      $errors[] = 'Имя может содержать только буквы, цифры, _ и -.';
    } else {
      $pdo = getDB();

      $stmt = $pdo->prepare(
        'SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1'
      );
      $stmt->execute([$newUsername, $user['id']]);
      if ($stmt->fetch()) {
        $errors[] = 'Это имя пользователя уже занято.';
      } else {
        $stmt = $pdo->prepare(
          'UPDATE users SET username = ? WHERE id = ?'
        );
        $stmt->execute([$newUsername, $user['id']]);

        $_SESSION['username'] = $newUsername;
        $success = 'Имя пользователя обновлено.';

        $user = getCurrentUser();
      }
    }
  }

  if ($action === 'upload_avatar') {

    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
      $errors[] = 'Выберите файл для загрузки.';
    } elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
      $errors[] = 'Ошибка при загрузке файла (код: ' . $_FILES['avatar']['error'] . ').';
    } else {
      $file = $_FILES['avatar'];

      if ($file['size'] > AVATAR_MAX_SIZE) {
        $errors[] = 'Файл слишком большой. Максимум — 2 МБ.';
      } else {
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, AVATAR_ALLOWED, true)) {
          $errors[] = 'Допустимые форматы: JPEG, PNG, GIF, WEBP.';
        } else {
          $ext         = match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
          };
          $newFilename = 'avatar_' . $user['id'] . '_' . time() . '.' . $ext;
          $destination = UPLOAD_PATH . $newFilename;

          if (!is_dir(UPLOAD_PATH)) {
            mkdir(UPLOAD_PATH, 0755, true);
          }

          if (move_uploaded_file($file['tmp_name'], $destination)) {
            $oldAvatar = $user['avatar'];
            if (
              $oldAvatar !== 'assets/images/default_avatar.png'
              && file_exists(ROOT_PATH . $oldAvatar)
            ) {
              unlink(ROOT_PATH . $oldAvatar);
            }

            $newAvatarPath = 'assets/uploads/' . $newFilename;
            $pdo           = getDB();
            $stmt          = $pdo->prepare(
              'UPDATE users SET avatar = ? WHERE id = ?'
            );
            $stmt->execute([$newAvatarPath, $user['id']]);

            $success = 'Аватар успешно обновлён.';
            $user    = getCurrentUser();
          } else {
            $errors[] = 'Не удалось сохранить файл. Проверьте права на папку uploads.';
          }
        }
      }
    }
  }
}

$pageTitle = 'Личный кабинет';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="cabinet-section">
  <div class="container">

    <div class="cabinet-layout">

      <aside class="cabinet-sidebar">
        <div class="profile-card">
          <div class="avatar-wrap">
            <img
              src="<?= SITE_URL ?>/<?= htmlspecialchars($user['avatar']) ?>"
              alt="Аватар <?= htmlspecialchars($user['username']) ?>"
              class="avatar-img"
              id="avatar-preview"
              onerror="this.src='<?= SITE_URL ?>/assets/images/default_avatar.png'" />
            <label class="avatar-overlay" for="avatar" aria-label="Изменить аватар">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="17 8 12 3 7 8" />
                <line x1="12" y1="3" x2="12" y2="15" />
              </svg>
            </label>
          </div>
          <h2 class="profile-name"><?= htmlspecialchars($user['username']) ?></h2>
          <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
          <span class="profile-role role-badge role-badge--<?= $user['role'] ?>">
            <?= $user['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?>
          </span>
          <p class="profile-since">
            На сайте с <?= date('d.m.Y', strtotime($user['created_at'])) ?>
          </p>
        </div>
      </aside>

      <div class="cabinet-main">

        <?php if (!empty($errors)): ?>
          <div class="alert alert--error" role="alert">
            <ul class="alert-list">
              <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div class="alert alert--success" role="alert">
            <?= htmlspecialchars($success) ?>
          </div>
        <?php endif; ?>

        <div class="cabinet-block">
          <h3 class="block-title">Основная информация</h3>
          <form method="POST" action="" class="cabinet-form" novalidate>
            <input type="hidden" name="action" value="update_profile" />

            <div class="form-group">
              <label for="username" class="form-label">Имя пользователя</label>
              <input
                type="text"
                id="username"
                name="username"
                class="form-input"
                value="<?= htmlspecialchars($user['username']) ?>"
                required
                minlength="3"
                maxlength="60" />
              <span class="form-hint">От 3 до 60 символов: буквы, цифры, _ и -</span>
            </div>

            <div class="form-group">
              <label class="form-label">E-mail</label>
              <input
                type="email"
                class="form-input form-input--readonly"
                value="<?= htmlspecialchars($user['email']) ?>"
                readonly
                aria-readonly="true" />
              <span class="form-hint">E-mail нельзя изменить</span>
            </div>

            <button type="submit" class="btn btn--primary">
              Сохранить изменения
            </button>
          </form>
        </div>

        <div class="cabinet-block">
          <h3 class="block-title">Аватар</h3>
          <form method="POST" action="" enctype="multipart/form-data" class="cabinet-form" id="avatar-form">
            <input type="hidden" name="action" value="upload_avatar" />

            <div class="avatar-upload-area" id="avatar-drop-zone">
              <div class="avatar-upload-preview">
                <img
                  src="<?= SITE_URL ?>/<?= htmlspecialchars($user['avatar']) ?>"
                  alt="Текущий аватар"
                  id="avatar-upload-thumb"
                  onerror="this.src='<?= SITE_URL ?>/assets/images/default_avatar.png'" />
              </div>
              <div class="avatar-upload-info">
                <label for="avatar" class="btn btn--ghost">
                  Выбрать файл
                </label>
                <input
                  type="file"
                  id="avatar"
                  name="avatar"
                  accept="image/jpeg,image/png,image/gif,image/webp"
                  class="sr-only" />
                <p class="form-hint">JPEG, PNG, GIF, WEBP — до 2 МБ</p>
                <p class="form-hint" id="chosen-file-name">Файл не выбран</p>
              </div>
            </div>

            <button type="submit" class="btn btn--primary" id="upload-btn" disabled>
              Загрузить аватар
            </button>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>