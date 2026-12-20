<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MVC Mini Project - INS3064</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f7fb; color: #1e293b; padding: 32px 16px; }
        .card { max-width: 780px; margin: 0 auto 20px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; }
        h1 { color: #1e3a8a; font-size: 22px; margin-bottom: 4px; }
        .subtitle { color: #64748b; font-size: 13px; margin-bottom: 16px; }
        form { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 8px; }
        input { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; }
        .btn { background: #1e3a8a; color: #fff; border: none; padding: 8px 14px; border-radius: 8px; cursor: pointer; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-block; }
        .btn-edit { background: #2563eb; padding: 5px 10px; }
        .btn-del { background: #dc2626; padding: 5px 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Product Manager (MVC)</h1>
        <p class="subtitle">INS3064 &bull; Session 11 &bull; Exercise 2 &bull; Routes: list, store, edit, update, delete</p>

        <form method="POST" action="index.php?route=<?= $editProduct ? 'update' : 'store' ?>">
            <?php if ($editProduct): ?>
                <input type="hidden" name="id" value="<?= (int)$editProduct['id'] ?>">
            <?php endif; ?>
            <input type="text" name="name" placeholder="Product name" required
                   value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>">
            <input type="number" step="0.01" min="0" name="price" placeholder="Price" required
                   value="<?= htmlspecialchars((string)($editProduct['price'] ?? '')) ?>">
            <input type="number" min="0" name="stock" placeholder="Stock" required
                   value="<?= htmlspecialchars((string)($editProduct['stock'] ?? '0')) ?>">
            <button type="submit" class="btn"><?= $editProduct ? 'Update' : 'Add Product' ?></button>
        </form>
        <?php if ($editProduct): ?>
            <p style="margin-top:8px;"><a href="index.php?route=list" style="font-size:13px; color:#64748b;">Cancel edit</a></p>
        <?php endif; ?>

        <table>
            <thead>
                <tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="5" style="text-align:center; color:#64748b;">No products yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= (int)$p['id'] ?></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td>$<?= number_format((float)$p['price'], 2) ?></td>
                            <td><?= (int)$p['stock'] ?></td>
                            <td>
                                <a class="btn btn-edit" href="index.php?route=edit&id=<?= (int)$p['id'] ?>">Edit</a>
                                <a class="btn btn-del" href="index.php?route=delete&id=<?= (int)$p['id'] ?>"
                                   onclick="return confirm('Delete this product?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
