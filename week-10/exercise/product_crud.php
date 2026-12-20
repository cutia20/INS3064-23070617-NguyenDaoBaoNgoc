<?php
// Exercise 1: Product CRUD (PDO + Search + Success Messages)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 10

session_start();

// Database connection & auto-setup
$host   = '127.0.0.1';
$dbname = 'ins3064_week10';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            category VARCHAR(100) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Seed sample rows if empty
    $count = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)");
        $seed = [
            ['ASUS Zenbook 14', 'Laptop', 950.00, 12],
            ['MacBook Air M3', 'Laptop', 1199.00, 7],
            ['Logitech MX Master 3S', 'Accessory', 99.00, 25],
            ['Keychron K2 Keyboard', 'Accessory', 85.00, 18],
            ['Dell 27" 4K Monitor', 'Monitor', 349.00, 5],
            ['iPad Air M2', 'Tablet', 599.00, 9],
            ['Apple Pencil Pro', 'Accessory', 129.00, 15],
            ['Sony WH-1000XM5', 'Audio', 329.00, 10],
            ['Samsung T7 SSD 1TB', 'Storage', 109.00, 20],
            ['USB-C Hub 7-in-1', 'Accessory', 45.00, 30],
            ['Anker 65W Charger', 'Accessory', 39.00, 22],
            ['LG UltraWide 34"', 'Monitor', 499.00, 4],
            ['HP Spectre x360', 'Laptop', 1350.00, 6],
            ['Lenovo ThinkPad X1', 'Laptop', 1420.00, 8],
            ['AirPods Pro 2', 'Audio', 249.00, 14],
            ['Galaxy Tab S9', 'Tablet', 799.00, 7],
            ['Razer DeathAdder V3', 'Accessory', 69.00, 19],
            ['WD My Passport 2TB', 'Storage', 89.00, 16],
            ['Elgato Stream Deck', 'Accessory', 149.00, 11],
            ['Kindle Paperwhite', 'Tablet', 159.00, 13],
            ['Bose QC Ultra', 'Audio', 429.00, 5],
            ['Samsung Odyssey G5', 'Monitor', 299.00, 9],
        ];
        foreach ($seed as $row) {
            $stmt->execute($row);
        }
    }
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

$error = '';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Handle Add / Edit / Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name     = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price    = $_POST['price'] ?? '';
        $stock    = $_POST['stock'] ?? '';

        if ($name === '' || $category === '' || !is_numeric($price) || !is_numeric($stock)) {
            $error = 'Please fill in all fields with valid values.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $category, (float)$price, (int)$stock]);
            $_SESSION['flash'] = 'Product "' . $name . '" added successfully!';
            header('Location: ex1_product_crud.php');
            exit;
        }
    } elseif ($action === 'edit') {
        $id       = (int)($_POST['id'] ?? 0);
        $name     = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price    = $_POST['price'] ?? '';
        $stock    = $_POST['stock'] ?? '';

        if ($id <= 0 || $name === '' || $category === '' || !is_numeric($price) || !is_numeric($stock)) {
            $error = 'Invalid input for updating product.';
        } else {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, stock = ? WHERE id = ?");
            $stmt->execute([$name, $category, (float)$price, (int)$stock, $id]);
            $_SESSION['flash'] = 'Product "' . $name . '" updated successfully!';
            header('Location: ex1_product_crud.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['flash'] = 'Product deleted successfully!';
            header('Location: ex1_product_crud.php');
            exit;
        }
    }
}

// Fetch product for editing if ?edit=ID is set
$editProduct = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

// Search query
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY id DESC");
    $like = '%' . $search . '%';
    $stmt->execute([$like, $like]);
    $products = $stmt->fetchAll();
} else {
    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product CRUD - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            padding: 32px 16px;
        }
        .container { max-width: 920px; margin: 0 auto; }
        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }
        h1 { font-size: 24px; color: #1e3a8a; margin-bottom: 4px; }
        .subtitle { font-size: 13px; color: #64748b; margin-bottom: 16px; }
        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 14px;
            font-weight: 500;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1.5fr 1fr 1fr auto;
            gap: 10px;
            align-items: end;
        }
        label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px; }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }
        .btn {
            background: #1e3a8a;
            color: #fff;
            border: none;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover { background: #1d4ed8; }
        .btn-secondary { background: #e2e8f0; color: #334155; }
        .btn-danger { background: #dc2626; padding: 6px 10px; font-size: 12px; }
        .btn-edit { background: #2563eb; padding: 6px 10px; font-size: 12px; }
        .search-bar { display: flex; gap: 10px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; color: #334155; font-weight: 600; }
        .actions { display: flex; gap: 6px; }
        footer { text-align: center; font-size: 12px; color: #64748b; margin-top: 12px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Product CRUD Manager</h1>
        <p class="subtitle">INS3064 &bull; Session 10 &bull; Exercise 1 (PDO + Search)</p>

        <?php if ($flash !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="ex1_product_crud.php">
            <input type="hidden" name="action" value="<?= $editProduct ? 'edit' : 'add' ?>">
            <?php if ($editProduct): ?>
                <input type="hidden" name="id" value="<?= (int)$editProduct['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div>
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" required
                           value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>" placeholder="e.g. ASUS Vivobook">
                </div>
                <div>
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" required
                           value="<?= htmlspecialchars($editProduct['category'] ?? '') ?>" placeholder="e.g. Laptop">
                </div>
                <div>
                    <label for="price">Price ($)</label>
                    <input type="number" step="0.01" min="0" id="price" name="price" required
                           value="<?= htmlspecialchars((string)($editProduct['price'] ?? '')) ?>">
                </div>
                <div>
                    <label for="stock">Stock</label>
                    <input type="number" min="0" id="stock" name="stock" required
                           value="<?= htmlspecialchars((string)($editProduct['stock'] ?? '0')) ?>">
                </div>
                <div>
                    <button type="submit" class="btn"><?= $editProduct ? 'Update' : 'Add Product' ?></button>
                </div>
            </div>
            <?php if ($editProduct): ?>
                <p style="margin-top:8px;"><a href="ex1_product_crud.php" style="font-size:13px; color:#64748b;">Cancel editing</a></p>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <form method="GET" action="ex1_product_crud.php" class="search-bar">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by product name or category...">
            <button type="submit" class="btn">Search</button>
            <?php if ($search !== ''): ?>
                <a href="ex1_product_crud.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="6" style="text-align:center; color:#64748b;">No products found.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= (int)$p['id'] ?></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['category']) ?></td>
                            <td>$<?= number_format((float)$p['price'], 2) ?></td>
                            <td><?= (int)$p['stock'] ?></td>
                            <td class="actions">
                                <a class="btn btn-edit" href="ex1_product_crud.php?edit=<?= (int)$p['id'] ?>">Edit</a>
                                <form method="POST" action="ex1_product_crud.php" onsubmit="return confirm('Delete this product?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <footer>INS3064 &bull; Exercise 1 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
</div>
</body>
</html>
