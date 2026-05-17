-- Skema database untuk aplikasi "Bajak Laut Fresh Seafood Muntilan"
-- Import file ini lewat phpMyAdmin.

CREATE DATABASE IF NOT EXISTS bajak_laut CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bajak_laut;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  role ENUM('admin','anggota') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

-- Insert akun demo (akan diabaikan jika username sudah ada)
INSERT INTO users (username, password, name, role)
SELECT 'admin', 'admin123', 'Admin Bajak Laut', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

INSERT INTO users (username, password, name, role)
SELECT 'anggota', 'anggota123', 'Anggota Bajak Laut', 'anggota'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'anggota');

