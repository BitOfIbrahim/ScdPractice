<?php
include_once __DIR__ . '/config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Book ID not provided.");
}

$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Error deleting record: " . $stmt->error;
}
?>
