<?php

// modules/laporan/kartu_stok.php

$router->get('laporan.kartu_stok', function () {

    Auth::requireRole(['admin','superadmin']);
    $db = Database::conn();

    // ====== BACA PARAM FILTER ======
    $barang = (int)($_GET['barang'] ?? 0);          // idbarang atau 0 = semua
    $jenis  = strtoupper($_GET['jenis'] ?? 'ALL');  // ALL | P | I | J
    $d1     = trim($_GET['d1'] ?? '');              // yyyy-mm-dd
    $d2     = trim($_GET['d2'] ?? '');              // yyyy-mm-dd

    // ====== BANGUN QUERY (SEKALIGUS TAMPIL STOK AKHIR) ======
    $sql = "
        SELECT 
            k.idkartu_stok   AS idstok,
            b.nama           AS nama_barang,
            k.jenis_transaksi,
            COALESCE(k.masuk,0)  AS masuk,
            COALESCE(k.keluar,0) AS keluar,
            (COALESCE(k.masuk,0) - COALESCE(k.keluar,0)) AS delta_stock,
            k.stock          AS stok_akhir,
            k.created_at,
            k.idtransaksi
        FROM kartu_stok k
        JOIN barang b ON b.idbarang = k.idbarang
        WHERE 1=1
    ";
    $bind = [];

    // filter barang
    if ($barang > 0) {
        $sql .= " AND k.idbarang = ? ";
        $bind[] = $barang;
    }

    // filter jenis transaksi (P = Pengadaan, I = Penerimaan, J = Penjualan)
    if (in_array($jenis, ['P','I','J'], true)) {
        $sql .= " AND k.jenis_transaksi = ? ";
        $bind[] = $jenis;
    }

    // filter tanggal
    if ($d1 !== '' && $d2 !== '') {
        $sql .= " AND DATE(k.created_at) BETWEEN ? AND ? ";
        $bind[] = $d1;
        $bind[] = $d2;
    } elseif ($d1 !== '') {
        $sql .= " AND DATE(k.created_at) >= ? ";
        $bind[] = $d1;
    } elseif ($d2 !== '') {
        $sql .= " AND DATE(k.created_at) <= ? ";
        $bind[] = $d2;
    }

    $sql .= " ORDER BY k.created_at DESC, k.idkartu_stok DESC LIMIT 500";

    $st = $db->prepare($sql);
    $st->execute($bind);
    $rows = $st->fetchAll();

    // ====== OPSI DROPDOWN BARANG ======
    $opts = $db->query("SELECT idbarang, nama FROM barang ORDER BY nama")->fetchAll();

    // ====== TOOLBAR (FILTER ATAS) ======
    ob_start();
    ?>
    <div class="toolbar">
      <form method="get" action="" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <input type="hidden" name="r" value="laporan.kartu_stok">

        <label style="font-weight:600">Barang</label>
        <select name="barang">
          <option value="0">Semua</option>
          <?php foreach ($opts as $o): ?>
            <option value="<?= e($o['idbarang']) ?>" <?= $barang === (int)$o['idbarang'] ? 'selected' : '' ?>>
              <?= e($o['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label style="font-weight:600">Jenis</label>
        <select name="jenis">
          <option value="ALL" <?= $jenis === 'ALL' ? 'selected' : '' ?>>Semua</option>
          <option value="P"   <?= $jenis === 'P'   ? 'selected' : '' ?>>Pengadaan (P)</option>
          <option value="I"   <?= $jenis === 'I'   ? 'selected' : '' ?>>Penerimaan (I)</option>
          <option value="J"   <?= $jenis === 'J'   ? 'selected' : '' ?>>Penjualan (J)</option>
        </select>

        <label style="font-weight:600">Tanggal</label>
        <input type="date" name="d1" value="<?= e($d1) ?>">
        <span style="opacity:.8">s/d</span>
        <input type="date" name="d2" value="<?= e($d2) ?>">

        <button class="btn" type="submit">Terapkan</button>
        <a class="btn outline" href="?r=laporan.kartu_stok">Reset</a>
      </form>
    </div>
    <?php
    $toolbar = ob_get_clean();

    // ====== RENDER LIST ======
    render('crud/list.php', [
        'title'   => 'Kartu Stok',
        'toolbar' => $toolbar,
        'columns' => [
            'ID',
            'Barang',
            'Jenis',
            'Masuk',
            'Keluar',
            'Δ Stok',
            'Stok Akhir',
            'Waktu',
            'ID Transaksi'
        ],
        'fields'  => [
            'idstok',
            'nama_barang',
            'jenis_transaksi',
            'masuk',
            'keluar',
            'delta_stock',
            'stok_akhir',
            'created_at',
            'idtransaksi'
        ],
        'rows'    => $rows,
        'actions' => []
    ]);
});