<?php
declare(strict_types=1);

require __DIR__ . '/src/auth.php';

$err = '';
$ok = '';

if (isset($_POST['submit']) && $_POST['submit'] === '1') {
    // Untuk pemesanan online sederhana:
    // - status default: 'pending'
    // - anggota/admin bisa membuat pemesanan (sesuai kebutuhan demo)

    $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
    $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
    $items = isset($_POST['items']) ? trim((string)$_POST['items']) : '';

    if ($name === '' || $phone === '' || $items === '') {
        $err = 'Semua field wajib diisi.';
    } else {
        // Save to DB
        require_once __DIR__ . '/src/db.php';
        $mysqli = db();

        $stmt = $mysqli->prepare('INSERT INTO orders (customer_name, phone, items, status) VALUES (?, ?, ?, ?)');
        $status = 'pending';
        $stmt->bind_param('ssss', $name, $phone, $items, $status);

        if ($stmt->execute()) {
            $ok = 'Pemesanan berhasil dibuat. Status: pending.';
        } else {
            $err = 'Gagal menyimpan pemesanan.';
        }
        $stmt?->close();
    }
}

$user = auth_user();
$prefName = '';
if ($user) {
    $prefName = (string)($user['name'] ?? '');
}

?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pemesanan Online - Bajak Laut Fresh Seafood Muntilan</title>
    <link rel="stylesheet" href="./assets/styles.css" />
    <style>
      body { padding: 28px 0 54px; }
      .wrap { width: min(860px, calc(100% - 40px)); margin: 0 auto; }
      .panel { padding: 18px; border-radius: 26px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.14); box-shadow: 0 30px 90px rgba(0,0,0,.45); }
      .top { display:flex; align-items:flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
      .muted { color: rgba(255,255,255,.72); margin: 6px 0 0; }
      h1 { margin: 0; font-size: 32px; letter-spacing: -0.3px; }
      label { display:block; font-size: 13px; color: rgba(255,255,255,.65); margin-bottom: 6px; }
      input, textarea, select {
        width: 100%; padding: 12px 12px; border-radius: 14px; border: 1px solid rgba(255,255,255,.14);
        background: rgba(0,0,0,.18); color: rgba(255,255,255,.92); outline: none;
      }
      textarea { min-height: 120px; resize: vertical; }
      input:focus, textarea:focus, select:focus {
        border-color: rgba(53,211,255,.45); box-shadow: 0 0 0 4px rgba(53,211,255,.12);
      }
      .grid { display:grid; grid-template-columns: 1fr 1fr; gap: 14px; }
      @media (max-width: 780px){ .grid { grid-template-columns: 1fr; } }
      .field { margin-top: 12px; }
      .row { display:flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; }
      .notice { margin-top: 12px; padding: 12px 14px; border-radius: 16px; border: 1px solid rgba(255,255,255,.14); background: rgba(0,0,0,.16); color: rgba(255,255,255,.82); }
      .error { background: rgba(251,113,133,.14); border-color: rgba(251,113,133,.25); }
      .ok { background: rgba(34,197,94,.12); border-color: rgba(34,197,94,.22); }
    </style>
  </head>
  <body>
    <div class="seaScene seaScene--auth" aria-hidden="true">
      <div class="seaScene__stars"></div>
      <div class="seaScene__moon"></div>
      <div class="seaScene__ship"></div>
      <div class="seaScene__ocean"></div>
    </div>

    <div class="wrap">
      <div class="panel">
        <div class="top">
          <div>
            <h1>Pemesanan Online</h1>
            <p class="muted">Isi data dan detail pesanan. Admin akan memproses pesanan.</p>
          </div>
          <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <a class="btn btn--ghost" href="./index.html">Kembali</a>
            <a class="btn btn--secondary" href="./login.php">Masuk</a>
          </div>
        </div>

        <?php if ($err !== ''): ?>
          <div class="notice error" role="alert"><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if ($ok !== ''): ?>
          <div class="notice ok" role="status"><?= htmlspecialchars($ok, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="">
          <input type="hidden" name="submit" value="1" />

          <div class="grid">
            <div class="field">
              <label for="name">Nama</label>
              <input id="name" name="name" value="<?= htmlspecialchars($prefName, ENT_QUOTES, 'UTF-8') ?>" required />
            </div>
            <div class="field">
              <label for="phone">No. WhatsApp / Telepon</label>
              <input id="phone" name="phone" placeholder="Contoh: 08xxxxxxxxxx" required />
            </div>
          </div>

          <div class="field">
            <label for="items">Detail Pesanan</label>
            <textarea id="items" name="items" placeholder="Contoh: kepiting 23K 2 porsi, pedas sedang; tambah kerang 1 porsi. Harga bisa menyesuaikan." required></textarea>
          </div>

          <div class="row">
            <button class="btn btn--primary" type="submit">Kirim Pesanan</button>
            <a class="btn btn--ghost" href="./index.html#menu">Lihat menu</a>
          </div>

          <div class="notice" style="margin-top:14px">
            Tips: setelah pesanan masuk, Anda bisa cek status melalui halaman admin (demo).
          </div>
        </form>
      </div>
    </div>
  </body>
</html>

