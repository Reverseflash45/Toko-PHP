<?php
// modules/masters/user.php
$router->get('master.user.index', function(){
Auth::requireRole(['superadmin']);
$rows = Database::conn()->query("
SELECT u.iduser, u.username, r.nama_role
FROM user u JOIN role r ON r.idrole=u.idrole
ORDER BY u.iduser DESC")->fetchAll();
render('crud/list.php', [
'title'=>'Master User',
'columns'=>['ID','Username','Role'],
'fields'=>['iduser','username','nama_role'],
'rows'=>$rows,
'createUrl'=>'?r=master.user.create',
'actions'=>[
    'Edit'=>fn($r)=>'?r=master.user.edit&id='.$r['iduser'],
    'Hapus'=>fn($r)=>'?r=master.user.delete&id='.$r['iduser'],
]
]);
});
$router->get('master.user.create', function(){
Auth::requireRole(['superadmin']);
$roles = Database::conn()->query("SELECT idrole, nama_role FROM role")->fetchAll();
$opts = array_column($roles,'nama_role','idrole');
render('crud/form.php', [
'title'=>'Tambah User',
'action'=>'?r=master.user.store',
'back'=>'?r=master.user.index',
'fields'=>[
    ['name'=>'username','label'=>'Username','required'=>true],
    ['name'=>'password','label'=>'Password (plaintext untuk demo)','required'=>true],
    ['name'=>'idrole','label'=>'Role','type'=>'select','options'=>$opts,'required'=>true],
],
'values'=>[]
]);
});
$router->post('master.user.store', function(){
Auth::requireRole(['superadmin']);
Database::conn()->prepare("INSERT INTO user(username,password,idrole) VALUES(?,?,?)")
->execute([$_POST['username'], $_POST['password'], $_POST['idrole']]);
redirect('master.user.index');
});
$router->get('master.user.edit', function(){
Auth::requireRole(['superadmin']);
$id=(int)($_GET['id']??0);
$db = Database::conn();
$st=$db->prepare("SELECT * FROM user WHERE iduser=?"); $st->execute([$id]); $row=$st->fetch();
$roles=$db->query("SELECT idrole, nama_role FROM role")->fetchAll();
$opts=array_column($roles,'nama_role','idrole');
render('crud/form.php', [
'title'=>'Edit User #'.$id,
'action'=>'?r=master.user.update&id='.$id,
'back'=>'?r=master.user.index',
'fields'=>[
    ['name'=>'username','label'=>'Username','required'=>true],
    ['name'=>'password','label'=>'Password (plaintext untuk demo)'],
    ['name'=>'idrole','label'=>'Role','type'=>'select','options'=>$opts,'required'=>true],
],
'values'=>$row
]);
});
$router->post('master.user.update', function(){
Auth::requireRole(['superadmin']);
$id=(int)($_GET['id']??0);
$db=Database::conn();
if(isset($_POST['password']) && $_POST['password']!==''){
$db->prepare("UPDATE user SET username=?, password=?, idrole=? WHERE iduser=?")
    ->execute([$_POST['username'], $_POST['password'], $_POST['idrole'], $id]);
} else {
$db->prepare("UPDATE user SET username=?, idrole=? WHERE iduser=?")
    ->execute([$_POST['username'], $_POST['idrole'], $id]);
}
redirect('master.user.index');
});
$router->get('master.user.delete', function(){
Auth::requireRole(['superadmin']);
$id=(int)($_GET['id']??0);
Database::conn()->prepare("DELETE FROM user WHERE iduser=?")->execute([$id]);
redirect('master.user.index');
});
