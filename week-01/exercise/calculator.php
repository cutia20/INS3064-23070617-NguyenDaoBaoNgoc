<?php
// Exercise 3: Simple Calculator (Challenge)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Multimedia Design and Web Development

$num1 = 25;
$num2 = 7;

$add      = $num1 + $num2;
$subtract = $num1 - $num2;
$multiply = $num1 * $num2;
$divide   = ($num2 != 0) ? round($num1 / $num2, 2) : "Cannot divide by zero";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Calculator - INS3064</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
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
            margin-bottom: 18px;
        }
        .inputs {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        .input-box {
            flex: 1;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
        }
        .input-box span {
            display: block;
            font-size: 12px;
            color: #1e40af;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .input-box strong {
            font-size: 22px;
            color: #0f172a;
        }
        .result-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .result-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 15px;
        }
        .result-row .label {
            color: #475569;
            font-weight: 500;
        }
        .result-row .value {
            font-weight: 700;
            color: #2563eb;
            font-size: 16px;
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
        <h1>Simple Calculator</h1>

        <div class="inputs">
            <div class="input-box">
                <span>Number 1 ($num1)</span>
                <strong><?= $num1 ?></strong>
            </div>
            <div class="input-box">
                <span>Number 2 ($num2)</span>
                <strong><?= $num2 ?></strong>
            </div>
        </div>

        <div class="result-list">
            <div class="result-row">
                <span class="label">Addition (<?= $num1 ?> + <?= $num2 ?>)</span>
                <span class="value"><?= $add ?></span>
            </div>
            <div class="result-row">
                <span class="label">Subtraction (<?= $num1 ?> - <?= $num2 ?>)</span>
                <span class="value"><?= $subtract ?></span>
            </div>
            <div class="result-row">
                <span class="label">Multiplication (<?= $num1 ?> &times; <?= $num2 ?>)</span>
                <span class="value"><?= $multiply ?></span>
            </div>
            <div class="result-row">
                <span class="label">Division (<?= $num1 ?> &divide; <?= $num2 ?>)</span>
                <span class="value"><?= $divide ?></span>
            </div>
        </div>

        <footer>INS3064 &bull; Exercise 3 &bull; Nguyen Dao Bao Ngoc (23070617)</footer>
    </div>
</body>
</html>
