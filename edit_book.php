<?php
include_once __DIR__ . '/config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Book ID not provided.");
}

$result = $conn->query("SELECT * FROM books WHERE id = $id");
$book = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, year=?, genre=? WHERE id=?");
    $stmt->bind_param("ssisi", $title, $author, $year, $genre, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating record: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Book</title>
</head>
<body>
  <h2>Edit Book</h2>

  <form method="POST">
    <label>Title:</label>
    <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required><br><br>

    <label>Author:</label>
    <input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required><br><br>

    <label>Year:</label>
    <input type="number" name="year" value="<?php echo htmlspecialchars($book['year']); ?>" required><br><br>

    <label>Genre:</label>
    <input type="text" name="genre" value="<?php echo htmlspecialchars($book['genre']); ?>" required><br><br>

    <button type="submit">Update Book</button>
  </form>

  <p><a href="index.php">Back to List</a></p>
</body>
</html>
