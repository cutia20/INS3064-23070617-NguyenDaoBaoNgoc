<?php
// Front Controller & Simple Router
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 11 - Exercise 2

require_once __DIR__ . '/controllers/ProductController.php';

$controller = new ProductController();
$route      = $_GET['route'] ?? 'list';

// 5 routes: list, store, edit, update, delete
switch ($route) {
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'list':
    default:
        $controller->index();
        break;
}
