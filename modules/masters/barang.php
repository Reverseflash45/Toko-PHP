<?php
// ===================== LIST =====================
$router->get('master.barang.index', function(){
  Auth::requireRole(['admin','superadmin']);
  $db = Database::conn();

  // params
  $q      = trim($_GET['q'] ?? '');
  $status = strtoupper($_GET['status'] ?? 'ALL');   // ALL|A|N  -> b.status 1/0
  $order  = $_GET['order'] ?? 'id_desc';            // id_desc|id_asc|nama_asc|nama_desc
  $limit  = (int)($_GET['limit'] ?? 200);
  if (!in_array($limit,[100,200,500,1000],true)) $limit = 200;

  // base
  $sql  = "SELECT b.idbarang, b.nama, b.jenis, b.harga, s.nama_satuan, b.status
           FROM barang b
           JOIN satuan s ON s.idsatuan=b.idsatuan
           WHERE 1=1";
  $bind = [];

  // search
  if ($q !== '') {
    $sql .= " AND b.nama LIKE ? ";
    $bind[] = "%$q%";
  }

  // status
  if ($status === 'A')      $sql .= " AND b.status=1 ";
  elseif ($status === 'N')  $sql .= " AND b.status=0 ";

  // order
  switch($order){
    case 'id_asc':    $sql .= " ORDER BY b.idbarang ASC "; break;
    case 'nama_asc':  $sql .= " ORDER BY b.nama ASC ";     break;
    case 'nama_desc': $sql .= " ORDER BY b.nama DESC ";    break;
    case 'id_desc':
    default:          $sql .= " ORDER BY b.idbarang DESC "; break;
  }

  $sql .= " LIMIT $limit";
  $st = $db->prepare($sql); $st->execute($bind); $rows = $st->fetchAll();

  // toolbar (single)
  ob_start(); ?>
  <div class="toolbar">
    <form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
      <input type="hidden" name="r" value="master.barang.index">

      <input type="text" name="q" placeholder="Cari nama..." value="<?= e($q) ?>" />

      <label>Status</label>
      <select name="status">
        <option value="ALL" <?= $status==='ALL'?'selected':'' ?>>Semua</option>
        <option value="A"   <?= $status==='A'  ?'selected':'' ?>>Aktif</option>
        <option value="N"   <?= $status==='N'  ?'selected':'' ?>>Nonaktif</option>
      </select>

      <label>Urut</label>
      <select name="order">
        <option value="id_desc"   <?= $order==='id_desc'  ?'selected':'' ?>>ID Terbaru</option>
        <option value="id_asc"    <?= $order==='id_asc'   ?'selected':'' ?>>ID Terlama</option>
        <option value="nama_asc"  <?= $order==='nama_asc' ?'selected':'' ?>>Nama A → Z</option>
        <option value="nama_desc" <?= $order==='nama_desc'?'selected':'' ?>>Nama Z → A</option>
      </select>

      <label>Limit</label>
      <select name="limit">
        <?php foreach([100,200,500,1000] as $opt): ?>
          <option value="<?= $opt ?>" <?= $limit===$opt?'selected':'' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>

      <button class="btn">Terapkan</button>
      <a class="btn outline" href="?r=master.barang.index">Reset</a>
    </form>
  </div>
  <?php $toolbar = ob_get_clean();

  // actions (hide delete for admin)
  $actions = [
    'Edit'  => fn($r)=>'?r=master.barang.edit&id='.$r['idbarang'],
  ];
  if (function_exists('is_superadmin') ? is_superadmin() : (($_SESSION['role'] ?? '')==='superadmin')) {
    $actions['Hapus'] = fn($r)=>'?r=master.barang.delete&id='.$r['idbarang'];
  }

  render('crud/list.php', [
    'title'   => 'Master Barang',
    'toolbar' => $toolbar,
    'columns' => ['ID','Nama','Jenis','Harga','Satuan','Status'],
    'fields'  => ['idbarang','nama','jenis','harga','nama_satuan','status'],
    'rows'    => $rows,
    'createUrl' => '?r=master.barang.create',
    'actions' => $actions,
  ]);
});

// ===================== CREATE =====================
$router->get('master.barang.create', function(){
  Auth::requireRole(['admin','superadmin']);
  $db = Database::conn();
  $opts = $db->query("SELECT idsatuan, nama_satuan FROM satuan WHERE status=1 ORDER BY nama_satuan")->fetchAll();
  $options = array_column($opts, 'nama_satuan','idsatuan');

  render('crud/form.php', [
    'title'=>'Tambah Barang',
    'action'=>'?r=master.barang.store',
    'back'=>'?r=master.barang.index',
    'fields'=>[
      ['name'=>'nama','label'=>'Nama','required'=>true],
      ['name'=>'jenis','label'=>'Jenis (B/J)','required'=>true],
      ['name'=>'idsatuan','label'=>'Satuan','type'=>'select','options'=>$options,'required'=>true],
      ['name'=>'harga','label'=>'Harga Beli (int)','type'=>'number'],
      ['name'=>'status','label'=>'Status (1=aktif, 0=nonaktif)','type'=>'number','required'=>true],
    ],
    'values'=>['status'=>1]
  ]);
});

// ===================== STORE =====================
$router->post('master.barang.store', function(){
  Auth::requireRole(['admin','superadmin']);
  $db = Database::conn();
  $st = $db->prepare("INSERT INTO barang(nama,jenis,idsatuan,harga,status) VALUES(?,?,?,?,?)");
  $st->execute([
    $_POST['nama'], $_POST['jenis'], $_POST['idsatuan'],
    $_POST['harga'] !== '' ? $_POST['harga'] : null,
    $_POST['status'] !== '' ? (int)$_POST['status'] : 1
  ]);
  redirect('master.barang.index');
});

// ===================== EDIT =====================
$router->get('master.barang.edit', function(){
  Auth::requireRole(['admin','superadmin']);
  $id = (int)($_GET['id'] ?? 0);
  $db = Database::conn();
  $st = $db->prepare("SELECT * FROM barang WHERE idbarang=?"); $st->execute([$id]); $row = $st->fetch();
  if(!$row){ echo "Not found"; return; }
  $opts = $db->query("SELECT idsatuan, nama_satuan FROM satuan WHERE status=1 ORDER BY nama_satuan")->fetchAll();
  $options = array_column($opts, 'nama_satuan','idsatuan');

  render('crud/form.php', [
    'title'=>'Edit Barang #'.$id,
    'action'=>'?r=master.barang.update&id='.$id,
    'back'=>'?r=master.barang.index',
    'fields'=>[
      ['name'=>'nama','label'=>'Nama','required'=>true],
      ['name'=>'jenis','label'=>'Jenis (B/J)','required'=>true],
      ['name'=>'idsatuan','label'=>'Satuan','type'=>'select','options'=>$options,'required'=>true],
      ['name'=>'harga','label'=>'Harga Beli (int)','type'=>'number'],
      ['name'=>'status','label'=>'Status (1=aktif, 0=nonaktif)','type'=>'number','required'=>true],
    ],
    'values'=>$row
  ]);
});

// ===================== UPDATE =====================
$router->post('master.barang.update', function(){
  Auth::requireRole(['admin','superadmin']);
  $id = (int)($_GET['id'] ?? 0);
  $db = Database::conn();
  $st = $db->prepare("UPDATE barang SET nama=?, jenis=?, idsatuan=?, harga=?, status=? WHERE idbarang=?");
  $st->execute([
    $_POST['nama'], $_POST['jenis'], $_POST['idsatuan'],
    $_POST['harga'] !== '' ? $_POST['harga'] : null,
    $_POST['status'] !== '' ? (int)$_POST['status'] : 1,
    $id
  ]);
  redirect('master.barang.index');
});

// ===================== DELETE =====================
$router->get('master.barang.delete', function(){
  Auth::requireRole(['superadmin']);
  $id = (int)($_GET['id'] ?? 0);
  Database::conn()->prepare("DELETE FROM barang WHERE idbarang=?")->execute([$id]);
  redirect('master.barang.index');
});
