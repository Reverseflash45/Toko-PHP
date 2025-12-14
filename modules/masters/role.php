<?php
// modules/masters/role.php
$router->get('master.role.index', function(){
Auth::requireRole(['superadmin']);
$rows = Database::conn()->query("SELECT * FROM role ORDER BY idrole DESC")->fetchAll();
render('crud/list.php', [
'title'=>'Master Role',
'columns'=>['ID','Nama Role'],
'fields'=>['idrole','nama_role'],
'rows'=>$rows,
'createUrl'=>'?r=master.role.create',
'actions'=>[
    'Edit'=>fn($r)=>'?r=master.role.edit&id='.$r['idrole'],
    'Hapus'=>fn($r)=>'?r=master.role.delete&id='.$r['idrole'],
]
]);
});
$router->get('master.role.create', function(){
Auth::requireRole(['superadmin']);
render('crud/form.php', [
'title'=>'Tambah Role',
'action'=>'?r=master.role.store',
'back'=>'?r=master.role.index',
'fields'=>[
    ['name'=>'nama_role','label'=>'Nama Role','required'=>true],
],
'values'=>[]
]);
});
$router->post('master.role.store', function(){
Auth::requireRole(['superadmin']);
Database::conn()->prepare("INSERT INTO role(nama_role) VALUES(?)")->execute([$_POST['nama_role']]);
redirect('master.role.index');
});
$router->get('master.role.edit', function(){
Auth::requireRole(['superadmin']);
$id=(int)($_GET['id']??0);
$st=Database::conn()->prepare("SELECT * FROM role WHERE idrole=?"); $st->execute([$id]); $row=$st->fetch();
render('crud/form.php', [
'title'=>'Edit Role #'.$id,
'action'=>'?r=master.role.update&id='.$id,
'back'=>'?r=master.role.index',
'fields'=>[
    ['name'=>'nama_role','label'=>'Nama Role','required'=>true],
],
'values'=>$row
]);
});
$router->post('master.role.update', function(){
Auth::requireRole(['superadmin']);
$id=(int)($_GET['id']??0);
Database::conn()->prepare("UPDATE role SET nama_role=? WHERE idrole=?")->execute([$_POST['nama_role'], $id]);
redirect('master.role.index');
});
$router->get('master.role.delete', function(){
Auth::requireRole(['superadmin']);
$id=(int)($_GET['id']??0);
Database::conn()->prepare("DELETE FROM role WHERE idrole=?")->execute([$id]);
redirect('master.role.index');
});
