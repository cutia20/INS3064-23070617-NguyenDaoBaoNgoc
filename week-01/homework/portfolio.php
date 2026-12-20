<?php
/**
 * INS3064 - Homework 01: Personal Portfolio Page
 * Student: Nguyen Dao Bao Ngoc (23070617)
 */

// 1. Personal Information Variables
$fullName     = "Nguyen Dao Bao Ngoc";
$nickname     = "Jewel";
$studentId    = "23070617";
$university   = "International School - Vietnam National University, Hanoi (VNU-IS)";
$major        = "Management Information Systems (MIS)";
$location     = "Hanoi, Vietnam";
$email        = "ngoc.nguyen@student.vnu.edu.vn";
$bio          = "I am a fourth-year student majoring in Management Information Systems at VNU-IS. "
              . "I enjoy working on UX/UI design and web development to build practical, easy-to-use digital products. "
              . "Right now, I am focused on sharpening my technical skills and preparing for graduate studies in South Korea.";
$initials     = "BN"; // Used for the profile photo placeholder

// 2. Education History (at least 2 entries)
$education = [
    [
        "period"      => "2023 – Present",
        "institution" => "International School - VNU, Hanoi (VNU-IS)",
        "degree"      => "Bachelor of Management Information Systems (Fourth-year)",
        "note"        => "Focusing on web development, e-commerce, database design, and UX design."
    ],
    [
        "period"      => "2026",
        "institution" => "Coursera (Google)",
        "degree"      => "Google UX Design Professional Certificate",
        "note"        => "Completed specialization covering wireframing, prototyping in Figma, and usability testing."
    ],
];

// 3. Technical Skills (at least 4 entries with proficiency level)
$skills = [
    ["name" => "HTML5 / CSS3",        "level" => "Intermediate"],
    ["name" => "PHP & MySQL",         "level" => "Intermediate"],
    ["name" => "JavaScript",          "level" => "Beginner"],
    ["name" => "Figma (UI/UX Design)","level" => "Advanced"],
    ["name" => "WordPress / WooCommerce", "level" => "Intermediate"],
    ["name" => "Git & GitHub",        "level" => "Beginner"],
];

// 4. Hobbies & Interests (at least 3 entries)
$hobbies = [
    "🎬 Watching sci-fi, fantasy & Studio Ghibli movies",
    "🎵 Listening to music and learning guitar & piano",
    "🤝 Campus & community volunteering",
    "✈️ Traveling and exploring new cultures",
];

// 5. Dynamic Timestamp using PHP date()
date_default_timezone_set("Asia/Ho_Chi_Minh");
$lastUpdated = date("d M Y, H:i");

// Example of string concatenation and variable interpolation
$headerSubtitle = $major . " • Student ID: " . $studentId;
$footerNote     = "Portfolio of $fullName ($nickname) — INS3064 Web Development";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $fullName ?> — Portfolio</title>
    <style>
        /* Reset & Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
            line-height: 1.6;
            padding: 24px 16px;
        }
        .container {
            max-width: 820px;
            margin: 0 auto;
        }

        /* Header / Hero Card */
        header.hero {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #ffffff;
            padding: 36px 28px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 24px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.18);
            margin-bottom: 24px;
        }
        .avatar-placeholder {
            width: 96px;
            height: 96px;
            min-width: 96px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        header.hero h1 {
            font-size: 28px;
            margin-bottom: 4px;
        }
        header.hero .subtitle {
            font-size: 15px;
            opacity: 0.92;
            margin-bottom: 8px;
        }
        header.hero .meta {
            font-size: 13px;
            opacity: 0.85;
        }

        /* Card Sections */
        section.card {
            background: #ffffff;
            padding: 24px 28px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
            border: 1px solid #e2e8f0;
        }
        section.card h2 {
            font-size: 20px;
            color: #1e3a8a;
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid #eff6ff;
        }

        /* Education Items */
        .edu-item {
            margin-bottom: 14px;
            padding-left: 14px;
            border-left: 3px solid #2563eb;
        }
        .edu-item:last-child {
            margin-bottom: 0;
        }
        .edu-period {
            font-size: 13px;
            font-weight: 600;
            color: #2563eb;
        }
        .edu-school {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }
        .edu-degree {
            font-size: 14px;
            color: #334155;
        }
        .edu-note {
            font-size: 13px;
            color: #64748b;
        }

        /* Skills Grid */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }
        .skill-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .skill-name {
            font-weight: 600;
            font-size: 14px;
            color: #0f172a;
        }
        .badge {
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
        }
        .badge.advanced {
            background: #dcfce7;
            color: #166534;
        }
        .badge.intermediate {
            background: #dbeafe;
            color: #1e40af;
        }
        .badge.beginner {
            background: #fef3c7;
            color: #92400e;
        }

        /* Hobbies List */
        .hobbies-list {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 10px;
        }
        .hobbies-list li {
            background: #f8fafc;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 14px;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        /* Footer */
        footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 24px;
            padding: 12px;
        }
        footer .timestamp {
            font-weight: 600;
            color: #1e3a8a;
            margin-top: 4px;
        }

        /* Mobile Responsive */
        @media (max-width: 600px) {
            header.hero {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <header class="hero">
            <div class="avatar-placeholder" title="Profile Photo Placeholder">
                <?= $initials ?>
            </div>
            <div>
                <h1><?= $fullName ?></h1>
                <p class="subtitle"><?= $headerSubtitle ?></p>
                <p class="meta">📍 <?= $location ?> &nbsp;|&nbsp; ✉️ <?= $email ?></p>
            </div>
        </header>

        <main>
            <!-- About Me Section -->
            <section class="card">
                <h2>👋 About Me</h2>
                <p><?= $bio ?></p>
            </section>

            <!-- Education Section -->
            <section class="card">
                <h2>🎓 Education History</h2>
                <?php foreach ($education as $item): ?>
                    <div class="edu-item">
                        <div class="edu-period"><?= $item["period"] ?></div>
                        <div class="edu-school"><?= $item["institution"] ?></div>
                        <div class="edu-degree"><?= $item["degree"] ?></div>
                        <div class="edu-note"><?= $item["note"] ?></div>
                    </div>
                <?php endforeach; ?>
            </section>

            <!-- Technical Skills Section -->
            <section class="card">
                <h2>💻 Technical Skills</h2>
                <div class="skills-grid">
                    <?php foreach ($skills as $skill): ?>
                        <?php $levelClass = strtolower($skill["level"]); ?>
                        <div class="skill-box">
                            <span class="skill-name"><?= $skill["name"] ?></span>
                            <span class="badge <?= $levelClass ?>"><?= $skill["level"] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Hobbies & Interests Section -->
            <section class="card">
                <h2>✨ Hobbies &amp; Interests</h2>
                <ul class="hobbies-list">
                    <?php foreach ($hobbies as $hobby): ?>
                        <li><?= $hobby ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </main>

        <!-- Footer with Dynamic Timestamp -->
        <footer>
            <p><?= $footerNote ?></p>
            <p class="timestamp">Last updated: <?= $lastUpdated ?></p>
        </footer>
    </div>
</body>
</html>
