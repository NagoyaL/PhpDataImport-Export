<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

// Composer autoload (PhpSpreadsheet)
$autoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoload)) {
	$e = rawurlencode('Dependencies not installed. Run: composer install');
	header('Location: index.php?e=' . $e);
	exit;
}
require_once $autoload;

use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_FILES['file']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
	$e = rawurlencode('No file uploaded');
	header('Location: index.php?e=' . $e);
	exit;
}

$tmp = $_FILES['file']['tmp_name'];
$name = (string)($_FILES['file']['name'] ?? 'upload');

try {
	$spreadsheet = IOFactory::load($tmp);
	$sheet = $spreadsheet->getActiveSheet();
	$rows = $sheet->toArray(null, true, true, true);

	if (!$rows || count($rows) < 2) {
		throw new RuntimeException('Expected at least header row and one data row');
	}

    // First row is headers (preserve order)
    $headers = [];
	$firstRow = array_shift($rows);
    foreach ($firstRow as $col => $val) {
		$label = trim((string)$val);
		if ($label === '') {
			$label = 'Column_' . $col;
		}
        $headers[$col] = $label;
	}

    // Persist header order for UI/export
    setHeaderOrder(array_values($headers));

	$inserted = 0;
	foreach ($rows as $row) {
		$assoc = [];
		$hasValue = false;
		foreach ($headers as $col => $label) {
			$value = $row[$col] ?? null;
			if ($value !== null && $value !== '') {
				$hasValue = true;
			}
			$assoc[$label] = $value;
		}
		if ($hasValue) {
			insertRecord($assoc);
			$inserted++;
		}
	}

	$m = rawurlencode('Imported ' . $inserted . ' rows from ' . $name);
	header('Location: index.php?m=' . $m);
	exit;
} catch (Throwable $ex) {
	$e = rawurlencode('Import failed: ' . $ex->getMessage());
	header('Location: index.php?e=' . $e);
	exit;
}


