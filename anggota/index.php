<?php
declare(strict_types=1);

require __DIR__ . '/../src/auth.php';
auth_require_role('anggota');
$u = auth_user();
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Anggota - Bajak Laut Fresh Seafood Muntilan</title>
    <link rel="stylesheet" href="../assets/styles.css" />
    <style>
      body { padding: 24px 0 54px; }
      .panel { margin-top: 14px; padding: 18px; border-radius: 22px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); box-shadow: 0 18px 60px rgba(0,0,0,.35); }
      .top { display:flex; align-items:center; justify-content: space-between; gap: 12px; }
      .badge { display:inline-flex; align-items:center; gap: 8px; padding: 8px 10px; border-radius: 999px; background: rgba(34,197,94,.10); border: 1px solid rgba(34,197,94,.20); color: rgba(255,255,255,.86); }
      .grid { display:grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 12px; }
      .card { padding: 14px; border-radius: 18px; background: rgba(0,0,0,.16); border: 1px solid rgba(255,255,255,.10); }
      .card .k { color: rgba(255,255,255,.62); font-size: 12.5px; }
      .card .v { margin-top: 6px; font-weight: 850; }
      @media (max-width: 980px){ .grid { grid-template-columns: 1fr; } }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="top">
        <div>
          <div class="badge">Area Anggota</div>
          <h1 style="margin:12px 0 0; font-size: 34px; line-height: 1.15;">Halo, <?= htmlspecialchars((string)($u['name'] ?? 'Anggota'), ENT_QUOTES, 'UTF-8') ?></h1>
          <p class="muted" style="margin-top:8px">Ini halaman anggota sederhana (demo). Bisa kamu kembangkan untuk poin loyalti, kupon, dan riwayat pesanan.</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a class="btn btn--ghost" href="../index.html">Landing page</a>
          <a class="btn btn--secondary" href="../logout.php">Keluar</a>
        </div>
      </div>

      <div class="panel">
        <h2 style="margin:0;">Profil</h2>
        <div class="grid">
          <div class="card">
            <div class="k">Role</div>
            <div class="v">Anggota</div>
          </div>
          <div class="card">
            <div class="k">Username</div>
            <div class="v"><?= htmlspecialchars((string)($u['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
          </div>
          <div class="card">
            <div class="k">Kontak</div>
            <div class="v"><a href="https://wa.me/6287875632655" target="_blank" rel="noreferrer" style="text-decoration: underline; text-underline-offset: 3px;">Chat WhatsApp</a></div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>

