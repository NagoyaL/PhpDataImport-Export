<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

clearRecords();

$m = rawurlencode('All data cleared');
header('Location: index.php?m=' . $m);
exit;


