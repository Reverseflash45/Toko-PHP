<?php
// ===================== LIST =====================
$router->get('master.vendor.index', function () {
  Auth::requireRole(['admin','superadmin']);
  $db = Database::conn();

  $q      = trim($_GET['q'] ?? '');
  $status = strtoupper($_GET['status'] ?? 'ALL');   // ALL|A|N  (vendor.status 'A' aktif)
  $order  = $_GET['order'] ?? 'id_desc';            // id_desc|id_asc|nama_asc|nama_desc
  $limit  = (int)($_GET['limit'] ?? 200);
  if (!in_array($limit,[100,200,500,1000],true)) $limit = 200;

  $sql  = "SELECT * FROM vendor WHERE 1=1";
  $bind = [];

  if ($q !== '') { $sql .= " AND nama_vendor LIKE ? "; $bind[] = "%$q%"; }

  if ($status === 'A') {
    $sql .= " AND status='A' ";
  } elseif ($status === 'N') {
    $sql .= " AND (status IS NULL OR status<>'A') ";
  }

  switch($order){
    case 'id_asc':    $sql .= " ORDER BY idvendor ASC "; break;
    case 'nama_asc':  $sql .= " ORDER BY nama_vendor ASC "; break;
    case 'nama_desc': $sql .= " ORDER BY nama_vendor DESC "; break;
    case 'id_desc':
    default:          $sql .= " ORDER BY idvendor DESC "; break;
  }

  $sql .= " LIMIT $limit";
  $st = $db->prepare($sql); $st->execute($bind); $rows = $st->fetchAll();

  ob_start(); ?>
  <div class="toolbar">
    <form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
      <input type="hidden" name="r" value="master.vendor.index">

      <input type="text" name="q" placeholder="Cari vendor..." value="<?= e($q) ?>" />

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
      <a class="btn outline" href="?r=master.vendor.index">Reset</a>
    </form>
  </div>
  <?php $toolbar = ob_get_clean();

  $actions = [
    'Edit'  => fn($r)=>'?r=master.vendor.edit&id='.$r['idvendor'],
  ];
  if (function_exists('is_superadmin') ? is_superadmin() : (($_SESSION['role'] ?? '')==='superadmin')) {
    $actions['Hapus'] = fn($r)=>'?r=master.vendor.delete&id='.$r['idvendor'];
  }

  render('crud/list.php', [
    'title'=>'Master Vendor',
    'toolbar'=>$toolbar,
    'columns'=>['ID','Nama Vendor','Badan Hukum','Status'],
    'fields' =>['idvendor','nama_vendor','badan_hukum','status'],
    'rows'=>$rows,
    'createUrl'=>'?r=master.vendor.create',
    'actions'=>$actions
  ]);
});

// ===================== CREATE =====================
$router->get('master.vendor.create', function () {
  Auth::requireRole(['admin','superadmin']);
  render('crud/form.php', [
    'title'=>'Tambah Vendor',
    'action'=>'?r=master.vendor.store',
    'back'=>'?r=master.vendor.index',
    'fields'=>[
      ['name'=>'nama_vendor','label'=>'Nama Vendor','required'=>true],
      ['name'=>'badan_hukum','label'=>'Badan Hukum (1 huruf opsional)'],
      ['name'=>'status','label'=>'Status (A=aktif, kosong/non-A=nonaktif)'],
    ],
    'values'=>['status'=>'A']
  ]);
});

// ===================== STORE =====================
$router->post('master.vendor.store', function () {
  Auth::requireRole(['admin','superadmin']);
  Database::conn()->prepare("INSERT INTO vendor(nama_vendor,badan_hukum,status) VALUES(?,?,?)")
  ->execute([$_POST['nama_vendor'], $_POST['badan_hukum'] ?? null, $_POST['status'] ?? 'A']);
  redirect('master.vendor.index');
});

// ===================== EDIT =====================
$router->get('master.vendor.edit', function () {
  Auth::requireRole(['admin','superadmin']);
  $id = (int)($_GET['id'] ?? 0);
  $st = Database::conn()->prepare("SELECT * FROM vendor WHERE idvendor=?"); $st->execute([$id]); $row = $st->fetch();
  render('crud/form.php', [
    'title'=>'Edit Vendor #'.$id,
    'action'=>'?r=master.vendor.update&id='.$id,
    'back'=>'?r=master.vendor.index',
    'fields'=>[
      ['name'=>'nama_vendor','label'=>'Nama Vendor','required'=>true],
      ['name'=>'badan_hukum','label'=>'Badan Hukum (1 huruf)'],
      ['name'=>'status','label'=>'Status (A=aktif, kosong/non-A=nonaktif)'],
    ],
    'values'=>$row
  ]);
});

// ===================== UPDATE =====================
$router->post('master.vendor.update', function () {
  Auth::requireRole(['admin','superadmin']);
  $id = (int)($_GET['id'] ?? 0);
  Database::conn()->prepare("UPDATE vendor SET nama_vendor=?, badan_hukum=?, status=? WHERE idvendor=?")
  ->execute([$_POST['nama_vendor'], $_POST['badan_hukum'] ?? null, $_POST['status'] ?? null, $id]);
  redirect('master.vendor.index');
});

// ===================== DELETE =====================
$router->get('master.vendor.delete', function(){
  Auth::requireRole(['superadmin']);
  $id=(int)($_GET['id']??0);
  Database::conn()->prepare("DELETE FROM vendor WHERE idvendor=?")->execute([$id]);
  redirect('master.vendor.index');
});
