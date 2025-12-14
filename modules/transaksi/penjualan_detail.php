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
<h2>Detail Penjualan #<?= e($id) ?></h2>
<p>Status: <b><?= e($header['status']) ?></b> | Tanggal: <?= e($header['created_at']) ?></p>

<table>
    <tr>
        <th>ID</th>
        <th>Barang</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Sub</th>
    </tr>
    <?php foreach ($details as $d): ?>
        <tr>
            <td><?= e($d['iddetail_penjualan']) ?></td>
            <td><?= e($d['nama']) ?></td>
            <td><?= e($d['jumlah']) ?></td>
            <td><?= e($d['harga_satuan']) ?></td>
            <td><?= e($d['sub_total']) ?></td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="4" align="right"><b>Subtotal</b></td>
        <td><?= e($subtotal) ?></td>
    </tr>
    <tr>
        <td colspan="4" align="right"><b>PPN 11%</b></td>
        <td><?= e($ppn) ?></td>
    </tr>
    <tr>
        <td colspan="4" align="right"><b>Total</b></td>
        <td><?= e($total) ?></td>
    </tr>
</table>

<br>
<a class="btn outline" href="?r=trx.penjualan.index">Kembali</a>
