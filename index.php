<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$rows = fetchAllRecords();
$allKeys = [];
foreach ($rows as $r) {
	$allKeys = array_unique(array_merge($allKeys, array_keys($r['data'])));
}
// Use saved header order if present, append any new fields at the end
$savedOrder = getHeaderOrder();
$remaining = array_values(array_diff($allKeys, $savedOrder));
$allKeys = array_merge($savedOrder, $remaining);

$message = isset($_GET['m']) ? (string)$_GET['m'] : '';
$error = isset($_GET['e']) ? (string)$_GET['e'] : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Import/Export (Excel)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table thead th { position: sticky; top: 0; background: #fff; z-index: 1; }
        .table td, .table th { white-space: nowrap; }
    </style>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Data Import/Export (Excel)</h1>
        <div>
            <a class="btn btn-outline-secondary me-2" href="export.php">Export Excel</a>
            <form class="d-inline" action="reset.php" method="post" onsubmit="return confirm('Clear all data?');">
                <button type="submit" class="btn btn-outline-danger">Clear Data</button>
            </form>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success" role="alert"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h5">Import Excel</h2>
            <p class="text-muted mb-2">Upload an Excel file (.xlsx or .xls). First row should be headers.</p>
            <form action="import.php" method="post" enctype="multipart/form-data" class="row gy-2 align-items-center">
                <div class="col-sm-6">
                    <input class="form-control" type="file" name="file" accept=".xlsx,.xls" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Records</h2>
                <span class="badge bg-secondary"><?php echo count($rows); ?> rows</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle">
                    <thead>
                    <tr>
                        <th scope="col">#</th>
                        <?php foreach ($allKeys as $k): ?>
                            <th scope="col"><?php echo htmlspecialchars((string)$k); ?></th>
                        <?php endforeach; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$rows): ?>
                        <tr><td colspan="<?php echo count($allKeys)+1; ?>" class="text-muted">No data yet. Import an Excel file to get started.</td></tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td><?php echo (int)$r['id']; ?></td>
                                <?php foreach ($allKeys as $k): ?>
                                    <td><?php echo htmlspecialchars((string)($r['data'][$k] ?? '')); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted mt-4">
        <small>Built with PHP, SQLite, and PhpSpreadsheet.</small>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


