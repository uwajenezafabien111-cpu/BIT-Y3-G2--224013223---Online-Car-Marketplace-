<?php
declare(strict_types=1);
require __DIR__ . '/../config/database.php';

$input = $_GET['title'] ?? '';
$title = 'SQL Injection Demo';
require __DIR__ . '/../includes/header.php';
?>

<h1>SQL Injection Demo</h1>
<p>Type <code>' OR '1'='1</code> and press Run. The vulnerable query returns everything; the prepared one returns nothing.</p>

<form method="get">
  <input name="title" value="<?= htmlspecialchars($input) ?>" placeholder="Try: ' OR '1'='1" style="min-width:300px;">
  <button>Run both queries</button>
</form>

<?php if ($input !== ''): ?>

  <h2 style="margin-top:30px; color:#b91c1c;">❌ Vulnerable (string concatenation)</h2>
  <pre style="background:#fee2e2; padding:10px; border-radius:8px; overflow-x:auto;"><?=
    htmlspecialchars("SELECT title FROM projects WHERE title = '{$input}'")
  ?></pre>

  <?php
  try {
      $vuln = db()->query("SELECT title FROM projects WHERE title = '{$input}'")->fetchAll();
      if (!$vuln) {
          echo '<p class="ok">No rows returned.</p>';
      } else {
          echo '<p class="danger"><strong>Returned ' . count($vuln) . ' row(s).</strong> The whole table leaked.</p><ul>';
          foreach ($vuln as $row) echo '<li>' . htmlspecialchars($row['title']) . '</li>';
          echo '</ul>';
      }
  } catch (Throwable $e) {
      echo '<p class="danger">Query failed: ' . htmlspecialchars($e->getMessage()) . '</p>';
  }
  ?>

  <h2 style="margin-top:30px; color:#047857;">✅ Prepared statement</h2>
  <pre style="background:#ecfdf5; padding:10px; border-radius:8px;">SELECT title FROM projects WHERE title = :title</pre>

  <?php
  $stmt = db()->prepare("SELECT title FROM projects WHERE title = :title");
  $stmt->execute(['title' => $input]);
  $safe = $stmt->fetchAll();

  if (!$safe) {
      echo '<p class="ok"><strong>Returned 0 rows.</strong> Input treated as literal string — injection blocked.</p>';
  } else {
      echo '<ul>';
      foreach ($safe as $row) echo '<li>' . htmlspecialchars($row['title']) . '</li>';
      echo '</ul>';
  }
  ?>

<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
<?php


echo "<pre>";
echo "PHP version:    " . PHP_VERSION . "\n";
echo "config loaded:  " . (function_exists('db') ? 'yes' : 'NO') . "\n";
echo "DB connect:     ";
try { db(); echo "OK\n"; } catch (Throwable $e) { echo "FAIL — " . $e->getMessage() . "\n"; }

require __DIR__ . '/../includes/queries.php';
echo "queries loaded: " . (function_exists('project_stats') ? 'yes' : 'NO') . "\n";
echo "stats:          ";
try { print_r(project_stats()); } catch (Throwable $e) { echo "FAIL — " . $e->getMessage() . "\n"; }
echo "</pre>";