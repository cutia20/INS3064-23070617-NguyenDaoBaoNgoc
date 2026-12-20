<?php
session_start();

$errors = [];
$fullName = '';
$email    = '';
$age      = '';
$gender   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName        = trim($_POST['full_name'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $age             = trim($_POST['age'] ?? '');
    $gender          = $_POST['gender'] ?? '';

    // Server-side validation
    if ($fullName === '') {
        $errors['full_name'] = 'Full name is required.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }

    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($confirmPassword !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if ($age === '' || !is_numeric($age)) {
        $errors['age'] = 'Please enter a valid age.';
    } elseif ((int)$age < 10 || (int)$age > 100) {
        $errors['age'] = 'Age must be between 10 and 100.';
    }

    $allowedGenders = ['Male', 'Female', 'Other'];
    if (!in_array($gender, $allowedGenders, true)) {
        $errors['gender'] = 'Please select your gender.';
    }

    // If valid, save to session and redirect to survey.php
    if (empty($errors)) {
        $_SESSION['registration'] = [
            'full_name' => $fullName,
            'email'     => $email,
            'age'       => (int)$age,
            'gender'    => $gender,
        ];
        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Registration - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
            padding: 36px 16px;
        }
        .card {
            max-width: 520px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
        }
        .step {
            font-size: 12px;
            font-weight: 700;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 6px;
        }
        h1 { font-size: 24px; color: #1e3a8a; margin-bottom: 6px; }
        .subtitle { font-size: 14px; color: #64748b; margin-bottom: 22px; }
        .form-group { margin-bottom: 16px; }
        label.field-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }
        input:focus { border-color: #2563eb; }
        .radio-group {
            display: flex;
            gap: 18px;
            padding-top: 4px;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            cursor: pointer;
        }
        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
            font-weight: 500;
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
            margin-top: 8px;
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
        <div class="step">Step 1 of 3</div>
        <h1>User Registration</h1>
        <p class="subtitle">Please fill out your details to continue to the survey.</p>

        <!-- novalidate lets you demo server-side PHP validation live -->
        <form method="POST" action="register.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                       value="<?= htmlspecialchars($fullName) ?>" placeholder="e.g. Nguyen Dao Bao Ngoc">
                <?php if (isset($errors['full_name'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['full_name']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email) ?>" placeholder="e.g. name@example.com">
                <?php if (isset($errors['email'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="password">Password (min 6 characters)</label>
                <input type="password" id="password" name="password">
                <?php if (isset($errors['password'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password">
                <?php if (isset($errors['confirm_password'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['confirm_password']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="age">Age (10–100)</label>
                <input type="number" id="age" name="age" min="10" max="100"
                       value="<?= htmlspecialchars($age) ?>">
                <?php if (isset($errors['age'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['age']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label">Gender</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="Male" <?= $gender === 'Male' ? 'checked' : '' ?>> Male</label>
                    <label><input type="radio" name="gender" value="Female" <?= $gender === 'Female' ? 'checked' : '' ?>> Female</label>
                    <label><input type="radio" name="gender" value="Other" <?= $gender === 'Other' ? 'checked' : '' ?>> Other</label>
                </div>
                <?php if (isset($errors['gender'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['gender']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit">Next: Survey &rarr;</button>
        </form>

        <footer>INS3064 &bull; Homework 03 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
