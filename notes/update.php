<?php

require_once __DIR__ . "/config/datab.php";

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index1.php");
    exit;
}

// Get data from the form
$id = $_POST['id'] ?? null;
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

// Validate data
if (!$id || $title === '' || $content === '') {
    die("All fields are required.");
}

// Update note in database
$sql = "UPDATE note
        SET title = :title,
            content = :content
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':title' => $title,
    ':content' => $content,
    ':id' => $id
]);

// Return to dashboard
header("Location: index1.php");
exit;

?>
