<?php
$pengadaan  = $pengadaan  ?? [];
$details    = $details    ?? [];
$barangOpts = $barangOpts ?? [];

$id        = isset($pengadaan['idpengadaan']) ? (int)$pengadaan['idpengadaan'] : 0;
$status    = $pengadaan['status']    ?? 'D';
$tanggal   = $pengadaan['created_at'] ?? '';
$vendor    = $pengadaan['vendor_idvendor'] ?? '';

$statusLabel = [
  'D' => 'Draft',
  'P' => 'Progress',
  'S' => 'Selesai'
][$status] ?? $status;

$subtotal = $subtotal ?? 0;
$ppn      = $ppn ?? 0;
$total    = $total ?? 0;
?>

<div style="padding:16px;">
  <h2>Pengadaan #<?= e($id) ?></h2>
  <p>
    Vendor: <strong><?= e($vendor) ?></strong><br>
    Status: <strong><?= e($statusLabel) ?></strong><br>
    Tanggal: <?= e($tanggal) ?>
  </p>

  <hr>

  <h3>Tambah Detail Pengadaan</h3>
  <form method="post" action="?r=trx.pengadaan.add_detail&id=<?= e($id) ?>"
        style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:16px;">
    <input type="hidden" name="idpengadaan" value="<?= e($id) ?>">

    <label>Barang:
      <select name="idbarang" required>
        <?php foreach ($barangOpts as $bid => $nama): ?>
          <option value="<?= e($bid) ?>"><?= e($nama) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Qty:
      <input type="number" name="jumlah" min="1" required>
    </label>

    <label>Harga:
      <input type="number" name="harga_satuan" min="0" required>
    </label>

    <button class="btn" type="submit">Tambah</button>
  </form>

  <h3>Detail Pengadaan</h3>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Barang</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Sub Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$details): ?>
        <tr><td colspan="6">Belum ada detail.</td></tr>
      <?php else: ?>
        <?php foreach ($details as $d): ?>
          <tr>
            <td><?= e($d['iddetail_pengadaan']) ?></td>
            <td><?= e($d['nama']) ?></td>
            <td><?= e($d['jumlah']) ?></td>
            <td><?= e($d['harga_satuan']) ?></td>
            <td><?= e($d['sub_total']) ?></td>
            <td>
              <a href="?r=trx.pengadaan.delete_detail&id=<?= e($d['iddetail_pengadaan']) ?>"
                 onclick="return confirm('Hapus detail ini?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" style="text-align:right;"><strong>Subtotal</strong></td>
        <td><?= e($subtotal) ?></td>
      </tr>
      <tr>
        <td colspan="4" style="text-align:right;"><strong>PPN 11%</strong></td>
        <td><?= e($ppn) ?></td>
      </tr>
      <tr>
        <td colspan="4" style="text-align:right;"><strong>Total</strong></td>
        <td><?= e($total) ?></td>
      </tr>
    </tfoot>
  </table>

  <br>
  <a href="?r=trx.pengadaan.index" class="btn outline">Kembali</a>
</div>