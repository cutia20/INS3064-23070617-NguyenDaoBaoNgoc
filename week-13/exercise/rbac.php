<?php
// Exercise 2: Role-Based Access Control (Admin Dashboard, User Dashboard, 403 Unauthorized)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 13

session_start();

// Demo users (in production these come from the database)
$demoAccounts = [
    'admin' => ['name' => 'Bao Ngoc (Admin)', 'email' => 'admin@vnu.edu.vn', 'role' => 'admin'],
    'user'  => ['name' => 'Minh Quan (User)', 'email' => 'user@vnu.edu.vn',  'role' => 'user'],
];

// Quick switch / login for testing RBAC
if (isset($_GET['login_as']) && isset($demoAccounts[$_GET['login_as']])) {
    $_SESSION['rbac_user'] = $demoAccounts[$_GET['login_as']];
    $target = $_GET['login_as'] === 'admin' ? 'admin' : 'user';
    header("Location: ex2_rbac.php?view=$target");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['rbac_user']);
    header('Location: ex2_rbac.php');
    exit;
}

$view = $_GET['view'] ?? 'home';
$user = $_SESSION['rbac_user'] ?? null;

// Role check helper
$isUnauthorized = false;
if ($view === 'admin') {
    if (!$user || $user['role'] !== 'admin') {
        http_response_code(403);
        $isUnauthorized = true;
    }
} elseif ($view === 'user' && !$user) {
    http_response_code(403);
    $isUnauthorized = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role-Based Access Control - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            padding: 36px 16px;
        }
        .card {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        }
        h1 { font-size: 22px; color: #1e3a8a; margin-bottom: 6px; }
        .subtitle { font-size: 13px; color: #64748b; margin-bottom: 18px; }
        .nav { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
        .btn {
            padding: 8px 14px; border-radius: 8px; text-decoration: none;
            font-size: 13px; font-weight: 600; display: inline-block;
            background: #1e3a8a; color: #fff;
        }
        .btn-secondary { background: #e2e8f0; color: #334155; }
        .btn-danger { background: #dc2626; }
        .panel {
            padding: 18px; border-radius: 12px; border: 1px solid #e2e8f0;
            background: #f8fafc; font-size: 14px; line-height: 1.6;
        }
        .panel.admin { background: #eff6ff; border-color: #93c5fd; }
        .panel.user { background: #f0fdf4; border-color: #86efac; }
        .panel.denied { background: #fef2f2; border-color: #fca5a5; color: #991b1b; text-align: center; }
        .badge {
            display: inline-block; padding: 2px 10px; border-radius: 999px;
            font-size: 12px; font-weight: 700; text-transform: uppercase;
            background: #dbeafe; color: #1e40af;
        }
        footer { text-align: center; font-size: 12px; color: #64748b; margin-top: 18px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Role-Based Access Control (RBAC)</h1>
    <p class="subtitle">INS3064 &bull; Session 13 &bull; Exercise 2</p>

    <div class="nav">
        <a class="btn btn-secondary" href="?view=home">Home</a>
        <a class="btn btn-secondary" href="?view=user">User Dashboard</a>
        <a class="btn btn-secondary" href="?view=admin">Admin Dashboard</a>
        <?php if ($user): ?>
            <a class="btn btn-danger" href="?action=logout">Logout (<?= htmlspecialchars($user['role']) ?>)</a>
        <?php endif; ?>
    </div>

    <?php if ($isUnauthorized): ?>
        <div class="panel denied">
            <h2 style="font-size:28px; margin-bottom:6px;">403 — Unauthorized</h2>
            <p>You do not have permission to access this page.</p>
            <p style="margin-top:8px; font-size:13px;">
                Current role: <strong><?= $user ? htmlspecialchars($user['role']) : 'guest' ?></strong>.
                Admin access is required for <code>?view=admin</code>.
            </p>
            <div style="margin-top:14px;">
                <a class="btn" href="?login_as=admin">Switch to Admin</a>
            </div>
        </div>

    <?php elseif ($view === 'admin'): ?>
        <div class="panel admin">
            <h2>Admin Dashboard <span class="badge">Admin Only</span></h2>
            <p style="margin-top:8px;">Welcome, <strong><?= htmlspecialchars($user['name']) ?></strong>!</p>
            <ul style="margin:10px 0 0 20px;">
                <li>Manage all users and roles</li>
                <li>View system audit logs</li>
                <li>Configure application settings</li>
            </ul>
        </div>

    <?php elseif ($view === 'user'): ?>
        <div class="panel user">
            <h2>User Dashboard <span class="badge">User / Admin</span></h2>
            <p style="margin-top:8px;">Welcome, <strong><?= htmlspecialchars($user['name']) ?></strong>!</p>
            <ul style="margin:10px 0 0 20px;">
                <li>View your profile details</li>
                <li>Update personal preferences</li>
                <li>Browse available courses</li>
            </ul>
        </div>

    <?php else: ?>
        <div class="panel">
            <p><strong>Choose a demo account to test Role-Based Access:</strong></p>
            <div style="display:flex; gap:10px; margin-top:12px;">
                <a class="btn" href="?login_as=admin">Login as Admin</a>
                <a class="btn btn-secondary" href="?login_as=user">Login as User</a>
            </div>
        </div>
    <?php endif; ?>

    <footer>INS3064 &bull; Exercise 2 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
</div>
</body>
</html>
