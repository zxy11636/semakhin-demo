
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `site_template`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `site_template`;

CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(60)     NOT NULL,
  `email`      VARCHAR(120)    NOT NULL,
  `password`   VARCHAR(255)    NOT NULL,
  `avatar`     VARCHAR(255)    NOT NULL DEFAULT 'assets/images/default_avatar.png',
  `role`       ENUM('user','admin') NOT NULL DEFAULT 'user',
  `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email`    (`email`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
  `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100)    NOT NULL,
  `slug`       VARCHAR(110)    NOT NULL,
  `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `posts` (
  `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED    NOT NULL,
  `category_id` INT UNSIGNED        NULL DEFAULT NULL,
  `title`       VARCHAR(200)    NOT NULL,
  `slug`        VARCHAR(220)    NOT NULL,
  `excerpt`     TEXT                NULL,
  `content`     LONGTEXT            NULL,
  `cover`       VARCHAR(255)    NOT NULL DEFAULT 'assets/images/default_cover.png',
  `status`      ENUM('draft','published') NOT NULL DEFAULT 'published',
  `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slug` (`slug`),
  KEY `fk_posts_user`     (`user_id`),
  KEY `fk_posts_category` (`category_id`),
  CONSTRAINT `fk_posts_user`     FOREIGN KEY (`user_id`)     REFERENCES `users`      (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_posts_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `categories` (`name`, `slug`) VALUES
  ('Технологии', 'tekhnologii'),
  ('Дизайн',     'dizain'),
  ('Бизнес',     'biznes');

INSERT INTO `users` (`username`, `email`, `password`, `role`) VALUES
  ('admin', 'admin@example.com',
   '$2y$12$8ZLAUvUJVKQq/F3mxB7.IOiM7S.KTb4mMBzniROF3iw4xvq7P/6Oa',
   'admin');

-- Демо-записи
INSERT INTO `posts` (`user_id`, `category_id`, `title`, `slug`, `excerpt`, `content`, `status`) VALUES
  (1, 1,
   'Добро пожаловать в шаблон',
   'dobro-pozhalovat-v-shablon',
   'Это демонстрационная запись. Вы можете быстро адаптировать этот шаблон под любую тематику.',
   '<p>Полное описание первой записи. Замените этот текст на нужный контент.</p>',
   'published'),
  (1, 2,
   'Современный минималистичный дизайн',
   'sovremennyj-minimalistichnyj-dizajn',
   'Чистые линии, продуманная типографика и правильное использование пустого пространства.',
   '<p>Полное описание второй записи. Замените этот текст на нужный контент.</p>',
   'published'),
  (1, 3,
   'Быстрый старт за 5 минут',
   'bystryj-start-za-5-minut',
   'Пошаговая инструкция по настройке шаблона для вашего проекта.',
   '<p>Полное описание третьей записи. Замените этот текст на нужный контент.</p>',
   'published'),
  (1, 1,
   'PHP и MySQL без фреймворков',
   'php-i-mysql-bez-frejmvorkov',
   'Нативный PHP 8+ с современными практиками безопасности и оптимизации.',
   '<p>Полное описание четвёртой записи. Замените этот текст на нужный контент.</p>',
   'published'),
  (1, 2,
   'Адаптивная вёрстка Flexbox/Grid',
   'adaptivnaya-verstka-flexbox-grid',
   'Современная CSS-вёрстка без внешних библиотек — чистый CSS3.',
   '<p>Полное описание пятой записи. Замените этот текст на нужный контент.</p>',
   'published'),
  (1, 3,
   'Безопасность: хеширование и сессии',
   'bezopasnost-kheshirovanie-i-sessii',
   'password_hash(), password_verify(), защита от SQL-инъекций через PDO.',
   '<p>Полное описание шестой записи. Замените этот текст на нужный контент.</p>',
   'published');
