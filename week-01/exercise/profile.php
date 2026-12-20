<?php
// Exercise 2: Personal Profile Page (Step 1 - Data and plain HTML only)
// Author: Nguyen Dao Bao Ngoc (23070617)
// Course: INS3064 - Multimedia Design and Web Development

date_default_timezone_set("Asia/Ho_Chi_Minh");

$fullName  = "Nguyen Dao Bao Ngoc";
$studentId = "23070617";
$class     = "INS3064";
$email     = "ngoc.nguyen@student.vnu.edu.vn";
$now       = date("d M Y, H:i:s");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Personal Profile - <?= $fullName ?></title>
</head>
<body>
    <h1>Personal Profile</h1>
    <p><strong>Full Name:</strong> <?= $fullName ?></p>
    <p><strong>Student ID:</strong> <?= $studentId ?></p>
    <p><strong>Class:</strong> <?= $class ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Current Date &amp; Time:</strong> <?= $now ?></p>
</body>
</html>
