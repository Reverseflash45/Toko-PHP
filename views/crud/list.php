<?php
// Expect: $columns, $fields, $rows
// Optional: $createUrl, $actions, $stats (array label=>angka), $toolbar (HTML string)
?>

<?php if (!empty($stats)): ?>
<div class="stats">
<?php foreach($stats as $label=>$val): ?>
    <div class="stat">
    <h4><?= e($label) ?></h4>
    <p><?= e($val) ?></p>
    </div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (!empty($createUrl)): ?>
<div style="margin-bottom:10px"><a class="btn" href="<?= e($createUrl) ?>">Tambah</a></div>
<?php endif; ?>

<?php if (!empty($columns)): ?>
<div class="table-wrap">
<table>
    <thead><tr><?php foreach($columns as $c) echo "<th>".e($c)."</th>"; if(!empty($actions)) echo "<th>Aksi</th>"; ?></tr></thead>
    <tbody>
    <?php foreach($rows as $r): ?>
    <tr>
        <?php foreach($fields as $f): ?><td><?= e($r[$f] ?? '') ?></td><?php endforeach; ?>
        <?php if(!empty($actions)): ?>
        <td>
            <?php foreach($actions as $label=>$urlFn): ?>
            <a class="btn outline" href="<?= e($urlFn($r)) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php else: ?>
<p style="color:var(--muted)">Tidak ada data.</p>
<?php endif; ?>
