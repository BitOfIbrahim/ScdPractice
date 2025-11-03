<?php
include_once __DIR__ . '/config/db.php';
require 'vendor/autoload.php'; // PHPMailer autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $year = $_POST['year'];



    // Insert into database
    if (!empty($title) && !empty($author) && !empty($genre) && !empty($year)) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, genre, year) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $author, $genre, $year);

        if ($stmt->execute()) {
            // ✅ Send Email Notification
            $mail = new PHPMailer(true);
            try {
                // Disable verbose debug by default. Set to 2 temporarily while debugging.
                $mail->SMTPDebug = 0;
                $mail->Debugoutput = 'html';

                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'mangiibrahim0@gmail.com'; // <-- REPLACE with your Gmail
                $mail->Password   = 'etgc vtjy mwuj iywj'; // <-- REPLACE with Gmail App Password
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('mangiibrahim0@gmail.com', 'Book Store');
                $mail->addAddress('mangiibrahim0@gmail.com', 'Admin'); // recipient email

                $mail->isHTML(true);
                $mail->Subject = 'New Book Added!';
                $mail->Body    = "
                    <h3>New Book Uploaded</h3>
                    <p><strong>Title:</strong> {$title}</p>
                    <p><strong>Author:</strong> {$author}</p>
                    <p><strong>Genre:</strong> {$genre}</p>
                    <p><strong>Year:</strong> {$year}</p>
                ";

                $mail->send();
                // Email sent successfully — redirect now
                header("Location: index.php");
                exit;
            } catch (Exception $e) {
                // Show the mailer error so you can debug. Do NOT leak this in production.
                echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
                // Don't redirect so you can see the error message in the browser.
            }
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Book - Book Management System</title>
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
        <i class="fas fa-plus"></i>
      </div>
      <div>
        <h1 class="page-title">Add New Book</h1>
        <p class="text-muted mb-0">Expand your collection with a new book entry</p>
      </div>
    </div>
  </div>

  <!-- Add Book Form -->
  <div class="form-container fade-in-delay">
    <div class="form-header">
      <h2 class="form-title">Book Details</h2>
      <p class="form-description">Fill in the information below to add a new book to your collection</p>
    </div>

    <form method="POST" action="" class="needs-validation" novalidate>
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
            value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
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
            value="<?= htmlspecialchars($_POST['author'] ?? '') ?>"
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
            value="<?= htmlspecialchars($_POST['genre'] ?? '') ?>"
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
            value="<?= htmlspecialchars($_POST['year'] ?? '') ?>"
          >
          <small class="form-text">Year when the book was published</small>
          <div class="invalid-feedback">Please provide a valid publication year.</div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-custom btn-success-custom">
          <i class="fas fa-plus me-2"></i>
          Add Book to Collection
        </button>
        <a href="index.php" class="btn-custom btn-outline-custom">
          <i class="fas fa-times me-2"></i>
          Cancel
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
