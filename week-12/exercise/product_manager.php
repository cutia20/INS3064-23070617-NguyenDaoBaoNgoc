<?php
// Exercise: Complete the Mini Project (CRUD + Pagination + Image Upload + Dashboard)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 12

session_start();

// 1. Database Connection & Auto-setup
$host   = '127.0.0.1';
$dbname = 'ins3064_week12';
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
            image VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Seed sample rows if empty
    if ((int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn() === 0) {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)");
        $seed = [
            ['ASUS Zenbook 14', 'Laptop', 950.00, 12],
            ['MacBook Air M3', 'Laptop', 1199.00, 7],
            ['Logitech MX Master 3S', 'Accessory', 99.00, 25],
            ['Keychron K2 Keyboard', 'Accessory', 85.00, 18],
            ['Dell 27" 4K Monitor', 'Monitor', 349.00, 5],
            ['iPad Air M2', 'Tablet', 599.00, 9],
            ['Apple Pencil Pro', 'Accessory', 129.00, 15],
            ['Sony WH-1000XM5', 'Audio', 329.00, 3],
            ['Samsung T7 SSD 1TB', 'Storage', 109.00, 20],
            ['USB-C Hub 7-in-1', 'Accessory', 45.00, 30],
            ['AirPods Pro 2', 'Audio', 249.00, 14],
            ['Lenovo ThinkPad X1', 'Laptop', 1420.00, 4],
        ];
        foreach ($seed as $row) {
            $stmt->execute($row);
        }
    }
} catch (PDOException $e) {
    die('Database error: ' . htmlspecialchars($e->getMessage()));
}

// 2. Upload Helper
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

function handleImageUpload(array $file, string $uploadDir, ?string $oldImage = null): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'filename' => $oldImage];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Failed to upload image.'];
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext         = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, GIF, or WEBP images are allowed.'];
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image size must be under 2 MB.'];
    }

    $newName = uniqid('prod_', true) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        return ['ok' => false, 'error' => 'Could not save uploaded file.'];
    }

    // Delete old image if replaced
    if ($oldImage && file_exists($uploadDir . $oldImage)) {
        unlink($uploadDir . $oldImage);
    }

    return ['ok' => true, 'filename' => $newName];
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$error = '';

// 3. Handle POST Actions (Add / Edit / Delete)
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
            $upload = handleImageUpload($_FILES['image'] ?? [], $uploadDir);
            if (!$upload['ok']) {
                $error = $upload['error'];
            } else {
                $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock, image) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $category, (float)$price, (int)$stock, $upload['filename']]);
                $_SESSION['flash'] = 'Product added successfully!';
                header('Location: product_manager.php');
                exit;
            }
        }
    } elseif ($action === 'edit') {
        $id       = (int)($_POST['id'] ?? 0);
        $name     = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price    = $_POST['price'] ?? '';
        $stock    = $_POST['stock'] ?? '';

        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $existing = $stmt->fetch();

        if (!$existing || $name === '' || $category === '' || !is_numeric($price) || !is_numeric($stock)) {
            $error = 'Invalid product data for update.';
        } else {
            $upload = handleImageUpload($_FILES['image'] ?? [], $uploadDir, $existing['image']);
            if (!$upload['ok']) {
                $error = $upload['error'];
            } else {
                $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, stock = ?, image = ? WHERE id = ?");
                $stmt->execute([$name, $category, (float)$price, (int)$stock, $upload['filename'], $id]);
                $_SESSION['flash'] = 'Product updated successfully!';
                header('Location: product_manager.php');
                exit;
            }
        }
    } elseif ($action === 'delete') {
        $id   = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $existing = $stmt->fetch();

        if ($existing) {
            if ($existing['image'] && file_exists($uploadDir . $existing['image'])) {
                unlink($uploadDir . $existing['image']);
            }
            $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
            $_SESSION['flash'] = 'Product deleted successfully!';
        }
        header('Location: product_manager.php');
        exit;
    }
}

// 4. Fetch Product for Editing
$editProduct = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

// 5. Dashboard Statistics
$stats = $pdo->query("
    SELECT
        COUNT(*) AS total_products,
        COALESCE(SUM(stock), 0) AS total_stock,
        COALESCE(SUM(price * stock), 0) AS total_value,
        SUM(CASE WHEN stock < 10 THEN 1 ELSE 0 END) AS low_stock
    FROM products
")->fetch();

// 6. Pagination (5 products per page)
$perPage     = 5;
$totalRows   = (int)$stats['total_products'];
$totalPages  = max(1, (int)ceil($totalRows / $perPage));
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, min($currentPage, $totalPages));
$offset      = ($currentPage - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC LIMIT :limit OFFSET :offset");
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
    <title>Product Management System - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            padding: 28px 16px;
        }
        .container { max-width: 980px; margin: 0 auto; }
        h1 { font-size: 24px; color: #1e3a8a; margin-bottom: 4px; }
        .subtitle { font-size: 13px; color: #64748b; margin-bottom: 20px; }

        /* Dashboard Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }
        .stat-label { font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; }
        .stat-value { font-size: 24px; font-weight: 800; color: #1e3a8a; margin-top: 6px; }
        .stat-card.warn .stat-value { color: #dc2626; }

        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }
        .alert { padding: 12px 14px; border-radius: 8px; font-size: 14px; margin-bottom: 14px; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 10px;
            align-items: end;
        }
        label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px; }
        input[type="text"], input[type="number"], input[type="file"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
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
        .btn-edit { background: #2563eb; padding: 6px 10px; font-size: 12px; }
        .btn-del { background: #dc2626; padding: 6px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: middle; }
        th { background: #f8fafc; color: #334155; font-weight: 600; }
        .thumb {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .no-img {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #94a3b8;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px dashed #cbd5e1;
        }
        .actions { display: flex; gap: 6px; }
        .pagination { display: flex; justify-content: center; gap: 8px; margin-top: 18px; flex-wrap: wrap; }
        .page-link {
            padding: 7px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            text-decoration: none;
            color: #1e293b;
            font-size: 13px;
            background: #fff;
        }
        .page-link.active { background: #1e3a8a; color: #fff; border-color: #1e3a8a; }
        .page-link.disabled { color: #94a3b8; background: #f1f5f9; pointer-events: none; }
        footer { text-align: center; font-size: 12px; color: #64748b; margin-top: 12px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Product Management Mini Project</h1>
    <p class="subtitle">INS3064 &bull; Session 12 &bull; CRUD, Pagination, Image Upload &amp; Statistics Dashboard</p>

    <!-- Dashboard Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Products</div>
            <div class="stat-value"><?= (int)$stats['total_products'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Stock Units</div>
            <div class="stat-value"><?= (int)$stats['total_stock'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Inventory Value</div>
            <div class="stat-value">$<?= number_format((float)$stats['total_value'], 2) ?></div>
        </div>
        <div class="stat-card warn">
            <div class="stat-label">Low Stock (&lt; 10)</div>
            <div class="stat-value"><?= (int)$stats['low_stock'] ?></div>
        </div>
    </div>

    <!-- Add / Edit Form -->
    <div class="card">
        <h2 style="font-size:17px; margin-bottom:12px; color:#1e3a8a;">
            <?= $editProduct ? 'Edit Product #' . (int)$editProduct['id'] : 'Add New Product' ?>
        </h2>

        <?php if ($flash !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $editProduct ? 'edit' : 'add' ?>">
            <?php if ($editProduct): ?>
                <input type="hidden" name="id" value="<?= (int)$editProduct['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div>
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" required
                           value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>">
                </div>
                <div>
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" required
                           value="<?= htmlspecialchars($editProduct['category'] ?? '') ?>">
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
                    <label for="image">Image (JPG/PNG, max 2MB)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                <div>
                    <button type="submit" class="btn" style="width:100%;">
                        <?= $editProduct ? 'Save Changes' : 'Add Product' ?>
                    </button>
                </div>
            </div>
            <?php if ($editProduct): ?>
                <p style="margin-top:8px;"><a href="product_manager.php" style="font-size:13px; color:#64748b;">Cancel edit</a></p>
            <?php endif; ?>
        </form>
    </div>

    <!-- Product Table + Pagination -->
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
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
                    <tr><td colspan="7" style="text-align:center; color:#64748b;">No products found.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <?php if (!empty($p['image']) && file_exists($uploadDir . $p['image'])): ?>
                                    <img class="thumb" src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                                <?php else: ?>
                                    <div class="no-img">No Img</div>
                                <?php endif; ?>
                            </td>
                            <td><?= (int)$p['id'] ?></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['category']) ?></td>
                            <td>$<?= number_format((float)$p['price'], 2) ?></td>
                            <td><?= (int)$p['stock'] ?></td>
                            <td class="actions">
                                <a class="btn btn-edit" href="product_manager.php?edit=<?= (int)$p['id'] ?>&page=<?= $currentPage ?>">Edit</a>
                                <form method="POST" onsubmit="return confirm('Delete this product?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" class="btn btn-del">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="pagination">
            <a class="page-link <?= $currentPage <= 1 ? 'disabled' : '' ?>" href="?page=<?= $currentPage - 1 ?>">&laquo; Previous</a>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a class="page-link <?= $i === $currentPage ? 'active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endfor; ?>
            <a class="page-link <?= $currentPage >= $totalPages ? 'disabled' : '' ?>" href="?page=<?= $currentPage + 1 ?>">Next &raquo;</a>
        </div>
    </div>

    <footer>INS3064 &bull; Week 12 Exercise &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
</div>
</body>
</html>
