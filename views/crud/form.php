<?php $title = $title ?? 'Form'; $values = $values ?? []; ?>
<h2 style="margin:6px 0 12px"><?= e($title) ?></h2>
<form class="form" method="post" action="<?= e($action) ?>">
<?php foreach ($fields as $f):
$type = $f['type'] ?? 'text';
$name = $f['name']; $label = $f['label'] ?? $name;
$val = $values[$name] ?? '';
$req = !empty($f['required']) ? 'required' : '';
?>
<div class="row">
    <label><?= e($label) ?></label>
    <?php if ($type==='select'): ?>
    <select name="<?= e($name) ?>" <?= $req ?>>
        <?php foreach (($f['options'] ?? []) as $k=>$v): ?>
        <option value="<?= e($k) ?>" <?= (string)$k===(string)$val?'selected':'' ?>><?= e($v) ?></option>
        <?php endforeach; ?>
    </select>
    <?php elseif ($type==='number'): ?>
    <input type="number" name="<?= e($name) ?>" value="<?= e($val) ?>" <?= $req ?>>
    <?php else: ?>
    <input type="text" name="<?= e($name) ?>" value="<?= e($val) ?>" <?= $req ?>>
    <?php endif; ?>
</div>
<?php endforeach; ?>

<div style="margin-top:12px; display:flex; gap:10px">
<button class="btn primary" type="submit">Simpan</button>
<?php if (!empty($back)): ?><a class="btn ghost" href="<?= e($back) ?>">Kembali</a><?php endif; ?>
</div>
</form>
