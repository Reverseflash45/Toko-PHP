<?php

// ---------- AUTH ----------
$router->get('login', function () {
    if (!empty($_SESSION['uid'])) {
        header('Location: ?r=home');
        exit;
    }
    render('auth/login.php', ['title' => 'Login']);
});

$router->post('login.submit', function () {
    if (Auth::login($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        header('Location: ?r=home');
        exit;
    }
    header('Location: ?r=login&err=1');
    exit;
});

$router->get('logout', function () {
    Auth::logout();
    header('Location: ?r=login');
    exit;
});


// ---------- DASHBOARD ----------
$router->get('home', function () {
    Auth::requireRole(['admin', 'superadmin']);
    $db = Database::conn();

    // hitung data, cuma COUNT(*) jadi aman, nggak pakai join aneh2
    $stat = [
        'barang'     => (int)$db->query("SELECT COUNT(*) c FROM barang")->fetch()['c'],
        'vendor'     => (int)$db->query("SELECT COUNT(*) c FROM vendor")->fetch()['c'],
        'penjualan'  => (int)$db->query("SELECT COUNT(*) c FROM penjualan")->fetch()['c'],
        'pengadaan'  => (int)$db->query("SELECT COUNT(*) c FROM pengadaan")->fetch()['c'],
        'penerimaan' => (int)$db->query("SELECT COUNT(*) c FROM penerimaan")->fetch()['c'],
    ];

    ob_start(); ?>
    <style>
      .dash-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
        gap:16px;
        padding:16px 16px 8px;
      }
      .dash-card{
        background:linear-gradient(145deg,#171c22,#10141b);
        border-radius:14px;
        border:1px solid var(--line);
        padding:12px 14px;
        box-shadow:0 6px 18px rgba(0,0,0,.35);
        display:flex;
        flex-direction:column;
        gap:4px;
      }
      .dash-label{
        font-size:11px;
        text-transform:uppercase;
        letter-spacing:.06em;
        color:var(--muted);
      }
      .dash-value{
        font-size:22px;
        font-weight:700;
      }
      .dash-note{
        font-size:11px;
        color:var(--muted);
      }
      .dash-footer{
        padding:0 16px 16px;
        color:var(--muted);
        font-size:13px;
      }
    </style>

    <div class="dash-grid">
      <div class="dash-card">
        <div class="dash-label">Total Barang</div>
        <div class="dash-value"><?= $stat['barang'] ?></div>
        <div class="dash-note">📦 Semua item di master barang</div>
      </div>

      <div class="dash-card">
        <div class="dash-label">Total Vendor</div>
        <div class="dash-value"><?= $stat['vendor'] ?></div>
        <div class="dash-note">🏢 Supplier yang terdaftar</div>
      </div>

      <div class="dash-card">
        <div class="dash-label">Transaksi Penjualan</div>
        <div class="dash-value"><?= $stat['penjualan'] ?></div>
        <div class="dash-note">💸 Jumlah transaksi penjualan</div>
      </div>

      <div class="dash-card">
        <div class="dash-label">Transaksi Pengadaan</div>
        <div class="dash-value"><?= $stat['pengadaan'] ?></div>
        <div class="dash-note">🧾 Pembelian ke vendor</div>
      </div>

      <div class="dash-card">
        <div class="dash-label">Transaksi Penerimaan</div>
        <div class="dash-value"><?= $stat['penerimaan'] ?></div>
        <div class="dash-note">📦 Barang yang sudah diterima</div>
      </div>
    </div>

    <div class="dash-footer">
      Selamat datang. Pilih menu di kiri untuk mengelola
      <strong>data master</strong>, <strong>transaksi</strong>, dan <strong>laporan</strong>.
    </div>
    <?php
    $html = ob_get_clean();

    // pakai view sederhana yang sudah biasa dipakai
    $tmp = __DIR__ . '/views/crud/index.php';
    file_put_contents($tmp, $html);

    render('crud/index.php', ['title' => 'Dashboard']);
});


// ---------- MODULES ----------

// Masters
require __DIR__ . '/modules/masters/barang.php';
require __DIR__ . '/modules/masters/satuan.php';
require __DIR__ . '/modules/masters/vendor.php';
require __DIR__ . '/modules/masters/margin_penjualan.php';
require __DIR__ . '/modules/masters/user.php';
require __DIR__ . '/modules/masters/role.php';

// Transaksi
require __DIR__ . '/modules/transaksi/pengadaan.php';
require __DIR__ . '/modules/transaksi/penerimaan.php';
require __DIR__ . '/modules/transaksi/penjualan.php';

// Laporan
require __DIR__ . '/modules/laporan/kartu_stok.php';
require __DIR__ . '/modules/laporan/rekap_penjualan.php';
require __DIR__ . '/modules/laporan/views_db.php';
