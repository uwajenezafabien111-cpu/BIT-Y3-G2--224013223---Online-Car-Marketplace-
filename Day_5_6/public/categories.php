<?php
declare(strict_types=1);
require __DIR__ . '/../includes/queries.php';

$rows  = projects_per_category();
$title = 'Categories';
require __DIR__ . '/../includes/header.php';
?>

<h1>Categories</h1>
<p>Project counts per category — <code>LEFT JOIN</code> + <code>GROUP BY</code>.</p>

<table>
  <tr><th>Category</th><th>Projects</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['category_name']) ?></td>
      <td><?= (int)$r['project_count'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>