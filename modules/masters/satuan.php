<?php
// ===================== LIST =====================
$router->get('master.satuan.index', function(){
  Auth::requireRole(['admin','superadmin']);
  $db = Database::conn();

  $q      = trim($_GET['q'] ?? '');
  $status = strtoupper($_GET['status'] ?? 'ALL');   // ALL|A|N -> status 1/0
  $order  = $_GET['order'] ?? 'id_desc';            // id_desc|id_asc|nama_asc|nama_desc
  $limit  = (int)($_GET['limit'] ?? 200);
  if (!in_array($limit,[100,200,500,1000],true)) $limit = 200;

  $sql  = "SELECT * FROM satuan WHERE 1=1";
  $bind = [];

  if ($q !== '') { $sql .= " AND nama_satuan LIKE ? "; $bind[] = "%$q%"; }
  if ($status === 'A')      $sql .= " AND status=1 ";
  elseif ($status === 'N')  $sql .= " AND status=0 ";

  switch($order){
    case 'id_asc':    $sql .= " ORDER BY idsatuan ASC "; break;
    case 'nama_asc':  $sql .= " ORDER BY nama_satuan ASC "; break;
    case 'nama_desc': $sql .= " ORDER BY nama_satuan DESC "; break;
    case 'id_desc':
    default:          $sql .= " ORDER BY idsatuan DESC "; break;
  }

  $sql .= " LIMIT $limit";
  $st = $db->prepare($sql); $st->execute($bind); $rows = $st->fetchAll();

  ob_start(); ?>
  <div class="toolbar">
    <form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
      <input type="hidden" name="r" value="master.satuan.index">

      <input type="text" name="q" placeholder="Cari satuan..." value="<?= e($q) ?>" />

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
      <a class="btn outline" href="?r=master.satuan.index">Reset</a>
    </form>
  </div>
  <?php $toolbar = ob_get_clean();

  $actions = [
    'Edit'  => fn($r)=>'?r=master.satuan.edit&id='.$r['idsatuan'],
  ];
  if (function_exists('is_superadmin') ? is_superadmin() : (($_SESSION['role'] ?? '')==='superadmin')) {
    $actions['Hapus'] = fn($r)=>'?r=master.satuan.delete&id='.$r['idsatuan'];
  }

  render('crud/list.php', [
    'title'=>'Master Satuan',
    'toolbar'=>$toolbar,
    'columns'=>['ID','Nama Satuan','Status'],
    'fields' =>['idsatuan','nama_satuan','status'],
    'rows'=>$rows,
    'createUrl'=>'?r=master.satuan.create',
    'actions'=>$actions
  ]);
});

// ===================== CREATE =====================
$router->get('master.satuan.create', function(){
  Auth::requireRole(['admin','superadmin']);
  render('crud/form.php', [
    'title'=>'Tambah Satuan',
    'action'=>'?r=master.satuan.store',
    'back'=>'?r=master.satuan.index',
    'fields'=>[
      ['name'=>'nama_satuan','label'=>'Nama Satuan','required'=>true],
      ['name'=>'status','label'=>'Status (1=aktif, 0=nonaktif)','type'=>'number','required'=>true],
    ],
    'values'=>['status'=>1]
  ]);
});

// ===================== STORE =====================
$router->post('master.satuan.store', function(){
  Auth::requireRole(['admin','superadmin']);
  Database::conn()->prepare("INSERT INTO satuan(nama_satuan,status) VALUES(?,?)")
  ->execute([$_POST['nama_satuan'], $_POST['status'] !== '' ? (int)$_POST['status'] : 1]);
  redirect('master.satuan.index');
});

// ===================== EDIT =====================
$router->get('master.satuan.edit', function(){
  Auth::requireRole(['admin','superadmin']);
  $id=(int)($_GET['id']??0);
  $st=Database::conn()->prepare("SELECT * FROM satuan WHERE idsatuan=?"); $st->execute([$id]); $row=$st->fetch();
  render('crud/form.php', [
    'title'=>'Edit Satuan #'.$id,
    'action'=>'?r=master.satuan.update&id='.$id,
    'back'=>'?r=master.satuan.index',
    'fields'=>[
      ['name'=>'nama_satuan','label'=>'Nama Satuan','required'=>true],
      ['name'=>'status','label'=>'Status (1=aktif, 0=nonaktif)','type'=>'number','required'=>true],
    ],
    'values'=>$row
  ]);
});

// ===================== UPDATE =====================
$router->post('master.satuan.update', function(){
  Auth::requireRole(['admin','superadmin']);
  $id=(int)($_GET['id']??0);
  Database::conn()->prepare("UPDATE satuan SET nama_satuan=?, status=? WHERE idsatuan=?")
  ->execute([$_POST['nama_satuan'], $_POST['status'] !== '' ? (int)$_POST['status'] : 1, $id]);
  redirect('master.satuan.index');
});

// ===================== DELETE =====================
$router->get('master.satuan.delete', function(){
  Auth::requireRole(['superadmin']);
  $id=(int)($_GET['id']??0);
  Database::conn()->prepare("DELETE FROM satuan WHERE idsatuan=?")->execute([$id]);
  redirect('master.satuan.index');
});
