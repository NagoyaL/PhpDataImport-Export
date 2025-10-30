<?php

declare(strict_types=1);

function getDb(): SQLite3 {
	static $db = null;
	if ($db instanceof SQLite3) {
		return $db;
	}
	$dbPath = __DIR__ . DIRECTORY_SEPARATOR . 'data.sqlite';
	$db = new SQLite3($dbPath);
	$db->exec('PRAGMA journal_mode = WAL');
	$db->exec('CREATE TABLE IF NOT EXISTS records (
		id INTEGER PRIMARY KEY AUTOINCREMENT,
		data TEXT NOT NULL
	)');
	return $db;
}

function insertRecord(array $assoc): void {
	$db = getDb();
	$stmt = $db->prepare('INSERT INTO records (data) VALUES (:data)');
	$stmt->bindValue(':data', json_encode($assoc, JSON_UNESCAPED_UNICODE));
	$stmt->execute();
}

function clearRecords(): void {
	$db = getDb();
	$db->exec('DELETE FROM records');
}

function fetchAllRecords(): array {
	$db = getDb();
	$res = $db->query('SELECT id, data FROM records ORDER BY id ASC');
	$rows = [];
	while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
		$decoded = json_decode($row['data'], true);
		if (!is_array($decoded)) {
			$decoded = [];
		}
		$rows[] = ['id' => (int)$row['id'], 'data' => $decoded];
	}
	return $rows;
}

function getHeaderOrder(): array {
	$path = __DIR__ . DIRECTORY_SEPARATOR . 'headers.json';
	if (!is_file($path)) {
		return [];
	}
	$json = file_get_contents($path);
	$decoded = json_decode((string)$json, true);
	return is_array($decoded) ? array_values(array_filter($decoded, fn($v) => is_string($v) && $v !== '')) : [];
}

function setHeaderOrder(array $orderedLabels): void {
	$path = __DIR__ . DIRECTORY_SEPARATOR . 'headers.json';
	file_put_contents($path, json_encode(array_values($orderedLabels), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}


