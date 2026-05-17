<?php
declare(strict_types=1);

require __DIR__ . '/src/auth.php';

$next = isset($_GET['next']) ? (string)$_GET['next'] : '';
$next = auth_sanitize_next($next);

if (auth_is_logged_in()) {
    auth_redirect_by_role();
}

$error = '';
$name = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
    $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
    $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

    $res = auth_register_member($name, $username, $password);
    if (($res['ok'] ?? false) === true && isset($res['user']) && is_array($res['user'])) {
        auth_login($res['user']);
        auth_redirect($next !== '' ? $next : auth_default_route_for_role('anggota'));
    } else {
        $error = (string)($res['error'] ?? 'Pendaftaran gagal.');
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Anggota - Bajak Laut Fresh Seafood Muntilan</title>
    <link rel="stylesheet" href="./assets/styles.css" />
    <style>
      body { min-height: 100vh; display: grid; place-items: center; padding: 24px 0; }
      .authWrap { width: min(620px, calc(100% - 40px)); }
      .authCard { padding: 18px; border-radius: 26px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.14); box-shadow: 0 30px 90px rgba(0,0,0,.5); }
      .authTop { display:flex; align-items:center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
      .authTop a { color: rgba(255,255,255,.75); }
      .authTop a:hover { color: rgba(255,255,255,.92); text-decoration: underline; }
      .authTitle { margin: 0; font-size: 24px; letter-spacing: -0.2px; }
      .authSub { margin: 8px 0 0; color: rgba(255,255,255,.72); }
      .field { margin-top: 12px; }
      label { display:block; font-size: 13px; color: rgba(255,255,255,.65); margin-bottom: 6px; }
      input { width: 100%; padding: 12px 12px; border-radius: 14px; border: 1px solid rgba(255,255,255,.14); background: rgba(0,0,0,.18); color: rgba(255,255,255,.92); outline: none; }
      input:focus { border-color: rgba(53,211,255,.45); box-shadow: 0 0 0 4px rgba(53,211,255,.12); }
      .row { display:flex; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
      .error { margin-top: 12px; padding: 12px 14px; border-radius: 16px; background: rgba(251,113,133,.14); border: 1px solid rgba(251,113,133,.25); color: rgba(255,255,255,.92); }
      .hint { margin-top: 14px; padding: 14px; border-radius: 18px; background: rgba(0,0,0,.16); border: 1px solid rgba(255,255,255,.10); color: rgba(255,255,255,.75); }
      code { color: rgba(255,255,255,.9); }
    </style>
  </head>
  <body>
    <div class="seaScene seaScene--auth" aria-hidden="true">
      <div class="seaScene__stars"></div>
      <div class="seaScene__moon"></div>
      <div class="seaScene__ship"></div>
      <div class="seaScene__ocean"></div>
    </div>
    <div class="authWrap">
      <div class="authTop">
        <div class="brand" aria-label="Bajak Laut Fresh Seafood Muntilan">
          <div class="brand__mark" aria-hidden="true">🦀</div>
          <div class="brand__text">
            <div class="brand__name">Bajak Laut</div>
            <div class="brand__tag">Fresh Seafood Muntilan</div>
          </div>
        </div>
        <a href="./index.html">Kembali</a>
      </div>

      <div class="authCard">
        <h1 class="authTitle">Pendaftaran Anggota</h1>
        <p class="authSub">Daftar sebagai anggota untuk akses area anggota (demo). Setelah daftar, kamu langsung masuk.</p>

        <?php if ($error !== ''): ?>
          <div class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="">
          <div class="field">
            <label for="name">Nama</label>
            <input id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" autocomplete="name" required />
          </div>
          <div class="field">
            <label for="username">Username (3–20, huruf/angka/_)</label>
            <input id="username" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" autocomplete="username" required />
          </div>
          <div class="field">
            <label for="password">Password (min. 6 karakter)</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required />
          </div>

          <div class="row">
            <button class="btn btn--primary" type="submit">Daftar</button>
            <a class="btn btn--ghost" href="./login.php">Sudah punya akun? Masuk</a>
          </div>
        </form>

        <div class="hint">
          Data anggota baru disimpan di <code>src/data/users.json</code>.
        </div>
      </div>
    </div>
  </body>
</html>

