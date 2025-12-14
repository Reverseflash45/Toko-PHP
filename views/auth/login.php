<?php $title='Login'; ?>
<div class="form" style="max-width:420px; margin:auto">
<h2 style="margin:0 0 8px">Masuk</h2>
<p style="margin:0 0 16px; color:#9fb2d0">Gunakan admin/admin atau superadmin/superadmin</p>
<form method="post" action="?r=login.submit">
<div class="row">
    <label>Username</label>
    <input name="username" required autofocus>
</div>
<div class="row">
    <label>Password</label>
    <input name="password" type="password" required>
</div>
<div style="margin-top:12px"><button class="btn primary">Masuk</button></div>
</form>
</div>
