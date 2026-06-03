# SiteTemplate — Универсальный шаблон сайта

Полнофункциональный стартовый шаблон на **PHP 8**, **MySQL**, **HTML5**, **CSS3**, **Vanilla JS**.  
Никаких фреймворков. Никаких CDN. Запускается локально через XAMPP или OpenServer.

---

## Содержимое

```
site_template/
├── assets/
│   ├── css/
│   │   └── style.css          # Все стили (CSS-переменные, адаптив)
│   ├── js/
│   │   └── main.js            # Vanilla JS (меню, пароль, превью аватара)
│   ├── images/
│   │   ├── default_avatar.png # Заглушка аватара
│   │   └── default_cover.png  # Заглушка обложки
│   └── uploads/               # Папка для загруженных аватаров (создаётся авто)
├── includes/
│   ├── config.php             # Константы, настройки БД, сессия
│   ├── db.php                 # PDO-подключение к MySQL
│   ├── auth.php               # Регистрация, вход, выход, сессии
│   ├── header.php             # Шапка + навигация (подключается везде)
│   └── footer.php             # Подвал (подключается везде)
├── pages/
│   ├── register.php           # Регистрация
│   ├── login.php              # Авторизация
│   ├── logout.php             # Выход
│   └── cabinet.php            # Личный кабинет
├── index.php                  # Главная страница
├── database.sql               # SQL-схема + тестовые данные
├── .htaccess                  # Безопасность, кэш
└── README.md                  # Эта инструкция
```

---

## Установка через XAMPP

### Шаг 1 — Скачайте и установите XAMPP

Скачайте с [https://www.apachefriends.org](https://www.apachefriends.org) и установите.

### Шаг 2 — Скопируйте проект

Скопируйте папку `site_template` в директорию:
```
C:\xampp\htdocs\site_template\
```

### Шаг 3 — Запустите XAMPP

Откройте **XAMPP Control Panel** и запустите:
- ✅ **Apache**
- ✅ **MySQL**

### Шаг 4 — Создайте базу данных

1. Откройте браузер и перейдите на `http://localhost/phpmyadmin`
2. Нажмите **«SQL»** (вкладка в верхнем меню)
3. Скопируйте содержимое файла `database.sql` и вставьте в поле
4. Нажмите **«Вперёд»** / **«Go»**

_Или используйте импорт: выберите файл `database.sql` через вкладку **«Импорт»**._

### Шаг 5 — Проверьте config.php

Откройте `includes/config.php` и убедитесь, что настройки совпадают с вашими:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'site_template');
define('DB_USER', 'root');   // Стандартный пользователь XAMPP
define('DB_PASS', '');       // Стандартный XAMPP — без пароля
define('SITE_URL', 'http://localhost/site_template');
```

### Шаг 6 — Откройте сайт

Перейдите в браузер: **[http://localhost/site_template](http://localhost/site_template)**

---

## Установка через OpenServer

### Шаг 1 — Скачайте OpenServer

Скачайте с [https://ospanel.io](https://ospanel.io) и установите.

### Шаг 2 — Скопируйте проект

Скопируйте папку `site_template` в:
```
C:\OSPanel\domains\site_template\
```

### Шаг 3 — Добавьте домен

В трее OpenServer: **Домены → Добавить** → укажите папку `site_template`.  
После добавления **перезапустите** OpenServer.

### Шаг 4 — Создайте базу данных

Перейдите в **phpMyAdmin** (через меню OpenServer) и импортируйте `database.sql`.

### Шаг 5 — Измените config.php

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'site_template');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_URL', 'http://site_template');
```

### Шаг 6 — Откройте сайт

Перейдите: **[http://site_template](http://site_template)**

---

## Тестовый аккаунт

| Поле     | Значение            |
|----------|---------------------|
| E-mail   | admin@example.com   |
| Пароль   | Admin1234!          |
| Роль     | admin               |

---

## Быстрая адаптация под новую тему

### Изменить название сайта

В `includes/config.php`:
```php
define('SITE_NAME',    'МойПроект');
define('SITE_TAGLINE', 'Описание проекта');
```

### Изменить цвета

В `assets/css/style.css` раздел `:root {}`:
```css
:root {
  --clr-accent:    #e63946;  /* основной акцентный цвет */
  --clr-accent-2:  #ff6b6b;  /* вторичный акцентный цвет */
  --clr-bg:        #0f0f0f;  /* фоновый цвет */
}
```

### Добавить записи

Вставьте в таблицу `posts` через phpMyAdmin или SQL:
```sql
INSERT INTO posts (user_id, category_id, title, slug, excerpt, content, status)
VALUES (1, 1, 'Название', 'nazvanie-stati', 'Краткое описание', '<p>Контент</p>', 'published');
```

---

## Требования

| Компонент | Версия      |
|-----------|-------------|
| PHP       | 8.0+        |
| MySQL     | 5.7+ / MariaDB 10.3+ |
| Apache    | 2.4+        |
| Браузер   | Chrome 90+, Firefox 88+, Edge 90+ |

---

## Безопасность

- Пароли хешируются через `password_hash()` с алгоритмом BCRYPT (cost=12)
- Проверка через `password_verify()`
- Все запросы к БД — через PDO Prepared Statements (защита от SQL-инъекций)
- Сессии: regenerate_id при входе, cookie httponly
- Загрузка файлов: проверка MIME через `finfo`, ограничение размера, уникальные имена
- `.htaccess`: запрет листинга директорий, защита служебных файлов, заголовки безопасности

---

## Лицензия

Шаблон предназначен для учебных целей. Свободное использование и изменение.
