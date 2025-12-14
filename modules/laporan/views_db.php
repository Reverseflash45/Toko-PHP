<?php
// modules/laporan/views_db.php

$router->get('laporan.views', function(){
    Auth::requireRole(['admin','superadmin']);
    $db = Database::conn();

    // daftar view di DB + label manusiawi
    $views = [
        'v_barang_lengkap'            => 'Barang lengkap',
        'v_vendor_aktif'              => 'Vendor aktif',
        'v_user_dengan_role'          => 'User dengan role',
        'v_pengadaan_header'          => 'Pengadaan (header)',
        'v_detail_pengadaan_lengkap'  => 'Detail pengadaan',
        'v_penerimaan_header'         => 'Penerimaan (header)',
        'v_detail_penerimaan_lengkap' => 'Detail penerimaan',
        'v_penjualan_header'          => 'Penjualan (header)',
        'v_detail_penjualan_lengkap'  => 'Detail penjualan',
        'v_stok_akhir_per_barang'     => 'Stok akhir per barang',
        'v_barang_harga_jual'         => 'Barang & harga jual',
    ];

    $keys = array_keys($views);

    // view yang dipilih dari URL
    $name = $_GET['v'] ?? $keys[0];
    if (!isset($views[$name])) {
        $name = $keys[0];
    }

    // ambil data dari view (dibatasi 200 baris)
    $rows = $db->query("SELECT * FROM `$name` LIMIT 200")->fetchAll();
    $columns = array_keys($rows[0] ?? ['info' => '(kosong)']);

    // ============== TOOLBAR ATAS (HANYA DROPDOWN, TANPA PILLS) ==============
    ob_start(); ?>
    <div class="toolbar view-toolbar">
        <form method="get" class="view-toolbar-form">
            <input type="hidden" name="r" value="laporan.views">
            <label>Pilih view</label>
            <select name="v" onchange="this.form.submit()">
                <?php foreach($views as $k => $label): ?>
                    <option value="<?= e($k) ?>" <?= $k===$name ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <noscript>
                <button class="btn">Tampilkan</button>
            </noscript>
        </form>
    </div>
    <?php
    $toolbar = ob_get_clean();

    // render pakai template list standar
    render('crud/list.php', [
        'title'   => 'Views',
        'toolbar' => $toolbar,
        'columns' => $columns,
        'fields'  => $columns,
        'rows'    => $rows,
        'createUrl' => null,
        'actions' => []
    ]);
});
