<?php
$router->get('laporan.rekap', function(){
Auth::requireRole(['admin','superadmin']);
$data = null;
if (isset($_GET['start'], $_GET['end'])) {
$db = Database::conn();
$st = $db->prepare("CALL sp_rekap_penjualan(?,?)");
$st->execute([$_GET['start'], $_GET['end']]);
$data = $st->fetchAll();
$st->closeCursor();
}
$title = 'Rekap Penjualan (SP)';
$rows = $data ?? [];
$columns = ['Tanggal','Jumlah Transaksi','Subtotal','PPN','Total'];
$fields = ['tanggal','jumlah_transaksi','subtotal','total_ppn','total_nilai'];
render('crud/list.php', [
'title'=>$title,
'columns'=>$columns,
'fields'=>$fields,
'rows'=>$rows,
'createUrl'=>null,
'actions'=>[]
]);
echo '<form method="get" style="margin-top:12px">';
echo '<input type="hidden" name="r" value="laporan.rekap">';
echo 'Start: <input type="date" name="start" required> ';
echo 'End: <input type="date" name="end" required> ';
echo '<button class="btn">Terapkan</button></form>';
});
