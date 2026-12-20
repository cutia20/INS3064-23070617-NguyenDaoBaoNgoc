<?php
session_start();

// Redirect back if registration data does not exist
if (!isset($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$errors    = [];
$language  = '';
$level     = 'Beginner';
$interests = [];

$languageOptions = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$levelOptions    = ['Beginner', 'Intermediate', 'Advanced'];
$interestOptions = [
    'Web Development',
    'Mobile Apps',
    'Data Science',
    'Cybersecurity',
    'AI/ML',
    'UI/UX Design',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language  = $_POST['language'] ?? '';
    $level     = $_POST['level'] ?? '';
    $interests = $_POST['interests'] ?? [];

    if (!in_array($language, $languageOptions, true)) {
        $errors['language'] = 'Please choose a favorite programming language.';
    }

    if (!in_array($level, $levelOptions, true)) {
        $errors['level'] = 'Please choose your experience level.';
    }

    if (!is_array($interests) || count($interests) === 0) {
        $errors['interests'] = 'Please select at least one interest.';
    }

    if (empty($errors)) {
        $_SESSION['survey'] = [
            'language'  => $language,
            'level'     => $level,
            'interests' => $interests,
        ];
        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 2: Survey - INS3064</title>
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
        .form-group { margin-bottom: 18px; }
        label.field-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #334155;
        }
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #ffffff;
        }
        .radio-group {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        .checkbox-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .radio-group label,
        .checkbox-grid label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            cursor: pointer;
        }
        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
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
        <div class="step">Step 2 of 3</div>
        <h1>Quick Survey</h1>
        <p class="subtitle">
            Hi <strong><?= htmlspecialchars($_SESSION['registration']['full_name']) ?></strong>! Tell us about your coding preferences.
        </p>

        <form method="POST" action="survey.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="language">Favorite Programming Language</label>
                <select id="language" name="language">
                    <option value="">-- Select a language --</option>
                    <?php foreach ($languageOptions as $opt): ?>
                        <option value="<?= htmlspecialchars($opt) ?>" <?= $language === $opt ? 'selected' : '' ?>>
                            <?= htmlspecialchars($opt) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['language'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['language']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label">Experience Level</label>
                <div class="radio-group">
                    <?php foreach ($levelOptions as $opt): ?>
                        <label>
                            <input type="radio" name="level" value="<?= htmlspecialchars($opt) ?>"
                                   <?= $level === $opt ? 'checked' : '' ?>>
                            <?= htmlspecialchars($opt) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['level'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['level']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label">Interests (select at least 1)</label>
                <div class="checkbox-grid">
                    <?php foreach ($interestOptions as $opt): ?>
                        <label>
                            <input type="checkbox" name="interests[]" value="<?= htmlspecialchars($opt) ?>"
                                   <?= in_array($opt, $interests, true) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($opt) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interests'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['interests']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit">Next: View Summary &rarr;</button>
        </form>

        <footer>INS3064 &bull; Homework 03 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
