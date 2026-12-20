<?php
/**
 * INS3064 - Homework 02: Student Grade Calculator
 * Student: Nguyen Dao Bao Ngoc (23070617)
 */

// 1. Custom Functions
function calculateAverage(array $scores): float
{
    $total = 0;
    $count = count($scores);

    if ($count === 0) {
        return 0.0;
    }

    // Use a for loop to sum all scores (indexed array)
    for ($i = 0; $i < $count; $i++) {
        $total += $scores[$i];
    }

    return round($total / $count, 1);
}

function assignGrade(float $average): string
{
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

// 2. Student Data (Associative arrays containing indexed 'scores' arrays)
// Includes edge cases: perfect 100s, identical scores (boundary 90 -> A), and zero scores
$students = [
    ['name' => 'Nguyen Dao Bao Ngoc', 'scores' => [92, 88, 95, 90]],
    ['name' => 'Tran Minh Quan',      'scores' => [100, 100, 100, 100]], // Edge case: all 100s
    ['name' => 'Le Thi Thu Ha',       'scores' => [90, 90, 90, 90]],     // Edge case: identical scores & boundary 90
    ['name' => 'Pham Gia Huy',        'scores' => [78, 82, 75, 80]],
    ['name' => 'Doan Khanh Linh',     'scores' => [65, 70, 62, 68]],
    ['name' => 'Hoang Van Nam',       'scores' => [0, 45, 50, 30]],      // Edge case: includes a 0
];

// 3. Process Student Results
$results = [];
foreach ($students as $student) {
    $scores  = $student['scores'];
    $average = calculateAverage($scores);
    $highest = max($scores);
    $lowest  = min($scores);
    $grade   = assignGrade($average);

    $results[] = [
        'name'    => $student['name'],
        'scores'  => $scores,
        'average' => $average,
        'highest' => $highest,
        'lowest'  => $lowest,
        'grade'   => $grade,
    ];
}

// 4. Sort results by average score descending
usort($results, function ($a, $b) {
    return $b['average'] <=> $a['average'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator - INS3064</title>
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
            max-width: 920px;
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
            margin-bottom: 6px;
        }
        .subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 22px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }
        th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        th:nth-child(2),
        td:nth-child(2) {
            text-align: left;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        tbody tr:hover {
            background-color: #eff6ff;
        }
        .rank {
            font-weight: 700;
            color: #1e3a8a;
        }
        .name {
            font-weight: 600;
            color: #0f172a;
        }
        .grade-badge {
            display: inline-block;
            min-width: 34px;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 13px;
        }
        .grade-a { background: #dcfce7; color: #166534; }
        .grade-b { background: #dbeafe; color: #1e40af; }
        .grade-c { background: #fef3c7; color: #92400e; }
        .grade-d { background: #ffedd5; color: #9a3412; }
        .grade-f { background: #fee2e2; color: #991b1b; }
        footer {
            margin-top: 20px;
            font-size: 12px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Grade Calculator</h1>
        <p class="subtitle">INS3064 &bull; Homework 02 &bull; Sorted by Average Score (Descending)</p>

        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Name</th>
                    <th>Scores</th>
                    <th>Average</th>
                    <th>Highest</th>
                    <th>Lowest</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $index => $row): ?>
                    <?php
                    $gradeClass = match ($row['grade']) {
                        'A' => 'grade-a',
                        'B' => 'grade-b',
                        'C' => 'grade-c',
                        'D' => 'grade-d',
                        default => 'grade-f',
                    };
                    ?>
                    <tr>
                        <td class="rank"><?= $index + 1 ?></td>
                        <td class="name"><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= implode(', ', $row['scores']) ?></td>
                        <td><strong><?= number_format($row['average'], 1) ?></strong></td>
                        <td><?= $row['highest'] ?></td>
                        <td><?= $row['lowest'] ?></td>
                        <td>
                            <span class="grade-badge <?= $gradeClass ?>">
                                <?= $row['grade'] ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <footer>
            Created by Nguyen Dao Bao Ngoc (23070617) &bull; PHP Arrays, Functions, Loops &amp; usort()
        </footer>
    </div>
</body>
</html>
