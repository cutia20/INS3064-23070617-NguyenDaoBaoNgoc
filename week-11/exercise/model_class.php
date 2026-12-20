<?php
// Exercise 1: Create Model Class (OOP Inheritance + CRUD + Validation)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 11

class Database
{
    public static function connect(): PDO
    {
        $host   = '127.0.0.1';
        $dbname = 'ins3064_week11';
        $user   = 'root';
        $pass   = '';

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
                price DECIMAL(10, 2) NOT NULL,
                stock INT NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

        return $pdo;
    }
}

// 1. Base Model class with CRUD methods
class Model
{
    protected PDO $pdo;
    protected string $table = '';

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $columns      = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $stmt = $this->pdo->prepare("INSERT INTO {$this->table} ($columns) VALUES ($placeholders)");
        $stmt->execute(array_values($data));
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = implode(', ', array_map(fn($col) => "$col = ?", array_keys($data)));
        $values = array_values($data);
        $values[] = $id;

        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET $fields WHERE id = ?");
        return $stmt->execute($values);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

// 2. ProductModel extends Model + simple validation
class ProductModel extends Model
{
    protected string $table = 'products';

    public function validate(array $data): array
    {
        $errors = [];

        if (trim($data['name'] ?? '') === '' || strlen(trim($data['name'])) < 2) {
            $errors[] = 'Product name must be at least 2 characters.';
        }

        if (!isset($data['price']) || !is_numeric($data['price']) || (float)$data['price'] < 0) {
            $errors[] = 'Price must be a non-negative number.';
        }

        if (!isset($data['stock']) || !is_numeric($data['stock']) || (int)$data['stock'] < 0) {
            $errors[] = 'Stock must be a non-negative integer.';
        }

        return $errors;
    }
}

// Demo usage
$pdo          = Database::connect();
$productModel = new ProductModel($pdo);

// Seed 2 items if empty
if (empty($productModel->all())) {
    $productModel->create(['name' => 'ASUS Zenbook 14', 'price' => 950.00, 'stock' => 12]);
    $productModel->create(['name' => 'Logitech MX Master 3S', 'price' => 99.00, 'stock' => 25]);
}

$message = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = [
        'name'  => trim($_POST['name'] ?? ''),
        'price' => $_POST['price'] ?? '',
        'stock' => $_POST['stock'] ?? '',
    ];

    $errors = $productModel->validate($payload);
    if (empty($errors)) {
        $newId   = $productModel->create([
            'name'  => $payload['name'],
            'price' => (float)$payload['price'],
            'stock' => (int)$payload['stock'],
        ]);
        $message = "Created product #$newId successfully!";
    }
}

$products = $productModel->all();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercise 1: Model Class - INS3064</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f7fb; color: #1e293b; padding: 32px 16px; }
        .card { max-width: 720px; margin: 0 auto 20px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; }
        h1 { color: #1e3a8a; font-size: 22px; margin-bottom: 6px; }
        .subtitle { color: #64748b; font-size: 13px; margin-bottom: 16px; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; }
        form { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 8px; }
        input { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; }
        button { background: #1e3a8a; color: #fff; border: none; padding: 8px 14px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Base Model &amp; ProductModel Demo</h1>
        <p class="subtitle">INS3064 &bull; Session 11 &bull; Exercise 1</p>

        <?php if ($message): ?>
            <div class="alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <?php foreach ($errors as $err): ?>
                    <div>&bull; <?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Product name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="number" name="stock" placeholder="Stock" required>
            <button type="submit">Create</button>
        </form>

        <table>
            <thead>
                <tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th></tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= (int)$p['id'] ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td>$<?= number_format((float)$p['price'], 2) ?></td>
                        <td><?= (int)$p['stock'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
