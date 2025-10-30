<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$autoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoload)) {
	header('HTTP/1.1 500 Missing dependencies');
	echo 'Dependencies not installed. Run: composer install';
	exit;
}
require_once $autoload;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$rows = fetchAllRecords();

// Collect headers using saved order first, then any new fields
$headers = getHeaderOrder();
$all = [];
foreach ($rows as $r) { $all = array_unique(array_merge($all, array_keys($r['data']))); }
$remaining = array_values(array_diff($all, $headers));
$headers = array_merge($headers, $remaining);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header row
$colIndex = 1;
foreach ($headers as $h) {
	$sheet->setCellValueByColumnAndRow($colIndex, 1, (string)$h);
	$colIndex++;
}

// Data rows
$rowIndex = 2;
foreach ($rows as $r) {
	$colIndex = 1;
	foreach ($headers as $h) {
		$val = $r['data'][$h] ?? '';
		$sheet->setCellValueByColumnAndRow($colIndex, $rowIndex, $val);
		$colIndex++;
	}
	$rowIndex++;
}

// Autosize columns
$highestColumn = $sheet->getHighestColumn();
foreach (range('A', $highestColumn) as $columnID) {
	$sheet->getColumnDimension($columnID)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="export.xlsx"');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;


