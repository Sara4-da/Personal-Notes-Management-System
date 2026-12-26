<?php

require_once __DIR__ . "/config/datab.php";

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index1.php");
    exit;
}

// Get note ID
$id = $_POST['id'] ?? null;

// Validate ID
if (!$id || !filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    die("Invalid note ID.");
}

// Delete note from database
$sql = "DELETE FROM note WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

// Return to dashboard
header("Location: index1.php");
exit;

?>
