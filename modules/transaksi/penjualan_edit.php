<?php
Auth::requireRole(['admin','superadmin']);
$db = Database::conn();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    echo "ID penjualan tidak valid";
    return;
}

$st = $db->prepare("SELECT * FROM penjualan WHERE idpenjualan=?");
$st->execute([$id]);
$header = $st->fetch();
if (!$header) {
    echo "Penjualan tidak ditemukan";
    return;
}

$barang = $db->query("SELECT idbarang, nama FROM barang ORDER BY nama")->fetchAll();
$barangOpts = array_column($barang, 'nama', 'idbarang');

$det = $db->prepare("
    SELECT d.*, b.nama 
    FROM detail_penjualan d
    JOIN barang b ON b.idbarang = d.idbarang
    WHERE d.idpenjualan = ?
    ORDER BY d.iddetail_penjualan DESC
");
$det->execute([$id]);
$details = $det->fetchAll();

$subtotal = 0;
foreach ($details as $d) {
    $subtotal += (int)$d['sub_total'];
}
$ppn = (int)round($subtotal * 0.11);
$total = $subtotal + $ppn;
?>
<h2>Penjualan #<?= e($id) ?></h2>
<p>Status: <b><?= e($header['status']) ?></b> | Tanggal: <?= e($header['created_at']) ?></p>

<h3>Ubah Status</h3>
<form method="post" action="?r=trx.penjualan.update_status&id=<?= e($id) ?>" style="margin-bottom:20px">
    <label>
        Status
        <input type="text" name="status" value="<?= e($header['status']) ?>" required>
    </label>
    <button class="btn" type="submit">Simpan Status</button>
</form>

<h3>Tambah Detail Penjualan</h3>
<form method="post" action="?r=trx.penjualan.add_detail&id=<?= e($id) ?>" style="margin-bottom:20px">
    Barang
    <select name="idbarang">
        <?php foreach ($barangOpts as $bid => $nm): ?>
            <option value="<?= e($bid) ?>"><?= e($nm) ?></option>
        <?php endforeach; ?>
    </select>
    Qty
    <input type="number" name="jumlah" min="1" required>
    Harga
    <input type="number" name="harga_satuan" min="0" required>
    <button class="btn" type="submit">Tambah</button>
</form>

<h3>Detail Penjualan</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Barang</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Sub</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($details as $d): ?>
        <tr>
            <td><?= e($d['iddetail_penjualan']) ?></td>
            <td><?= e($d['nama']) ?></td>
            <td><?= e($d['jumlah']) ?></td>
            <td><?= e($d['harga_satuan']) ?></td>
            <td><?= e($d['sub_total']) ?></td>
            <td>
                <a href="?r=trx.penjualan.delete_detail&id=<?= e($id) ?>&detail=<?= e($d['iddetail_penjualan']) ?>"
                   onclick="return confirm('Hapus detail ini?')">
                    Hapus
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="4" align="right"><b>Subtotal</b></td>
        <td><?= e($subtotal) ?></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="4" align="right"><b>PPN 11%</b></td>
        <td><?= e($ppn) ?></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="4" align="right"><b>Total</b></td>
        <td><?= e($total) ?></td>
        <td></td>
    </tr>
</table>

<br>
<a class="btn outline" href="?r=trx.penjualan.index">Kembali</a>
