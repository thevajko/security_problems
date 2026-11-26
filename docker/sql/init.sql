-- Databáza pre ukážky bezpečnostných problémov (prednáška VAII 10).
-- Skript sa spustí automaticky pri prvom štarte DB kontajnera a dá sa spustiť znova
-- z úvodnej stránky aplikácie (tlačidlo „Obnoviť dáta“).

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `stolen_data`;
DROP TABLE IF EXISTS `zakaznici`;
DROP TABLE IF EXISTS `users`;

-- Používatelia aplikácie (heslá sú hashované cez password_hash()).
-- Tabuľka má zámerne len 3 stĺpce, aby sedel príklad SQL injection zo slajdu 13.
CREATE TABLE `users`
(
    `id`       INT AUTO_INCREMENT PRIMARY KEY,
    `login`    VARCHAR(50)  NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

-- heslá: peter / peter, fero / fero, admin / admin
INSERT INTO `users` (`id`, `login`, `password`)
VALUES (1, 'peter', '$2y$10$SGIr7NkU0JN1R/y5oQ/uxOvieqJnv7//2soy0Qlq//pCKnK/J40n2'),
       (2, 'fero', '$2y$10$ard9qm/26XW2Zu/IOU.N7OW4mSWmW2BsZuKTtaq8gk.a/b0SO/hWG'),
       (3, 'admin', '$2y$10$V7bf/je8UDCUxJvphWv4WeKDlFMLnZQ8TQMQjjsTy7R.N7vbiY0tC');

-- Zákazníci pre ukážku SQL injection (slajd 12)
CREATE TABLE `zakaznici`
(
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `meno`        VARCHAR(50)  NOT NULL,
    `priezvisko`  VARCHAR(50)  NOT NULL,
    `email`       VARCHAR(100) NOT NULL,
    `mesto`       VARCHAR(50)  NOT NULL,
    `cislo_karty` VARCHAR(19)  NOT NULL
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

INSERT INTO `zakaznici` (`id`, `meno`, `priezvisko`, `email`, `mesto`, `cislo_karty`)
VALUES (1254, 'Ján', 'Novák', 'jan.novak@example.sk', 'Žilina', '4111 1111 1111 1111'),
       (1255, 'Mária', 'Kováčová', 'maria.kovacova@example.sk', 'Martin', '5500 0000 0000 0004'),
       (1256, 'Peter', 'Horváth', 'peter.horvath@example.sk', 'Bratislava', '3400 0000 0000 009'),
       (1257, 'Eva', 'Tóthová', 'eva.tothova@example.sk', 'Košice', '6011 0000 0000 0004'),
       (1258, 'Michal', 'Varga', 'michal.varga@example.sk', 'Trenčín', '3088 0000 0000 0009');

-- Komentáre pre ukážku stored XSS (slajd 17)
CREATE TABLE `comments`
(
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `author`     VARCHAR(100) NOT NULL,
    `text`       TEXT         NOT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

INSERT INTO `comments` (`author`, `text`)
VALUES ('Jana', 'Pekný článok, ďakujem!'),
       ('Marek', 'Kedy bude pokračovanie?');

-- Príspevky pre ukážku IDOR (slajd 22)
CREATE TABLE `posts`
(
    `id`      INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT          NOT NULL,
    `title`   VARCHAR(200) NOT NULL,
    `text`    TEXT         NOT NULL,
    CONSTRAINT `fk_posts_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

INSERT INTO `posts` (`id`, `user_id`, `title`, `text`)
VALUES (15, 1, 'Peterov výlet na Rozsutec', 'Včera sme vyšli na Veľký Rozsutec, výhľad bol úžasný.'),
       (16, 2, 'Ferov recept na halušky', 'Zemiaky, múka, soľ a poriadna bryndza.'),
       (17, 2, 'Ferove tipy na skúšku z VAII', 'Escapujte výstup a používajte prepared statements!'),
       (18, 3, 'Oznam administrátora', 'V piatok bude server odstávkovaný od 18:00.');

-- „Server útočníka“ – sem posiela ukradnuté cookies XSS útok (slajdy 17 a 19)
CREATE TABLE `stolen_data`
(
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `data`       TEXT         NOT NULL,
    `referer`    VARCHAR(500) NULL,
    `user_agent` VARCHAR(500) NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;
