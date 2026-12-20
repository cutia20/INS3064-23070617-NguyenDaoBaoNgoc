<?php
// Exercise 2: Print Multiplication Table
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 02

$start = 2; // Start table
$end   = 9; // End table
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table (2–9) - INS3064</title>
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
            padding: 36px 16px;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
        }
        h1 {
            font-size: 24px;
            color: #1e3a8a;
            text-align: center;
            margin-bottom: 6px;
        }
        .subtitle {
            font-size: 14px;
            color: #64748b;
            text-align: center;
            margin-bottom: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #e2e8f0;
            padding: 10px 8px;
            text-align: center;
        }
        th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: 600;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        tbody tr:hover {
            background-color: #eff6ff;
        }
        td.row-header {
            background-color: #dbeafe;
            color: #1e3a8a;
            font-weight: 700;
        }
        footer {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Multiplication Table (<?= $start ?> to <?= $end ?>)</h1>
        <p class="subtitle">INS3064 &bull; Session 02 &bull; Exercise 2 &bull; Nested Loops</p>

        <table>
            <thead>
                <tr>
                    <th>&times;</th>
                    <?php for ($col = $start; $col <= $end; $col++): ?>
                        <th>Table <?= $col ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php for ($row = 1; $row <= 10; $row++): ?>
                    <tr>
                        <td class="row-header"><?= $row ?></td>
                        <?php for ($col = $start; $col <= $end; $col++): ?>
                            <td><?= $col ?> &times; <?= $row ?> = <strong><?= $col * $row ?></strong></td>
                        <?php endfor; ?>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <footer>
            Created by Nguyen Dao Bao Ngoc (23070617)
        </footer>
    </div>
</body>
</html>
