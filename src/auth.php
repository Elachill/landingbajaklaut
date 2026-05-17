<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

session_start();

function auth_users(): array
{
    $mysqli = db();
    $stmt = $mysqli->prepare('SELECT id, username, password, name, role FROM users');
    $stmt->execute();
    $res = $stmt->get_result();

    $users = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $users[] = [
                'id' => (int)($row['id'] ?? 0),
                'username' => (string)($row['username'] ?? ''),
                'password' => (string)($row['password'] ?? ''),
                'name' => (string)($row['name'] ?? ''),
                'role' => (string)($row['role'] ?? ''),
            ];
        }
    }

    return $users;
}

function auth_verify_credentials(string $username, string $password): ?array
{
    // Password disimpan sebagai plain string (untuk demo, sesuai implementasi lama).
    $mysqli = db();

    $stmt = $mysqli->prepare('SELECT id, username, password, name, role FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();

    $res = $stmt->get_result();
    if (!$res || $res->num_rows === 0) return null;

    $row = $res->fetch_assoc();
    if (!is_array($row)) return null;

    if (!hash_equals((string)($row['password'] ?? ''), $password)) {
        return null;
    }

    return [
        'id' => (int)($row['id'] ?? 0),
        'username' => (string)($row['username'] ?? ''),
        'password' => (string)($row['password'] ?? ''),
        'name' => (string)($row['name'] ?? ''),
        'role' => (string)($row['role'] ?? ''),
    ];
}

function auth_login(array $user): void
{
    $_SESSION['user'] = [
        'id' => $user['id'] ?? null,
        'username' => (string)($user['username'] ?? ''),
        'name' => (string)($user['name'] ?? ''),
        'role' => (string)($user['role'] ?? ''),
    ];
}

function auth_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']);
    }
    session_destroy();
}

function auth_user(): ?array
{
    if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) return null;
    return $_SESSION['user'];
}

function auth_is_logged_in(): bool
{
    $u = auth_user();
    return $u !== null && ($u['role'] ?? '') !== '';
}

function auth_require_role(string $role): void
{
    $u = auth_user();
    if ($u === null || ($u['role'] ?? '') !== $role) {
        $path = auth_current_path();
        auth_redirect('/project%20baru/login.php?next=' . rawurlencode($path));
    }
}

function auth_current_path(): string
{
    $uri = isset($_SERVER['REQUEST_URI']) ? (string)$_SERVER['REQUEST_URI'] : '/';
    $qPos = strpos($uri, '?');
    if ($qPos !== false) $uri = substr($uri, 0, $qPos);
    return $uri;
}

function auth_redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function auth_default_route_for_role(string $role): string
{
    if ($role === 'admin') return '/project%20baru/admin/index.php';
    return '/project%20baru/anggota/index.php';
}

function auth_redirect_by_role(): void
{
    $u = auth_user();
    $role = (string)($u['role'] ?? '');
    auth_redirect(auth_default_route_for_role($role));
}

function auth_sanitize_next(string $next): string
{
    // Only allow local paths to prevent open redirects.
    $next = trim($next);
    if ($next === '') return '';
    if (str_starts_with($next, 'http://') || str_starts_with($next, 'https://')) return '';
    if (!str_starts_with($next, '/')) return '';
    return $next;
}

function auth_find_user_by_username(string $username): ?array
{
    $mysqli = db();

    $stmt = $mysqli->prepare('SELECT id, username, password, name, role FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if (!$res || $res->num_rows === 0) return null;

    $row = $res->fetch_assoc();
    if (!is_array($row)) return null;

    return [
        'id' => (int)($row['id'] ?? 0),
        'username' => (string)($row['username'] ?? ''),
        'password' => (string)($row['password'] ?? ''),
        'name' => (string)($row['name'] ?? ''),
        'role' => (string)($row['role'] ?? ''),
    ];
}

function auth_register_member(string $name, string $username, string $password): array
{
    $name = trim($name);
    $username = trim($username);

    if ($name === '' || $username === '' || $password === '') {
        return ['ok' => false, 'error' => 'Nama, username, dan password wajib diisi.'];
    }

    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        return ['ok' => false, 'error' => 'Username harus 3–20 karakter (huruf/angka/underscore).'];
    }

    if (mb_strlen($password) < 6) {
        return ['ok' => false, 'error' => 'Password minimal 6 karakter.'];
    }

    if (auth_find_user_by_username($username) !== null) {
        return ['ok' => false, 'error' => 'Username sudah dipakai.'];
    }

    $mysqli = db();

    $role = 'anggota';

    $stmt = $mysqli->prepare('INSERT INTO users (username, password, name, role) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $username, $password, $name, $role);

    if (!$stmt->execute()) {
        return ['ok' => false, 'error' => 'Gagal menyimpan akun. Coba lagi.'];
    }

    $id = (int)$mysqli->insert_id;

    $newUser = [
        'id' => $id,
        'username' => $username,
        'password' => $password,
        'name' => $name,
        'role' => $role,
    ];

    return ['ok' => true, 'user' => $newUser];
}

