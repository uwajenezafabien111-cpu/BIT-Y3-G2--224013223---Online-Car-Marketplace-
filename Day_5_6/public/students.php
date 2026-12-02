<?php
declare(strict_types=1);
require __DIR__ . '/../includes/queries.php';

$students = students_with_project_counts();
$title    = 'Students';
require __DIR__ . '/../includes/header.php';
?>

<h1>Students</h1>
<p>Every student appears — even those with <strong>zero</strong> projects. That is <code>LEFT JOIN</code>.</p>

<table>
  <tr><th>Reg. Number</th><th>Name</th><th>Email</th><th>Projects</th></tr>
  <?php foreach ($students as $s): ?>
    <tr>
      <td><?= htmlspecialchars($s['registration_number']) ?></td>
      <td><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
      <td><?= htmlspecialchars($s['email']) ?></td>
      <td><?= (int)$s['project_count'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>