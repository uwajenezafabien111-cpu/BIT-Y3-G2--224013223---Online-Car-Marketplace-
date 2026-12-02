<?php
declare(strict_types=1);
require __DIR__ . '/../includes/queries.php';

$counts = table_counts();
$title  = 'DB Test';
require __DIR__ . '/../includes/header.php';
?>

<h1>Database connection test</h1>
<p class="ok">Database connection successful.</p>

<table>
  <tr><th>Table</th><th>Rows</th></tr>
  <?php foreach ($counts as $t => $n): ?>
    <tr><td><?= htmlspecialchars($t) ?></td><td><?= $n ?></td></tr>
  <?php endforeach; ?>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>