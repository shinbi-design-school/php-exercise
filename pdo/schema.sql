CREATE DATABASE IF NOT EXISTS exercise
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE exercise;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age TINYINT UNSIGNED NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE
);

INSERT INTO users (name, age, email) VALUES
  ('野比のび太', 10, 'nobita@example.com'),
  ('源静香', 10, 'shizuka@example.com'),
  ('剛田武', 10, 'takeshi@example.com')
ON DUPLICATE KEY UPDATE name = VALUES(name);

