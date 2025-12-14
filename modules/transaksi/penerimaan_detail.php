<div class="card">
    <h2>Detail Penerimaan #<?= $header['idpenerimaan'] ?></h2>
    <p>Status: <b><?= $header['status'] ?></b></p>
</div>

<div class="card">
    <h3>Tambah Detail</h3>
    <form method="post" action="?r=trx.penerimaan.add_detail&id=<?= $header['idpenerimaan'] ?>">
        <label>Barang</label>
        <select name="idbarang" required>
            <?php foreach($options as $id=>$nama): ?>
                <option value="<?= $id ?>"><?= $nama ?></option>
            <?php endforeach ?>
        </select>

        <label>Jumlah</label>
        <input type="number" name="jumlah" required>

        <label>Harga Satuan</label>
        <input type="number" name="harga_satuan" required>

        <button class="btn">Tambah</button>
    </form>
</div>

<div class="card">
    <h3>Detail Barang</h3>

    <table>
        <tr>
            <th>ID</th><th>Barang</th><th>Qty</th><th>Harga</th><th>Subtotal</th>
        </tr>

        <?php foreach($details as $d): ?>
        <tr>
            <td><?= $d['iddetail_penerimaan'] ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['jumlah'] ?></td>
            <td><?= $d['harga_satuan'] ?></td>
            <td><?= $d['sub_total'] ?></td>
        </tr>
        <?php endforeach ?>
    </table>
</div>
