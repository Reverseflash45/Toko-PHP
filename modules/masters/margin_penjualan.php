<?php
// ===================== LIST =====================
$router->get('master.margin.index', function(){
  Auth::requireRole(['superadmin']);
  $db = Database::conn();

  $q      = trim($_GET['q'] ?? '');                 // cari by username (owner) ATAU persen
  $status = strtoupper($_GET['status'] ?? 'ALL');   // ALL|A|N -> status 1/0
  $order  = $_GET['order'] ?? 'id_desc';            // id_desc|id_asc|persen_asc|persen_desc
  $limit  = (int)($_GET['limit'] ?? 200);
  if (!in_array($limit,[100,200,500,1000],true)) $limit = 200;

  $sql = "SELECT m.idmargin_penjualan, m.persen, m.status, m.created_at, u.username
          FROM margin_penjualan m
          JOIN user u ON u.iduser=m.iduser
          WHERE 1=1";
  $bind = [];

  if ($q !== '') {
    // cari di username atau persen
    $sql .= " AND (u.username LIKE ? OR CAST(m.persen AS CHAR) LIKE ?) ";
    $bind[] = "%$q%"; $bind[] = "%$q%";
  }

  if ($status === 'A')      $sql .= " AND m.status=1 ";
  elseif ($status === 'N')  $sql .= " AND m.status=0 ";

  switch($order){
    case 'id_asc':       $sql .= " ORDER BY m.idmargin_penjualan ASC "; break;
    case 'persen_asc':   $sql .= " ORDER BY m.persen ASC ";             break;
    case 'persen_desc':  $sql .= " ORDER BY m.persen DESC ";            break;
    case 'id_desc':
    default:             $sql .= " ORDER BY m.idmargin_penjualan DESC "; break;
  }

  $sql .= " LIMIT $limit";
  $st = $db->prepare($sql); $st->execute($bind); $rows = $st->fetchAll();

  ob_start(); ?>
  <div class="toolbar">
    <form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
      <input type="hidden" name="r" value="master.margin.index">

      <input type="text" name="q" placeholder="Cari username/persen..." value="<?= e($q) ?>" />

      <label>Status</label>
      <select name="status">
        <option value="ALL" <?= $status==='ALL'?'selected':'' ?>>Semua</option>
        <option value="A"   <?= $status==='A'  ?'selected':'' ?>>Aktif</option>
        <option value="N"   <?= $status==='N'  ?'selected':'' ?>>Nonaktif</option>
      </select>

      <label>Urut</label>
      <select name="order">
        <option value="id_desc"      <?= $order==='id_desc'     ?'selected':'' ?>>ID Terbaru</option>
        <option value="id_asc"       <?= $order==='id_asc'      ?'selected':'' ?>>ID Terlama</option>
        <option value="persen_asc"   <?= $order==='persen_asc'  ?'selected':'' ?>>Persen ↑</option>
        <option value="persen_desc"  <?= $order==='persen_desc' ?'selected':'' ?>>Persen ↓</option>
      </select>

      <label>Limit</label>
      <select name="limit">
        <?php foreach([100,200,500,1000] as $opt): ?>
          <option value="<?= $opt ?>" <?= $limit===$opt?'selected':'' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>

      <button class="btn">Terapkan</button>
      <a class="btn outline" href="?r=master.margin.index">Reset</a>
    </form>
  </div>
  <?php $toolbar = ob_get_clean();

  // only superadmin has this module, tapi tetap kondisikan tombol delete
  $actions = [
    'Edit'  => fn($r)=>'?r=master.margin.edit&id='.$r['idmargin_penjualan'],
  ];
  if (function_exists('is_superadmin') ? is_superadmin() : (($_SESSION['role'] ?? '')==='superadmin')) {
    $actions['Hapus'] = fn($r)=>'?r=master.margin.delete&id='.$r['idmargin_penjualan'];
  }

  render('crud/list.php', [
    'title'=>'Master Margin Penjualan',
    'toolbar'=>$toolbar,
    'columns'=>['ID','Persen','Status','Created','User'],
    'fields' =>['idmargin_penjualan','persen','status','created_at','username'],
    'rows'=>$rows,
    'createUrl'=>'?r=master.margin.create',
    'actions'=>$actions
  ]);
});

// ===================== CREATE =====================
$router->get('master.margin.create', function(){
  Auth::requireRole(['superadmin']);
  render('crud/form.php', [
    'title'=>'Tambah Margin',
    'action'=>'?r=master.margin.store',
    'back'=>'?r=master.margin.index',
    'fields'=>[
      ['name'=>'persen','label'=>'Persen Margin (%)','type'=>'number','required'=>true],
      ['name'=>'status','label'=>'Status (1=aktif, 0=nonaktif)','type'=>'number','required'=>true],
    ],
    'values'=>['status'=>1]
  ]);
});

// ===================== STORE =====================
$router->post('master.margin.store', function(){
  Auth::requireRole(['superadmin']);
  $uid = (int)($_SESSION['uid'] ?? 1);
  Database::conn()->prepare("INSERT INTO margin_penjualan(persen,status,iduser) VALUES(?,?,?)")
  ->execute([$_POST['persen'], $_POST['status'] !== '' ? (int)$_POST['status'] : 1, $uid]);
  redirect('master.margin.index');
});

// ===================== EDIT =====================
$router->get('master.margin.edit', function(){
  Auth::requireRole(['superadmin']);
  $id=(int)($_GET['id']??0);
  $st=Database::conn()->prepare("SELECT * FROM margin_penjualan WHERE idmargin_penjualan=?");
  $st->execute([$id]); $row=$st->fetch();

  render('crud/form.php', [
    'title'=>'Edit Margin #'.$id,
    'action'=>'?r=master.margin.update&id='.$id,
    'back'=>'?r=master.margin.index',
    'fields'=>[
      ['name'=>'persen','label'=>'Persen Margin (%)','type'=>'number','required'=>true],
      ['name'=>'status','label'=>'Status (1=aktif, 0=nonaktif)','type'=>'number','required'=>true],
    ],
    'values'=>$row
  ]);
});

// ===================== UPDATE =====================
$router->post('master.margin.update', function(){
  Auth::requireRole(['superadmin']);
  $id=(int)($_GET['id']??0);
  Database::conn()->prepare("UPDATE margin_penjualan SET persen=?, status=? WHERE idmargin_penjualan=?")
  ->execute([$_POST['persen'], $_POST['status'] !== '' ? (int)$_POST['status'] : 1, $id]);
  redirect('master.margin.index');
});

// ===================== DELETE =====================
$router->get('master.margin.delete', function(){
  Auth::requireRole(['superadmin']);
  $id=(int)($_GET['id']??0);
  Database::conn()->prepare("DELETE FROM margin_penjualan WHERE idmargin_penjualan=?")->execute([$id]);
  redirect('master.margin.index');
});
