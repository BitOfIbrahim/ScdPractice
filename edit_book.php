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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Book - Book Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
  <!-- Back Navigation -->
  <a href="index.php" class="back-link fade-in">
    <i class="fas fa-arrow-left me-2"></i>
    Back to Dashboard
  </a>

  <!-- Page Header -->
  <div class="page-header fade-in">
    <div class="d-flex align-items-center">
      <div class="page-icon">
        <i class="fas fa-edit"></i>
      </div>
      <div>
        <h1 class="page-title">Edit Book</h1>
        <p class="text-muted mb-0">Update the information for "<?= htmlspecialchars($book['title']) ?>"</p>
      </div>
    </div>
  </div>

  <!-- Edit Book Form -->
  <div class="form-container fade-in-delay">
    <div class="form-header">
      <h2 class="form-title">Update Book Details</h2>
      <p class="form-description">Modify the information below to update this book in your collection</p>
    </div>

    <form method="POST" class="needs-validation" novalidate>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-book me-2"></i>
            Book Title
          </label>
          <input 
            type="text" 
            name="title" 
            class="form-input" 
            placeholder="Enter the book title" 
            required
            value="<?= htmlspecialchars($book['title']) ?>"
          >
          <div class="invalid-feedback">Please provide a book title.</div>
        </div>

        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-user me-2"></i>
            Author Name
          </label>
          <input 
            type="text" 
            name="author" 
            class="form-input" 
            placeholder="Enter the author's name" 
            required
            value="<?= htmlspecialchars($book['author']) ?>"
          >
          <div class="invalid-feedback">Please provide the author's name.</div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-tags me-2"></i>
            Genre
          </label>
          <input 
            type="text" 
            name="genre" 
            class="form-input" 
            placeholder="e.g., Fiction, Non-fiction, Mystery" 
            required
            value="<?= htmlspecialchars($book['genre']) ?>"
          >
          <small class="form-text">What category does this book belong to?</small>
          <div class="invalid-feedback">Please specify the book genre.</div>
        </div>

        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-calendar me-2"></i>
            Publication Year
          </label>
          <input 
            type="number" 
            name="year" 
            class="form-input" 
            placeholder="e.g., 2023" 
            min="1000" 
            max="<?= date('Y') ?>" 
            required
            value="<?= htmlspecialchars($book['year']) ?>"
          >
          <small class="form-text">Year when the book was published</small>
          <div class="invalid-feedback">Please provide a valid publication year.</div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-custom btn-primary-custom">
          <i class="fas fa-save me-2"></i>
          Update Book
        </button>
        <a href="index.php" class="btn-custom btn-outline-custom">
          <i class="fas fa-times me-2"></i>
          Cancel
        </a>
        <a href="delete_book.php?id=<?= $book['id'] ?>" 
           class="btn-custom btn-danger-custom"
           onclick="return confirm('Are you sure you want to delete this book? This action cannot be undone.');">
          <i class="fas fa-trash me-2"></i>
          Delete Book
        </a>
      </div>
    </form>
  </div>
</div>

<script>
// Form validation
(function() {
  'use strict';
  window.addEventListener('load', function() {
    var forms = document.getElementsByClassName('needs-validation');
    var validation = Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();
</script>

</body>
</html>
