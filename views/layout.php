<?php
// pastikan variabel minimal
$isAuth = is_logged_in();
$role   = current_role();
$title  = $title ?? 'App';
$toolbar = $toolbar ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?= e($title) ?></title>
  <style>
    :root{
      --bg:#0b0d10; --bg2:#12161b; --card:#171c22; --muted:#8da2b5;
      --text:#e6edf3; --primary:#5ac2ff; --accent:#7ee787; --danger:#ff6b6b;
      --line:#243040;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0;background:var(--bg);color:var(--text);font:14px/1.5 Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial}
    a{color:inherit;text-decoration:none}
    .app{display:grid;grid-template-columns:240px 1fr;min-height:100vh}
    .topbar{
      position:sticky; top:0; z-index:5;
      display:flex; align-items:center; gap:12px;
      padding:10px 14px; background:var(--bg2); border-bottom:1px solid var(--line);
    }
    .badge{background:var(--card); border:1px solid var(--line); padding:6px 10px; border-radius:10px; color:var(--muted)}
    .btn{
      display:inline-flex; align-items:center; gap:6px;
      padding:8px 12px; border-radius:10px; background:var(--primary);
      color:#001018; font-weight:600; border:0; cursor:pointer;
    }
    .btn.outline{background:transparent;color:var(--text);border:1px solid var(--line)}
    .sidebar{
      background:var(--bg2); border-right:1px solid var(--line); padding:14px; position:sticky; top:0; height:100vh; overflow:auto;
    }
    .brand{display:flex; align-items:center; gap:10px; margin-bottom:12px; font-weight:700}
    .brand b{color:var(--primary)}
    .group-title{margin:16px 8px 8px; color:var(--muted); font-weight:700; text-transform:uppercase; font-size:11px}
    nav .side-link{
      display:flex; align-items:center; gap:10px; padding:8px 10px; border-radius:10px; border:1px solid transparent;
      color:var(--text);
    }
    nav .side-link:hover{background:var(--card); border-color:var(--line)}
    .main{display:flex; flex-direction:column; min-width:0}
    .container{padding:16px}
    .card{
      background:var(--card); border:1px solid var(--line); border-radius:14px; overflow:hidden;
    }
    .card .header{display:flex; align-items:center; justify-content:space-between; padding:14px; border-bottom:1px solid var(--line)}
    .card .header h1{margin:0; font-size:18px}
    .toolbar{padding:12px; border-bottom:1px solid var(--line); display:flex; flex-wrap:wrap; gap:10px; align-items:center}
    .toolbar input[type="text"], .toolbar input[type="date"], .toolbar select{
      background:#0d1117; color:var(--text); border:1px solid var(--line); border-radius:8px; padding:8px 10px;
    }
    .tablewrap{padding:12px; overflow:auto}
    table{width:100%; border-collapse:collapse}
    th,td{padding:10px 12px; border-bottom:1px solid var(--line); text-align:left; white-space:nowrap}
    th{color:var(--muted); font-weight:700; background:#0f1318}
    tr:hover td{background:#0e1217}
    .actions a{margin-right:8px; color:var(--primary)}
    /* collapse */
    .collapsed .sidebar{width:68px}
    .collapsed .hideable{display:none}
    .topbar button#toggleSidebar{background:transparent;border:1px solid var(--line);color:var(--text);border-radius:10px;padding:8px 10px;cursor:pointer}
    /* login page minimal */
    .authwrap{max-width:380px;margin:80px auto;padding:20px}
    .authwrap h2{margin-top:0}
    .muted{color:var(--muted)}
  </style>
</head>
<body>
  <div class="app" id="app">
    <?php if ($isAuth): ?>
      <!-- SIDEBAR -->
      <aside class="sidebar">
        <div class="brand">🛒 <b>Warung</b>Madura</div>

        <?php
          $menu = [
            'Dashboard' => [
              ['label'=>'Dashboard','icon'=>'🏠','route'=>'home','roles'=>['admin','superadmin']],
            ],
            'Masters' => [
              ['label'=>'Barang','icon'=>'📦','route'=>'master.barang.index','roles'=>['admin','superadmin']],
              ['label'=>'Satuan','icon'=>'📏','route'=>'master.satuan.index','roles'=>['admin','superadmin']],
              ['label'=>'Vendor','icon'=>'🏢','route'=>'master.vendor.index','roles'=>['admin','superadmin']],
              ['label'=>'Margin','icon'=>'💹','route'=>'master.margin.index','roles'=>['superadmin']],
              ['label'=>'User','icon'=>'👤','route'=>'master.user.index','roles'=>['superadmin']],
              ['label'=>'Role','icon'=>'🛡️','route'=>'master.role.index','roles'=>['superadmin']],
            ],
            'Transaksi' => [
              ['label'=>'Pengadaan','icon'=>'🧾','route'=>'trx.pengadaan.index','roles'=>['admin','superadmin']],
              ['label'=>'Penerimaan','icon'=>'📦','route'=>'trx.penerimaan.index','roles'=>['admin','superadmin']],
              ['label'=>'Penjualan','icon'=>'💸','route'=>'trx.penjualan.index','roles'=>['admin','superadmin']],
              ['label'=>'Kartu Stok','icon'=>'📊','route'=>'laporan.kartu_stok','roles'=>['admin','superadmin']],
            ],
            'Laporan' => [
              ['label'=>'Views','icon'=>'🗂️','route'=>'laporan.views','roles'=>['admin','superadmin']],
            ],
          ];

          echo '<nav>';
          foreach ($menu as $section => $items) {
            $allowed = array_values(array_filter($items, fn($it)=> in_array(current_role(), $it['roles'], true)));
            if (!$allowed) continue;

            echo '<div class="group-title hideable">'.e($section).'</div>';
            foreach ($allowed as $it) {
              echo '<a class="side-link" href="?r='.e($it['route']).'">'.$it['icon'].' <span class="hideable">'.e($it['label']).'</span></a>';
            }
          }
          echo '</nav>';
        ?>
      </aside>

      <div class="main">
        <div class="topbar">
          <button id="toggleSidebar">☰</button>
          <div style="margin-left:auto;display:flex;gap:10px;align-items:center">
            <span class="badge"><?= e($role) ?></span>
            <a class="btn outline" href="?r=logout">Logout</a>
          </div>
        </div>

        <div class="container">
          <div class="card">
            <div class="header">
              <h1><?= e($title) ?></h1>
            </div>

            <?php if (!empty($toolbar)) echo $toolbar; ?>

            <div class="tablewrap">
              <?php if (isset($viewFile) && is_file($viewFile)) include $viewFile; else echo "<p class='muted'>View tidak ditemukan.</p>"; ?>
            </div>
          </div>
        </div>
      </div>

    <?php else: ?>
      <div class="authwrap card">
        <?php if (isset($viewFile) && is_file($viewFile)) include $viewFile; ?>
      </div>
    <?php endif; ?>
  </div>

  <script>
    document.getElementById('toggleSidebar')
      ?.addEventListener('click',()=> document.getElementById('app').classList.toggle('collapsed'));
  </script>
</body>
</html>
