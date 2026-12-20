<?php
// Exercise 2: Calculator Form
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 03

$num1      = '';
$num2      = '';
$operation = 'add';
$result    = null;
$error     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1      = trim($_POST['num1'] ?? '');
    $num2      = trim($_POST['num2'] ?? '');
    $operation = $_POST['operation'] ?? 'add';

    if ($num1 === '' || $num2 === '' || !is_numeric($num1) || !is_numeric($num2)) {
        $error = 'Please enter two valid numbers.';
    } else {
        $a = (float)$num1;
        $b = (float)$num2;

        switch ($operation) {
            case 'add':
                $result = $a + $b;
                $symbol = '+';
                break;
            case 'subtract':
                $result = $a - $b;
                $symbol = '−';
                break;
            case 'multiply':
                $result = $a * $b;
                $symbol = '×';
                break;
            case 'divide':
                if ($b == 0) {
                    $error = 'Cannot divide by zero.';
                } else {
                    $result = round($a / $b, 2);
                    $symbol = '÷';
                }
                break;
            default:
                $error = 'Invalid operation selected.';
                break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Form - INS3064</title>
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
            max-width: 420px;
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
        .form-group { margin-bottom: 14px; }
        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }
        input[type="number"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #ffffff;
            outline: none;
        }
        input:focus, select:focus { border-color: #2563eb; }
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
        .error-box {
            margin-top: 16px;
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            text-align: center;
            font-weight: 500;
        }
        .result-box {
            margin-top: 16px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            padding: 16px;
            border-radius: 10px;
            text-align: center;
        }
        .result-box .expr {
            font-size: 14px;
            color: #475569;
            margin-bottom: 4px;
        }
        .result-box .value {
            font-size: 28px;
            font-weight: 800;
        }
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
        <h1>Calculator Form</h1>
        <p class="subtitle">INS3064 &bull; Session 03 &bull; Exercise 2</p>

        <form method="POST" action="calculator_form.php" novalidate>
            <div class="form-group">
                <label for="num1">First Number</label>
                <input type="number" step="any" id="num1" name="num1"
                       value="<?= htmlspecialchars($num1) ?>" placeholder="Enter first number">
            </div>

            <div class="form-group">
                <label for="operation">Operation</label>
                <select id="operation" name="operation">
                    <option value="add" <?= $operation === 'add' ? 'selected' : '' ?>>Add (+)</option>
                    <option value="subtract" <?= $operation === 'subtract' ? 'selected' : '' ?>>Subtract (−)</option>
                    <option value="multiply" <?= $operation === 'multiply' ? 'selected' : '' ?>>Multiply (×)</option>
                    <option value="divide" <?= $operation === 'divide' ? 'selected' : '' ?>>Divide (÷)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="num2">Second Number</label>
                <input type="number" step="any" id="num2" name="num2"
                       value="<?= htmlspecialchars($num2) ?>" placeholder="Enter second number">
            </div>

            <button type="submit">Calculate</button>
        </form>

        <?php if ($error !== ''): ?>
            <div class="error-box"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($result !== null): ?>
            <div class="result-box">
                <div class="expr"><?= htmlspecialchars($num1) ?> <?= $symbol ?> <?= htmlspecialchars($num2) ?> =</div>
                <div class="value"><?= $result ?></div>
            </div>
        <?php endif; ?>

        <footer>INS3064 &bull; Exercise 2 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
