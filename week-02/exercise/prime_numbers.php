<?php
// Exercise 3: Find Prime Numbers (Challenge)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Session 02

$start = 1;
$end   = 100;

/**
 * Check whether a number is prime.
 * Returns true if prime, false otherwise.
 */
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    // Only need to check divisors up to sqrt($n)
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }

    return true;
}

// Collect all prime numbers from $start to $end
$primes = [];
for ($num = $start; $num <= $end; $num++) {
    if (isPrime($num)) {
        $primes[] = $num;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers (1–100) - INS3064</title>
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
            max-width: 720px;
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
            margin-bottom: 20px;
        }
        .summary {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 12px 16px;
            border-radius: 10px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .prime-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(56px, 1fr));
            gap: 10px;
        }
        .prime-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            font-weight: 700;
            font-size: 15px;
            text-align: center;
            padding: 10px 6px;
            border-radius: 10px;
        }
        footer {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            margin-top: 22px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Prime Numbers (<?= $start ?> to <?= $end ?>)</h1>
        <p class="subtitle">INS3064 &bull; Session 02 &bull; Exercise 3 &bull; Function <code>isPrime($n)</code></p>

        <div class="summary">
            Found <strong><?= count($primes) ?></strong> prime numbers between <?= $start ?> and <?= $end ?>.
        </div>

        <div class="prime-grid">
            <?php foreach ($primes as $p): ?>
                <div class="prime-box"><?= $p ?></div>
            <?php endforeach; ?>
        </div>

        <footer>
            Created by Nguyen Dao Bao Ngoc (23070617)
        </footer>
    </div>
</body>
</html>
