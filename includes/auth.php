<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getCurrentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    $pdo  = getDB();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function requireLogin(string $redirect = 'login.php'): void
{
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/pages/' . $redirect);
        exit;
    }
}

function registerUser(string $username, string $email, string $password): array
{
    $pdo = getDB();

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([strtolower(trim($email))]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Этот e-mail уже зарегистрирован.'];
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([trim($username)]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Это имя пользователя уже занято.'];
    }

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    $stmt = $pdo->prepare(
        'INSERT INTO users (username, email, password) VALUES (?, ?, ?)'
    );
    $stmt->execute([trim($username), strtolower(trim($email)), $hash]);

    return ['success' => true, 'message' => 'Регистрация прошла успешно!'];
}

function loginUser(string $email, string $password): array
{
    $pdo  = getDB();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Неверный e-mail или пароль.'];
    }

    session_regenerate_id(true);

    $_SESSION['user_id']   = $user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['user_role'] = $user['role'];

    return ['success' => true, 'message' => 'Вход выполнен успешно!'];
}

function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

function validatePassword(string $password): bool
{
    return strlen($password) >= 8
        && preg_match('/[A-Za-zА-Яа-яЁё]/', $password)
        && preg_match('/[0-9]/', $password);
}
