<?php /* @var array $header, $barangOpts, $details */ ?>
<div class="card">
<div class="card-header">
<div class="row">
    <div class="col">
    <h2><?= e($title) ?></h2>
    <div class="muted">Created: <?= e($header['created_at']) ?> · User: <?= e($header['username']) ?></div>
    </div>
    <div class="col text-right">
    <?= $statusBadge ?>
    <div class="btn-group" style="margin-left:8px">
        <a class="btn btn-light" href="?r=trx.pengadaan.set_status&id=<?= e($header['idpengadaan']) ?>&to=D">Draft</a>
        <a class="btn btn-success" href="?r=trx.pengadaan.set_status&id=<?= e($header['idpengadaan']) ?>&to=A">Approve</a>
        <a class="btn btn-danger"  href="?r=trx.pengadaan.set_status&id=<?= e($header['idpengadaan']) ?>&to=C">Cancel</a>
    </div>
    </div>
</div>
<div class="mt-6">
    <span class="pill">Vendor: <b><?= e($header['nama_vendor']) ?></b></span>
    <span class="pill">ID: #<?= e($header['idpengadaan']) ?></span>
</div>
</div>

<div class="card-body">
<h3 class="mb-3">Tambah Detail</h3>
<form method="post" action="?r=trx.pengadaan.add_detail&id=<?= e($header['idpengadaan']) ?>" class="form-inline gap-8">
    <label>Barang</label>
    <select name="idbarang" required>
    <?php foreach($barangOpts as $bid=>$nm): ?>
        <option value="<?= e($bid) ?>"><?= e($nm) ?></option>
    <?php endforeach ?>
    </select>

    <label>Qty</label>
    <input type="number" name="jumlah" min="1" required>

    <label>Harga</label>
    <input type="number" name="harga_satuan" min="0" required>

    <button class="btn">Tambah</button>
</form>

<div class="mt-6"></div>
<table class="table">
    <thead>
    <tr>
        <th>ID</th><th>Barang</th><th>Qty</th><th>Harga</th><th>Subtotal</th>
    </tr>
    </thead>
    <tbody>
    <?php $subtotal = 0; foreach($details as $d): $subtotal += (int)$d['sub_total']; ?>
        <tr>
        <td><?= e($d['iddetail_pengadaan']) ?></td>
        <td><?= e($d['nama']) ?></td>
        <td class="text-right"><?= e($d['jumlah']) ?></td>
        <td class="text-right"><?= e($d['harga_satuan']) ?></td>
        <td class="text-right"><?= e($d['sub_total']) ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
    <tfoot>
    <?php $ppn = (int)round($subtotal*0.11); $total = $subtotal+$ppn; ?>
    <tr><th colspan="4" class="text-right">Subtotal</th><th class="text-right"><?= $subtotal ?></th></tr>
    <tr><th colspan="4" class="text-right">PPN 11%</th><th class="text-right"><?= $ppn ?></th></tr>
    <tr><th colspan="4" class="text-right">Total</th><th class="text-right"><?= $total ?></th></tr>
    </tfoot>
</table>

<div class="mt-6">
    <a class="btn btn-light" href="?r=trx.pengadaan.index">Kembali</a>
</div>
</div>
</div>
