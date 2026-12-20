<?php
// Exercise 2: Custom Exceptions
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 09

// 1. Custom Exceptions
class ValidationException extends Exception {}
class DatabaseException extends Exception {}

// 2. Service Layer
class UserService
{
    private bool $simulateDbDown;

    public function __construct(bool $simulateDbDown = false)
    {
        $this->simulateDbDown = $simulateDbDown;
    }

    public function registerUser(string $username, string $email): array
    {
        $username = trim($username);
        $email    = trim($email);

        // Input validation
        if (strlen($username) < 3) {
            throw new ValidationException('Username must be at least 3 characters.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('Email format is invalid.');
        }

        // Simulated database error check
        if ($this->simulateDbDown) {
            throw new DatabaseException('Unable to connect to the database server.');
        }

        // Simulated success result
        return [
            'username' => $username,
            'email'    => $email,
            'saved_at' => date('Y-m-d H:i:s'),
        ];
    }
}

// 3. Controller Logic
$username     = '';
$email        = '';
$simulateDown = false;
$responseType = '';
$responseMsg  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username     = $_POST['username'] ?? '';
    $email        = $_POST['email'] ?? '';
    $simulateDown = isset($_POST['simulate_db_error']);

    $service = new UserService($simulateDown);

    try {
        $user         = $service->registerUser($username, $email);
        $responseType = 'success';
        $responseMsg  = 'User "' . htmlspecialchars($user['username']) . '" saved successfully at ' . $user['saved_at'] . '.';
    } catch (ValidationException $e) {
        $responseType = 'warning';
        $responseMsg  = 'Validation Error: ' . $e->getMessage();
    } catch (DatabaseException $e) {
        error_log('[DB ERROR] ' . $e->getMessage());
        $responseType = 'error';
        $responseMsg  = 'Database Error: ' . $e->getMessage() . ' Please try again later.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Exceptions - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
            padding: 36px 16px;
        }
        .card {
            max-width: 480px;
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
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
        .alert-warning { background: #fef9c3; border: 1px solid #fde047; color: #854d0e; }
        .alert-error   { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        .form-group { margin-bottom: 14px; }
        label.field-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }
        input:focus { border-color: #2563eb; }
        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #475569;
            margin-bottom: 14px;
        }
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
        <h1>Custom Exceptions Demo</h1>
        <p class="subtitle">INS3064 &bull; Session 09 &bull; Exercise 2</p>

        <?php if ($responseType !== ''): ?>
            <div class="alert alert-<?= $responseType ?>"><?= $responseMsg ?></div>
        <?php endif; ?>

        <form method="POST" action="ex2_custom_exceptions.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="username">Username</label>
                <input type="text" id="username" name="username"
                       value="<?= htmlspecialchars($username) ?>" placeholder="e.g. ngoc_ndb">
            </div>

            <div class="form-group">
                <label class="field-label" for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email) ?>" placeholder="e.g. ngoc@vnu.edu.vn">
            </div>

            <label class="checkbox-row">
                <input type="checkbox" name="simulate_db_error" <?= $simulateDown ? 'checked' : '' ?>>
                Simulate DatabaseException (DB connection failure)
            </label>

            <button type="submit">Submit to Service</button>
        </form>

        <footer>INS3064 &bull; Exercise 2 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
