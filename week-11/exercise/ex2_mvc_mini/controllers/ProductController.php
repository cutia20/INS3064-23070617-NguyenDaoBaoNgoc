<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private Product $model;

    public function __construct()
    {
        $this->model = new Product();
    }

    public function index(): void
    {
        $products    = $this->model->all();
        $editProduct = null;
        require __DIR__ . '/../views/products.php';
    }

    public function store(): void
    {
        $name  = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);

        if ($name !== '' && $price >= 0 && $stock >= 0) {
            $this->model->create($name, $price, $stock);
        }
        header('Location: index.php?route=list');
        exit;
    }

    public function edit(): void
    {
        $id          = (int)($_GET['id'] ?? 0);
        $editProduct = $this->model->find($id);
        $products    = $this->model->all();
        require __DIR__ . '/../views/products.php';
    }

    public function update(): void
    {
        $id    = (int)($_POST['id'] ?? 0);
        $name  = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);

        if ($id > 0 && $name !== '' && $price >= 0 && $stock >= 0) {
            $this->model->update($id, $name, $price, $stock);
        }
        header('Location: index.php?route=list');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
        }
        header('Location: index.php?route=list');
        exit;
    }
}
