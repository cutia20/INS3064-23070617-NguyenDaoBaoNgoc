<?php
// Exercise 1: Form with Error Handling
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 09

$fullName = '';
$email    = '';
$age      = '';
$status   = ''; // 'success' or 'error'
$message  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $age      = trim($_POST['age'] ?? '');

    try {
        if ($fullName === '' || strlen($fullName) < 2) {
            throw new InvalidArgumentException('Please enter your full name (at least 2 characters).');
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Please provide a valid email address.');
        }

        if (strlen($password) < 6) {
            throw new InvalidArgumentException('Password must be at least 6 characters long.');
        }

        if ($age === '' || !is_numeric($age) || (int)$age < 10 || (int)$age > 100) {
            throw new InvalidArgumentException('Age must be a number between 10 and 100.');
        }

        $status  = 'success';
        $message = 'Registration successful! Welcome, ' . htmlspecialchars($fullName) . '.';
    } catch (InvalidArgumentException $e) {
        $status  = 'error';
        $message = $e->getMessage();
    } catch (Throwable $e) {
        // Fallback for unexpected errors (log internally, show friendly message)
        error_log('Registration error: ' . $e->getMessage());
        $status  = 'error';
        $message = 'Something went wrong. Please try again later.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form with Error Handling - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
            padding: 36px 16px;
        }
        .card {
            max-width: 460px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
        }
        h1 { font-size: 22px; color: #1e3a8a; margin-bottom: 6px; }
        .subtitle { font-size: 13px; color: #64748b; margin-bottom: 18px; }
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 16px;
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
        .form-group { margin-bottom: 14px; }
        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }
        input {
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
        footer {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            margin-top: 18px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Registration Form</h1>
        <p class="subtitle">INS3064 &bull; Session 09 &bull; Exercise 1 (try-catch)</p>

        <?php if ($status === 'success'): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php elseif ($status === 'error'): ?>
            <div class="alert alert-error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="ex1_form_error_handling.php" novalidate>
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                       value="<?= htmlspecialchars($fullName) ?>" placeholder="e.g. Nguyen Dao Bao Ngoc">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email) ?>" placeholder="e.g. name@example.com">
            </div>

            <div class="form-group">
                <label for="password">Password (min 6 chars)</label>
                <input type="password" id="password" name="password">
            </div>

            <div class="form-group">
                <label for="age">Age (10–100)</label>
                <input type="number" id="age" name="age"
                       value="<?= htmlspecialchars($age) ?>" placeholder="e.g. 21">
            </div>

            <button type="submit">Register</button>
        </form>

        <footer>INS3064 &bull; Exercise 1 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
