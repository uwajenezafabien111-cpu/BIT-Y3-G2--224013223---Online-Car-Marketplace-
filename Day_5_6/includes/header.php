<?php
$current = basename($_SERVER['SCRIPT_NAME']);
function nav_item(string $path, string $label, string $current): string {
    $active = ($current === basename($path)) ? ' class="active"' : '';
    return '<a href="' . $path . '"' . $active . '>' . $label . '</a>';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title ?? 'SPMS') ?></title>
  <style>
    body       { font-family: system-ui, sans-serif; max-width: 960px; margin: 30px auto; padding: 0 20px; color: #1f2937; }
    nav        { display: flex; flex-wrap: wrap; gap: 6px; background: #1e3a8a; padding: 10px 16px; border-radius: 8px; }
    nav a      { color: #cbd5e1; text-decoration: none; padding: 6px 12px; border-radius: 6px; font-size: .9rem; }
    nav a:hover, nav a.active { background: #1e40af; color: #fff; }
    h1         { margin-top: 28px; }
    table      { width: 100%; border-collapse: collapse; margin-top: 18px; }
    th, td     { border-bottom: 1px solid #e5e7eb; padding: 8px 10px; text-align: left; }
    th         { background: #1e3a8a; color: #fff; }
    .badge     { display: inline-block; padding: 2px 8px; border-radius: 6px; font-size: .78rem; color: #fff; }
    .pending   { background: #f59e0b; } .active { background: #10b981; } .completed { background: #3b82f6; }
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin: 20px 0; }
    .stat      { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px; text-align: center; }
    .stat-num  { font-size: 2rem; font-weight: 800; }
    .card      { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px; margin-bottom: 14px; }
    .card a    { color: #1e3a8a; font-weight: 600; text-decoration: none; }
    .card a:hover { text-decoration: underline; }
    .ok        { background: #ecfdf5; border: 1px solid #a7f3d0; padding: 10px 14px; border-radius: 8px; }
    .danger    { background: #fee2e2; border: 1px solid #fecaca; padding: 10px 14px; border-radius: 8px; }
    form       { display: flex; gap: 8px; flex-wrap: wrap; margin: 16px 0; }
    input, select, button { padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: .95rem; }
    button     { background: #1e3a8a; color: #fff; cursor: pointer; border: none; }
  </style>
</head>
<body>
  <nav>
    <?= nav_item('../public/index.php',          'Home',          $current) ?>
    <?= nav_item('../public/db-test.php',        'DB test',       $current) ?>
    <?= nav_item('../public/projects.php',       'Projects',      $current) ?>
    <?= nav_item('../public/students.php',       'Students',      $current) ?>
    <?= nav_item('../public/supervisors.php',    'Supervisors',   $current) ?>
    <?= nav_item('../public/categories.php',     'Categories',    $current) ?>
    <?= nav_item('../public/injection-demo.php', 'Injection demo',$current) ?>
     <?= nav_item('../public/test.php',          'test',          $current) ?>
  </nav>
  <main>