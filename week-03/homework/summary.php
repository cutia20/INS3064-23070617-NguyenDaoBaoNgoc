<?php
session_start();

// Handle Start Over action (destroy session and redirect)
if (isset($_POST['start_over'])) {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}

// Redirect back if full session data is missing
if (!isset($_SESSION['registration']) || !isset($_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

$reg    = $_SESSION['registration'];
$survey = $_SESSION['survey'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Summary - INS3064</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
            padding: 36px 16px;
        }
        .card {
            max-width: 540px;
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
            color: #16a34a;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 6px;
        }
        h1 { font-size: 24px; color: #1e3a8a; margin-bottom: 6px; }
        .thanks {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            margin: 14px 0 22px;
        }
        .section-title {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin: 18px 0 10px;
            font-weight: 700;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 14px;
            gap: 12px;
        }
        .info-row .label { color: #475569; font-weight: 500; }
        .info-row .value { color: #0f172a; font-weight: 600; text-align: right; }
        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            justify-content: flex-end;
        }
        .tag {
            background: #dbeafe;
            color: #1e40af;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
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
            margin-top: 20px;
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
        <div class="step">Step 3 of 3 &bull; Complete</div>
        <h1>Submission Summary</h1>

        <div class="thanks">
            Thank you, <?= htmlspecialchars($reg['full_name']) ?>! Your registration and survey have been saved.
        </div>

        <div class="section-title">Registration Details</div>
        <div class="info-row">
            <span class="label">Full Name</span>
            <span class="value"><?= htmlspecialchars($reg['full_name']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Email</span>
            <span class="value"><?= htmlspecialchars($reg['email']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Age</span>
            <span class="value"><?= htmlspecialchars((string)$reg['age']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Gender</span>
            <span class="value"><?= htmlspecialchars($reg['gender']) ?></span>
        </div>

        <div class="section-title">Survey Preferences</div>
        <div class="info-row">
            <span class="label">Favorite Language</span>
            <span class="value"><?= htmlspecialchars($survey['language']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Experience Level</span>
            <span class="value"><?= htmlspecialchars($survey['level']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Interests</span>
            <div class="tag-list">
                <?php foreach ($survey['interests'] as $interest): ?>
                    <span class="tag"><?= htmlspecialchars($interest) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <form method="POST" action="summary.php">
            <button type="submit" name="start_over">Start Over (Clear Session)</button>
        </form>

        <footer>INS3064 &bull; Homework 03 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
