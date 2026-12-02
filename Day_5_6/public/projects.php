<?php
declare(strict_types=1);
require __DIR__ . '/../includes/queries.php';

$search   = trim((string)($_GET['q'] ?? ''));
$status   = (string)($_GET['status'] ?? '');
$projects = filtered_projects($search, $status);

$title = 'Projects';
require __DIR__ . '/../includes/header.php';
?>

<h1>Projects</h1>

<form method="get">
  <input type="search" name="q" placeholder="Search title, description or student…"
         value="<?= htmlspecialchars($search) ?>">
  <select name="status">
    <option value="">All statuses</option>
    <?php foreach (['pending','active','completed'] as $s): ?>
      <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
    <?php endforeach; ?>
  </select>
  <button>Filter</button>
  <a href="/projects.php" style="align-self:center;color:#1e3a8a;">Reset</a>
</form>

<p><strong><?= count($projects) ?></strong> project(s) found.</p>

<table>
  <tr>
    <th>Title</th><th>Student</th><th>Supervisor</th><th>Category</th><th>Status</th>
  </tr>
  <?php foreach ($projects as $p): ?>
    <tr>
      <td><?= htmlspecialchars($p['title']) ?></td>
      <td>
        <?= htmlspecialchars($p['student_first'] . ' ' . $p['student_last']) ?><br>
        <small><?= htmlspecialchars($p['registration_number']) ?></small>
      </td>
      <td><?= htmlspecialchars($p['supervisor_first'] . ' ' . $p['supervisor_last']) ?></td>
      <td><?= htmlspecialchars($p['category_name']) ?></td>
      <td><span class="badge <?= htmlspecialchars($p['status']) ?>"><?= htmlspecialchars($p['status']) ?></span></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>