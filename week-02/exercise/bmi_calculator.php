<?php
// Exercise 1: BMI Calculator
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 02

$height = 1.70; // meters
$weight = 65;   // kg

// Calculate BMI = weight / (height ^ 2)
$bmi = ($height > 0) ? round($weight / ($height * $height), 1) : 0;

// Assessment based on BMI value
if ($bmi < 18.5) {
    $assessment = "Underweight";
    $badgeClass = "badge-under";
} elseif ($bmi <= 24.9) {
    $assessment = "Normal";
    $badgeClass = "badge-normal";
} elseif ($bmi <= 29.9) {
    $assessment = "Overweight";
    $badgeClass = "badge-over";
} else {
    $assessment = "Obese";
    $badgeClass = "badge-obese";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator - INS3064</title>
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
            max-width: 400px;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            text-align: center;
        }
        h1 {
            font-size: 22px;
            color: #1e3a8a;
            margin-bottom: 18px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .bmi-result {
            margin: 20px 0 14px;
            padding: 18px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
        }
        .bmi-result .label {
            font-size: 13px;
            color: #1e40af;
            font-weight: 600;
        }
        .bmi-result .number {
            font-size: 36px;
            font-weight: 800;
            color: #1e3a8a;
            margin: 4px 0 8px;
        }
        .badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }
        .badge-under  { background: #dbeafe; color: #1e40af; }
        .badge-normal { background: #dcfce7; color: #166534; }
        .badge-over   { background: #fef3c7; color: #92400e; }
        .badge-obese  { background: #fee2e2; color: #991b1b; }
        footer {
            font-size: 12px;
            color: #64748b;
            margin-top: 12px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>BMI Calculator</h1>

        <div class="info-row">
            <span>Height</span>
            <strong><?= $height ?> m</strong>
        </div>
        <div class="info-row">
            <span>Weight</span>
            <strong><?= $weight ?> kg</strong>
        </div>

        <div class="bmi-result">
            <div class="label">Your BMI</div>
            <div class="number"><?= number_format($bmi, 1) ?></div>
            <span class="badge <?= $badgeClass ?>"><?= $assessment ?></span>
        </div>

        <footer>INS3064 &bull; Session 02 &bull; Exercise 1</footer>
    </div>
</body>
</html>
