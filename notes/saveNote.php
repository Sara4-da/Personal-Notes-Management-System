<?php

require_once __DIR__ . "/config/datab.php";

// Get data from the form
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$category = trim($_POST['category'] ?? '');

// Validate data
if ($title === '' || $content === '' || $category === '') {
    die("All fields are required.");
}

// Check category
$allowedCategories = [
    'University',
    'Personal',
    'Work',
    'Exams'
];

if (!in_array($category, $allowedCategories, true)) {
    die("Invalid category.");
}

// Insert note into database
$sql = "INSERT INTO note (title, content, category)
        VALUES (:title, :content, :category)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':title' => $title,
    ':content' => $content,
    ':category' => $category
]);

// Return to dashboard
header("Location: index1.php");
exit;

?>