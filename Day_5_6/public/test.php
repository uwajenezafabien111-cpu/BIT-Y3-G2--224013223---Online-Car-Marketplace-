<?php
declare(strict_types=1);
require __DIR__ . '/../config/database.php';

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