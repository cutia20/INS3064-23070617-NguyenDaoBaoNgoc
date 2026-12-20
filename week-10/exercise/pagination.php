<?php
// Exercise 2: Pagination (10 records per page)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 10

$host   = '127.0.0.1';
$dbname = 'ins3064_week10';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Please run ex1_product_crud.php first to create and seed the database. Error: ' . htmlspecialchars($e->getMessage()));
}

$perPage     = 10;
$totalRows   = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalPages  = max(1, (int)ceil($totalRows / $perPage));
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, min($currentPage, $totalPages));
$offset      = ($currentPage - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM products ORDER BY id ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagination - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            padding: 32px 16px;
        }
        .card {
            max-width: 820px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }
        h1 { font-size: 24px; color: #1e3a8a; margin-bottom: 4px; }
        .subtitle { font-size: 13px; color: #64748b; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 18px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; color: #334155; font-weight: 600; }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .page-link {
            padding: 8px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            text-decoration: none;
            color: #1e293b;
            font-size: 14px;
            font-weight: 500;
            background: #fff;
        }
        .page-link:hover { background: #eff6ff; border-color: #93c5fd; }
        .page-link.active {
            background: #1e3a8a;
            color: #fff;
            border-color: #1e3a8a;
        }
        .page-link.disabled {
            color: #94a3b8;
            background: #f1f5f9;
            pointer-events: none;
        }
        .meta { text-align: center; font-size: 13px; color: #64748b; margin-top: 12px; }
        footer { text-align: center; font-size: 12px; color: #64748b; margin-top: 16px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Product Pagination</h1>
    <p class="subtitle">INS3064 &bull; Session 10 &bull; Exercise 2 (10 records per page)</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['category']) ?></td>
                    <td>$<?= number_format((float)$p['price'], 2) ?></td>
                    <td><?= (int)$p['stock'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <nav class="pagination" aria-label="Pagination">
        <a class="page-link <?= $currentPage <= 1 ? 'disabled' : '' ?>"
           href="?page=<?= $currentPage - 1 ?>">&laquo; Previous</a>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="page-link <?= $i === $currentPage ? 'active' : '' ?>"
               href="?page=<?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>

        <a class="page-link <?= $currentPage >= $totalPages ? 'disabled' : '' ?>"
           href="?page=<?= $currentPage + 1 ?>">Next &raquo;</a>
    </nav>

    <div class="meta">
        Page <strong><?= $currentPage ?></strong> of <strong><?= $totalPages ?></strong>
        &bull; Total records: <strong><?= $totalRows ?></strong>
    </div>

    <footer>INS3064 &bull; Exercise 2 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
</div>
</body>
</html>
