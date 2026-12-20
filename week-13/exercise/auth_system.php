<?php
// Exercise 1: Complete Auth System (Register, Login + Remember Me, Profile, Change Password)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 13

session_start();

// 1. Database Connection & Auto-setup
$host   = '127.0.0.1';
$dbname = 'ins3064_week13';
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
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
            remember_token VARCHAR(64) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Seed default demo accounts if table is empty
    if ((int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() === 0) {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Bao Ngoc (Admin)', 'admin@vnu.edu.vn', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
        $stmt->execute(['Minh Quan (User)', 'user@vnu.edu.vn', password_hash('user123', PASSWORD_DEFAULT), 'user']);
    }
} catch (PDOException $e) {
    die('Database error: ' . htmlspecialchars($e->getMessage()));
}

// 2. Auto-login via Remember Me Cookie
if (!isset($_SESSION['user']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $stmt  = $pdo->prepare("SELECT id, full_name, email, role, created_at FROM users WHERE remember_token = ?");
    $stmt->execute([$token]);
    $cookieUser = $stmt->fetch();
    if ($cookieUser) {
        $_SESSION['user'] = $cookieUser;
    }
}

$page    = $_GET['page'] ?? (isset($_SESSION['user']) ? 'profile' : 'login');
$error   = '';
$success = '';

// 3. Handle Actions
if ($page === 'logout') {
    if (isset($_SESSION['user'])) {
        $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?")->execute([$_SESSION['user']['id']]);
    }
    setcookie('remember_token', '', time() - 3600, '/');
    session_unset();
    session_destroy();
    header('Location: ex1_auth_system.php?page=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // REGISTER
    if ($action === 'register') {
        $fullName = trim($_POST['full_name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (strlen($fullName) < 2) {
            $error = 'Full name must be at least 2 characters.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = 'This email is already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'user')");
                $stmt->execute([$fullName, $email, $hash]);
                $success = 'Registration successful! You can now log in.';
                $page    = 'login';
            }
        }
    }

    // LOGIN + REMEMBER ME
    elseif ($action === 'login') {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $found = $stmt->fetch();

        if ($found && password_verify($password, $found['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'         => $found['id'],
                'full_name'  => $found['full_name'],
                'email'      => $found['email'],
                'role'       => $found['role'],
                'created_at' => $found['created_at'],
            ];

            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?")->execute([$token, $found['id']]);
                setcookie('remember_token', $token, time() + (7 * 24 * 60 * 60), '/', '', false, true);
            }

            header('Location: ex1_auth_system.php?page=profile');
            exit;
        } else {
            $error = 'Invalid email or password.';
            $page  = 'login';
        }
    }

    // CHANGE PASSWORD
    elseif ($action === 'change_password' && isset($_SESSION['user'])) {
        $current = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($current, $row['password_hash'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($newPass) < 6) {
            $error = 'New password must be at least 6 characters.';
        } elseif ($newPass !== $confirm) {
            $error = 'New passwords do not match.';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$newHash, $_SESSION['user']['id']]);
            $success = 'Password changed successfully!';
        }
        $page = 'profile';
    }
}

// Protect profile page
if ($page === 'profile' && !isset($_SESSION['user'])) {
    header('Location: ex1_auth_system.php?page=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Auth System - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            padding: 36px 16px;
        }
        .card {
            max-width: 460px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        }
        h1 { font-size: 22px; color: #1e3a8a; margin-bottom: 6px; }
        .subtitle { font-size: 13px; color: #64748b; margin-bottom: 18px; }
        .nav { display: flex; gap: 10px; margin-bottom: 18px; }
        .nav a {
            flex: 1; text-align: center; padding: 8px; border-radius: 8px;
            text-decoration: none; font-size: 13px; font-weight: 600;
            background: #f1f5f9; color: #334155;
        }
        .nav a.active { background: #1e3a8a; color: #fff; }
        .alert { padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 14px; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #334155; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;
        }
        .remember-row { display: flex; align-items: center; gap: 8px; font-size: 13px; margin-bottom: 14px; }
        .btn {
            width: 100%; background: #1e3a8a; color: #fff; border: none; padding: 11px;
            border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;
        }
        .btn-logout { display: block; text-align: center; margin-top: 16px; background: #dc2626; color: #fff; text-decoration: none; padding: 10px; border-radius: 8px; font-size: 14px; font-weight: 600; }
        .info-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; margin-bottom: 18px; font-size: 14px; line-height: 1.7; }
        .hint { font-size: 12px; color: #64748b; text-align: center; margin-top: 14px; }
        hr { border: none; border-top: 1px solid #e2e8f0; margin: 18px 0; }
        footer { text-align: center; font-size: 12px; color: #64748b; margin-top: 18px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Authentication System</h1>
    <p class="subtitle">INS3064 &bull; Session 13 &bull; Exercise 1</p>

    <?php if (!isset($_SESSION['user'])): ?>
        <div class="nav">
            <a href="?page=login" class="<?= $page === 'login' ? 'active' : '' ?>">Login</a>
            <a href="?page=register" class="<?= $page === 'register' ? 'active' : '' ?>">Register</a>
        </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($page === 'login'): ?>
        <form method="POST">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="admin@vnu.edu.vn">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <label class="remember-row">
                <input type="checkbox" name="remember"> Remember me (7 days via cookie)
            </label>
            <button type="submit" class="btn">Login</button>
        </form>
        <p class="hint">Demo: <strong>admin@vnu.edu.vn / admin123</strong> or <strong>user@vnu.edu.vn / user123</strong></p>

    <?php elseif ($page === 'register'): ?>
        <form method="POST">
            <input type="hidden" name="action" value="register">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password (min 6 chars)</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn">Create Account</button>
        </form>

    <?php elseif ($page === 'profile' && isset($_SESSION['user'])): ?>
        <?php $u = $_SESSION['user']; ?>
        <div class="info-box">
            <div><strong>Name:</strong> <?= htmlspecialchars($u['full_name']) ?></div>
            <div><strong>Email:</strong> <?= htmlspecialchars($u['email']) ?></div>
            <div><strong>Role:</strong> <?= htmlspecialchars(strtoupper($u['role'])) ?></div>
            <div><strong>Joined:</strong> <?= htmlspecialchars($u['created_at']) ?></div>
        </div>

        <h2 style="font-size:16px; color:#1e3a8a; margin-bottom:10px;">Change Password</h2>
        <form method="POST">
            <input type="hidden" name="action" value="change_password">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" required>
            </div>
            <div class="form-group">
                <label>New Password (min 6 chars)</label>
                <input type="password" name="new_password" required>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn">Update Password</button>
        </form>

        <a href="?page=logout" class="btn-logout">Logout</a>
    <?php endif; ?>

    <footer>INS3064 &bull; Exercise 1 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
</div>
</body>
</html>
