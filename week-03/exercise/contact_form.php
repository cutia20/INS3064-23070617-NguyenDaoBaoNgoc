<?php
// Exercise 1: Contact Form
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 03

$fullName = '';
$email    = '';
$phone    = '';
$message  = '';
$errors   = [];
$success  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $message  = trim($_POST['message'] ?? '');

    // Validate Full Name
    if ($fullName === '') {
        $errors['full_name'] = 'Full name is required.';
    }

    // Validate Email
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Validate Phone Number (9 to 15 digits, allows spaces/dashes/+)
    $digitsOnly = preg_replace('/\D/', '', $phone);
    if ($phone === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (strlen($digitsOnly) < 9 || strlen($digitsOnly) > 15) {
        $errors['phone'] = 'Please enter a valid phone number (9–15 digits).';
    }

    // Validate Message
    if ($message === '') {
        $errors['message'] = 'Message is required.';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters.';
    }

    // If all fields are valid
    if (empty($errors)) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
            padding: 36px 16px;
        }
        .card {
            max-width: 500px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
        }
        h1 { font-size: 24px; color: #1e3a8a; margin-bottom: 6px; }
        .subtitle { font-size: 14px; color: #64748b; margin-bottom: 20px; }
        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
            line-height: 1.5;
        }
        .form-group { margin-bottom: 16px; }
        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
        }
        input:focus, textarea:focus { border-color: #2563eb; }
        textarea { min-height: 100px; resize: vertical; }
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
        <h1>Contact Us</h1>
        <p class="subtitle">INS3064 &bull; Session 03 &bull; Exercise 1</p>

        <?php if ($success): ?>
            <div class="alert-success">
                <strong>Success!</strong> Thank you, <?= htmlspecialchars($fullName) ?>. Your message has been received. We will contact you at <strong><?= htmlspecialchars($email) ?></strong>.
            </div>
        <?php endif; ?>

        <form method="POST" action="contact_form.php" novalidate>
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                       value="<?= htmlspecialchars($fullName) ?>" placeholder="e.g. Nguyen Dao Bao Ngoc">
                <?php if (isset($errors['full_name'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['full_name']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email) ?>" placeholder="e.g. name@example.com">
                <?php if (isset($errors['email'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone"
                       value="<?= htmlspecialchars($phone) ?>" placeholder="e.g. 0912345678">
                <?php if (isset($errors['phone'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['phone']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Write your message here (at least 10 characters)..."><?= htmlspecialchars($message) ?></textarea>
                <?php if (isset($errors['message'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['message']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit">Send Message</button>
        </form>

        <footer>INS3064 &bull; Exercise 1 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
