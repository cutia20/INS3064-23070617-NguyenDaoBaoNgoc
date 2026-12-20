<?php
// Exercise 3: Login Form (Challenge)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 03

session_start();

// Hardcoded credentials
$validUsername = 'admin';
$validPassword = '123456';

// Initialize failed attempts counter in session
if (!isset($_SESSION['failed_attempts'])) {
    $_SESSION['failed_attempts'] = 0;
}

$username = '';
$status   = ''; // 'success' or 'error'
$message  = '';

// Handle Logout / Reset
if (isset($_POST['reset'])) {
    $_SESSION['failed_attempts'] = 0;
    $status  = '';
    $message = '';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === $validUsername && $password === $validPassword) {
        $status  = 'success';
        $message = 'Login successful! Welcome, ' . htmlspecialchars($username) . '.';
        // Reset failed attempts on successful login
        $_SESSION['failed_attempts'] = 0;
    } else {
        $_SESSION['failed_attempts']++;
        $status  = 'error';
        $message = 'Invalid username or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }
        h1 {
            font-size: 22px;
            color: #1e3a8a;
            text-align: center;
            margin-bottom: 6px;
        }
        .subtitle {
            font-size: 13px;
            color: #64748b;
            text-align: center;
            margin-bottom: 20px;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 16px;
            text-align: center;
            font-weight: 500;
        }
        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
        }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }
        .attempts {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            text-align: center;
            margin-bottom: 16px;
        }
        .form-group { margin-bottom: 14px; }
        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }
        input:focus { border-color: #2563eb; }
        button {
            width: 100%;
            background-color: #1e3a8a;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        button:hover { background-color: #1d4ed8; }
        .btn-secondary {
            background-color: #e2e8f0;
            color: #334155;
            margin-top: 8px;
        }
        .btn-secondary:hover { background-color: #cbd5e1; }
        .hint {
            font-size: 12px;
            color: #64748b;
            text-align: center;
            margin-top: 14px;
        }
        footer {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Login Form</h1>
        <p class="subtitle">INS3064 &bull; Session 03 &bull; Exercise 3</p>

        <?php if ($status === 'success'): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php elseif ($status === 'error'): ?>
            <div class="alert alert-error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="attempts">
            Failed login attempts: <strong><?= (int)$_SESSION['failed_attempts'] ?></strong>
        </div>

        <form method="POST" action="login_form.php" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       value="<?= htmlspecialchars($username) ?>" placeholder="Enter username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password">
            </div>

            <button type="submit">Login</button>
            <button type="submit" name="reset" class="btn-secondary">Reset Attempts</button>
        </form>

        <p class="hint">Demo account: <strong>admin</strong> / <strong>123456</strong></p>

        <footer>INS3064 &bull; Exercise 3 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
