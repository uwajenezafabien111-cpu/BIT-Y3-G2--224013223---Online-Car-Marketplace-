<?php
declare(strict_types=1);
require __DIR__ . '/../includes/queries.php';

$rows  = projects_per_supervisor();
$title = 'Supervisors';
require __DIR__ . '/../includes/header.php';
?>

<h1>Supervisors</h1>
<p>Project counts per supervisor — <code>LEFT JOIN</code> + <code>GROUP BY</code>.</p>

<table>
  <tr><th>Name</th><th>Department</th><th>Email</th><th>Projects</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
      <td><?= htmlspecialchars($r['department'] ?? '—') ?></td>
      <td><?= htmlspecialchars($r['email']) ?></td>
      <td><?= (int)$r['project_count'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>