<?php
declare(strict_types=1);

// Konfigurasi koneksi database.
// Sesuaikan jika di environment kamu username/password MySQL berbeda.

function db(): mysqli
{
    static $mysqli = null;
    if ($mysqli instanceof mysqli) return $mysqli;

    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $name = 'bajak_laut';

    $mysqli = new mysqli($host, $user, $pass, $name);
    if ($mysqli->connect_errno) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Gagal koneksi database: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error;
        exit;
    }

    $mysqli->set_charset('utf8mb4');

    // Auto-create skema agar tidak perlu import manual.
    // Ini akan berjalan sekali saat aplikasi pertama kali dibuka.
    auth_db_ensure_schema($mysqli);

    return $mysqli;
}

function auth_db_ensure_schema(mysqli $mysqli): void
{
    // Pastikan kita pakai database yang benar
    $mysqli->select_db('bajak_laut');

    // Buat database jika belum ada, lalu pastikan koneksi memakai database tersebut.
    $mysqli->query("CREATE DATABASE IF NOT EXISTS bajak_laut CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $mysqli->select_db('bajak_laut');

    // Buat tabel users.
    $mysqli->query("CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,
        password VARCHAR(255) NOT NULL,
        name VARCHAR(100) NOT NULL,
        role ENUM('admin','anggota') NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_users_username (username)
    ) ENGINE=InnoDB");

    // Buat tabel orders untuk pemesanan online.
    $mysqli->query("CREATE TABLE IF NOT EXISTS orders (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        customer_name VARCHAR(100) NOT NULL,
        phone VARCHAR(30) NOT NULL,
        items TEXT NOT NULL,
        status ENUM('pending','processed','cancelled') NOT NULL DEFAULT 'pending',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        INDEX idx_orders_status (status)
    ) ENGINE=InnoDB");



    // Insert akun demo (diabaikan jika username sudah ada).
    $stmt = $mysqli->prepare('INSERT INTO users (username, password, name, role) SELECT ?, ?, ?, ? WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = ?)');
    if ($stmt) {
        $username = 'admin';
        $password = 'admin123';
        $name = 'Admin Bajak Laut';
        $role = 'admin';
        $stmt->bind_param('sssss', $username, $password, $name, $role, $username);
        $stmt->execute();
        $stmt->close();
    }

    $stmt = $mysqli->prepare('INSERT INTO users (username, password, name, role) SELECT ?, ?, ?, ? WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = ?)');
    if ($stmt) {
        $username = 'anggota';
        $password = 'anggota123';
        $name = 'Anggota Bajak Laut';
        $role = 'anggota';
        $stmt->bind_param('sssss', $username, $password, $name, $role, $username);
        $stmt->execute();
        $stmt->close();
    }
}

