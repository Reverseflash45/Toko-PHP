<?php
// views/laporan/kartu_stok.php
// Variabel: $rows
?>
<style>
.ks-wrap{
  display:flex;
  flex-direction:column;
  gap:16px;
}
.ks-card{
  background:#0d1117;
  border:1px solid #30363d;
  border-radius:12px;
  padding:12px 14px;
}
.ks-title{
  font-size:15px;
  font-weight:600;
  margin-bottom:6px;
}
.ks-sub{
  font-size:12px;
  color:#8da2b5;
  margin-bottom:8px;
}
.ks-table{
  width:100%;
  border-collapse:collapse;
  font-size:12px;
}
.ks-table th,
.ks-table td{
  border-bottom:1px solid #30363d;
  padding:4px 6px;
}
.ks-table th{
  text-align:left;
  color:#9ca3af;
  font-weight:500;
}
.text-right{text-align:right;}
.badge-in{
  background:#22c55e1a;
  color:#4ade80;
  border-radius:999px;
  padding:2px 8px;
  font-size:11px;
}
.badge-out{
  background:#ef44441a;
  color:#fca5a5;
  border-radius:999px;
  padding:2px 8px;
  font-size:11px;
}
</style>

<div class="ks-wrap">
<?php
$curBarang = null;
if (!$rows) {
    echo "<p class='ks-sub'>Belum ada data kartu stok.</p>";
} else {
    foreach($rows as $r){
        if ($curBarang !== $r['idbarang']) {
            // tutup table sebelumnya (auto kelar karena HTML)
            if ($curBarang !== null) {
                echo "</tbody></table></div>";
            }
            // mulai kartu baru per barang
            $curBarang = $r['idbarang'];
            echo "<div class='ks-card'>";
            echo "<div class='ks-title'>".e($r['nama_barang'])."</div>";
            echo "<div class='ks-sub'>Histori transaksi untuk barang ini</div>";
            echo "<table class='ks-table'>
                    <thead>
                      <tr>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th class='text-right'>Masuk</th>
                        <th class='text-right'>Keluar</th>
                        <th class='text-right'>Stok Setelah</th>
                        <th>ID Transaksi</th>
                      </tr>
                    </thead>
                    <tbody>";
        }
        $jenis = $r['jenis_transaksi'] === 'M' ? 'Masuk' : 'Keluar';
        $badge = $r['jenis_transaksi'] === 'M' ? 'badge-in' : 'badge-out';

        echo "<tr>";
        echo "<td>".e($r['created_at'])."</td>";
        echo "<td><span class='{$badge}'>".e($jenis)."</span></td>";
        echo "<td class='text-right'>".e($r['masuk'] ?: 0)."</td>";
        echo "<td class='text-right'>".e($r['keluar'] ?: 0)."</td>";
        echo "<td class='text-right'>".e($r['stock'] ?: 0)."</td>";
        echo "<td>".e($r['idtransaksi'])."</td>";
        echo "</tr>";
    }
    // tutup kartu terakhir
    if ($curBarang !== null) {
        echo "</tbody></table></div>";
    }
}
?>
</div>
