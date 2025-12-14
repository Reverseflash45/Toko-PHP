<?php
$penerimaan  = $penerimaan  ?? [];
$details     = $details     ?? [];
$barangOpts  = $barangOpts  ?? [];
$subtotal    = $subtotal    ?? 0;
$ppn         = $ppn         ?? 0;
$total       = $total       ?? 0;

$id          = (int)($penerimaan['idpenerimaan'] ?? 0);
$idpengadaan = $penerimaan['idpengadaan'] ?? '-';
$statusRaw   = $penerimaan['status'] ?? 'D';
$tanggal     = $penerimaan['created_at'] ?? '';
$vendor      = $penerimaan['nama_vendor'] ?? '';
$username    = $penerimaan['username'] ?? '';

$statusLabel = [
  'D' => 'Draft',
  'P' => 'Progress',
  'S' => 'Selesai'
][$statusRaw] ?? $statusRaw;
?>

<div style="padding:16px;">
  <h2>Penerimaan #<?= e($id) ?></h2>
  <p>
    Pengadaan: <strong>#<?= e($idpengadaan) ?></strong><br>
    Vendor: <strong><?= e($vendor) ?></strong><br>
    User: <strong><?= e($username) ?></strong><br>
    Status: <strong><?= e($statusLabel) ?></strong><br>
    Tanggal: <?= e($tanggal) ?>
  </p>

  <hr><br>

  <h3>Tambah Detail Penerimaan</h3>
  <form method="post"
        action="?r=trx.penerimaan.add_detail&id=<?= e($id) ?>"
        style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:16px;">
    <input type="hidden" name="idpenerimaan" value="<?= e($id) ?>">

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

  <h3>Detail Penerimaan</h3>
  <table>
    <thead>
      <tr>
        <th>ID Detail</th>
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
            <td><?= e($d['iddetail_penerimaan']) ?></td>
            <td><?= e($d['nama']) ?></td>
            <td><?= e($d['jumlah']) ?></td>
            <td><?= e($d['harga_satuan']) ?></td>
            <td><?= e($d['sub_total']) ?></td>
            <td>
              <a href="?r=trx.penerimaan.delete_detail&id=<?= e($d['iddetail_penerimaan']) ?>"
                 onclick="return confirm('Hapus detail ini?')">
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
  <a href="?r=trx.penerimaan.index" class="btn outline">Kembali</a>
</div>
