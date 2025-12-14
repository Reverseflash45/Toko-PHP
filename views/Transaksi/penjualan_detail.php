<?php
// safety default
$penjualan  = $penjualan  ?? [];
$details    = $details    ?? [];
$barangOpts = $barangOpts ?? [];
$subtotal   = $subtotal   ?? 0;
$ppn        = $ppn        ?? 0;
$total      = $total      ?? 0;

$id      = isset($penjualan['idpenjualan']) ? (int)$penjualan['idpenjualan'] : 0;
$status  = $penjualan['status']     ?? '';
$tanggal = $penjualan['created_at'] ?? '';
?>

<div style="padding:16px;">
  <h2>Penjualan #<?= e($id) ?></h2>

  <p>
    Status: <strong><?= e($status) ?></strong>
    &nbsp; | &nbsp;
    Tanggal: <?= e($tanggal) ?>
  </p>

  <h3>Tambah Detail Penjualan</h3>
  <form method="post"
        action="?r=trx.penjualan.add_detail&id=<?= e($id) ?>"
        style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:16px;">
    <label>Barang:
      <select name="idbarang">
        <?php foreach ($barangOpts as $bid => $nama): ?>
          <option value="<?= e($bid) ?>"><?= e($nama) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Qty:
      <input type="number" name="jumlah" required>
    </label>

    <label>Harga:
      <input type="number" name="harga_satuan" required>
    </label>

    <button class="btn" type="submit">Tambah</button>
  </form>

  <h3>Detail Penjualan</h3>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Barang</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Sub</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$details): ?>
        <tr><td colspan="6">Belum ada detail.</td></tr>
      <?php else: ?>
        <?php foreach ($details as $d): ?>
          <?php $sub = (int)$d['jumlah'] * (int)$d['harga_satuan']; ?>
          <tr>
            <td><?= e($d['iddetail_penjualan']) ?></td>
            <td><?= e($d['nama'] ?? $d['nama_barang'] ?? '') ?></td>
            <td><?= e($d['jumlah']) ?></td>
            <td><?= e($d['harga_satuan']) ?></td>
            <td><?= e($sub) ?></td>
            <td class="actions">
              <a href="?r=trx.penjualan.delete_detail&id=<?= e($d['iddetail_penjualan']) ?>"
                 onclick="return confirm('Hapus baris ini?')">
                Hapus
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" style="text-align:right;"><strong>Subtotal</strong></td>
        <td colspan="2"><?= e($subtotal) ?></td>
      </tr>
      <tr>
        <td colspan="4" style="text-align:right;"><strong>PPN 11%</strong></td>
        <td colspan="2"><?= e($ppn) ?></td>
      </tr>
      <tr>
        <td colspan="4" style="text-align:right;"><strong>Total</strong></td>
        <td colspan="2"><?= e($total) ?></td>
      </tr>
    </tfoot>
  </table>

  <br>
  <a href="?r=trx.penjualan.index" class="btn outline">Kembali</a>
</div>
