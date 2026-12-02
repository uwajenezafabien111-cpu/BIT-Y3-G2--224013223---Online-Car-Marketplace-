<?php
declare(strict_types=1);
require __DIR__ . '/../includes/queries.php';

$stats       = project_stats();
$counts      = table_counts();
$byCategory  = projects_per_category();

$title = 'Home';
require __DIR__ . '/../includes/header.php';
?>

<h1>Student Project Management System</h1>
<p>Day 5 &amp; 6 tutorial — database design and SQL. Every page below is a live SQL query.</p>

<div class="stat-grid">
  <div class="stat"><div class="stat-num"><?= (int)$stats['total']     ?></div>Total projects</div>
  <div class="stat"><div class="stat-num"><?= (int)$stats['active']    ?></div>Active</div>
  <div class="stat"><div class="stat-num"><?= (int)$stats['completed'] ?></div>Completed</div>
  <div class="stat"><div class="stat-num"><?= (int)$stats['pending']   ?></div>Pending</div>
</div>

<h2>Database tables (Day 5)</h2>
<div class="stat-grid">
  <?php foreach ($counts as $table => $n): ?>
    <div class="stat">
      <div class="stat-num"><?= $n ?></div>
      <?= htmlspecialchars($table) ?>
    </div>
  <?php endforeach; ?>
</div>

<h2>Explore the app</h2>

<div class="card">
  <a href="/db-test.php">DB test</a>
  <p>Verify the four tables exist and the connection works. Day 5 checkpoint.</p>
</div>

<div class="card">
  <a href="/projects.php">Projects</a>
  <p>Live list with search + status filter. Teaches <code>INNER JOIN</code> and prepared statements (Day 6).</p>
</div>

<div class="card">
  <a href="/students.php">Students</a>
  <p>Every student with their project count. Emma (no projects) appears with 0 — that is <code>LEFT JOIN</code>.</p>
</div>

<div class="card">
  <a href="/supervisors.php">Supervisors</a>
  <p>Project counts per supervisor. Teaches <code>LEFT JOIN</code> + <code>GROUP BY</code>.</p>
</div>

<div class="card">
  <a href="/categories.php">Categories</a>
  <p>Project counts per category. Same pattern as supervisors, one table lighter.</p>
</div>

<div class="card">
  <a href="/injection-demo.php">SQL injection demo</a>
  <p>Runs the same input against a <em>vulnerable</em> query and a <em>safe</em> one. Shows why prepared statements matter.</p>
</div>

<h2>Projects per category</h2>
<table>
  <tr><th>Category</th><th>Projects</th></tr>
  <?php foreach ($byCategory as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['category_name']) ?></td>
      <td><?= (int)$row['project_count'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>