<?php
session_start(); // Start session to check login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Include database connection
include 'config/db.php';

// Fetch all books from database
$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>

  <div class="container py-5">
    <!-- Header Section -->
    <div class="header-container fade-in">
      <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
          <h1 class="header-title">
            <i class="fas fa-book-open me-3"></i>
            Book Management System
          </h1>
          <p class="text-muted mt-2 mb-0">Organize and manage your book collection efficiently</p>
        </div>
        <div class="welcome-section">
          <div class="user-avatar">
            <?= strtoupper(substr($_SESSION['user'], 0, 1)) ?>
          </div>
          <div>
            <div class="welcome-text">Welcome back,</div>
            <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>
          </div>
          <a href="logout.php" class="btn-custom btn-outline-custom">
            <i class="fas fa-sign-out-alt"></i>
            Logout
          </a>
        </div>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container fade-in-delay">
      <?php
      $total_books = $conn->query("SELECT COUNT(*) as count FROM books")->fetch_assoc()['count'];
      $total_authors = $conn->query("SELECT COUNT(DISTINCT author) as count FROM books")->fetch_assoc()['count'];
      $total_genres = $conn->query("SELECT COUNT(DISTINCT genre) as count FROM books")->fetch_assoc()['count'];
      ?>
      <div class="stat-card">
        <div class="stat-number"><?= $total_books ?></div>
        <div class="stat-label">Total Books</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $total_authors ?></div>
        <div class="stat-label">Authors</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $total_genres ?></div>
        <div class="stat-label">Genres</div>
      </div>
    </div>

    <!-- Action Bar -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div></div>
      <a href="add_book.php" class="btn-custom btn-success-custom">
        <i class="fas fa-plus"></i>
        Add New Book
      </a>
    </div>

    <!-- Search Section -->
    <div class="search-container fade-in">
      <div class="position-relative">
        <input type="text" id="searchInput" class="search-input" placeholder="Search by title, author, or genre...">
        <i class="fas fa-search search-icon"></i>
      </div>
    </div>

    <!-- Book Table -->
    <div class="table-container fade-in">
      <div class="table-header">
        <h3 class="table-title">
          <i class="fas fa-list me-2"></i>
          Your Book Collection
        </h3>
      </div>
      <div class="table-responsive">
        <table class="custom-table">
          <thead>
            <tr>
              <th><i class="fas fa-hashtag me-1"></i>ID</th>
              <th><i class="fas fa-book me-1"></i>Title</th>
              <th><i class="fas fa-user me-1"></i>Author</th>
              <th><i class="fas fa-tags me-1"></i>Genre</th>
              <th><i class="fas fa-calendar me-1"></i>Year</th>
              <th><i class="fas fa-cog me-1"></i>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><strong><?= $row['id'] ?></strong></td>
                  <td>
                    <strong><?= htmlspecialchars($row['title']) ?></strong>
                  </td>
                  <td><?= htmlspecialchars($row['author']) ?></td>
                  <td>
                    <span class="badge bg-secondary"><?= htmlspecialchars($row['genre']) ?></span>
                  </td>
                  <td><?= htmlspecialchars($row['year']) ?></td>
                  <td>
                    <div class="action-buttons">
                      <a href="edit_book.php?id=<?= $row['id'] ?>" 
                         class="btn-custom btn-primary-custom btn-sm-custom"
                         title="Edit Book">
                        <i class="fas fa-edit"></i>
                        Edit
                      </a>
                      <a href="delete_book.php?id=<?= $row['id'] ?>" 
                         class="btn-custom btn-danger-custom btn-sm-custom"
                         title="Delete Book"
                         onclick="return confirm('Are you sure you want to delete this book?');">
                        <i class="fas fa-trash"></i>
                        Delete
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="empty-state">
                  <div class="empty-state-icon">📚</div>
                  <h5>No books found</h5>
                  <p class="text-muted">Start building your collection by adding your first book!</p>
                  <a href="add_book.php" class="btn-custom btn-success-custom mt-2">
                    <i class="fas fa-plus"></i>
                    Add Your First Book
                  </a>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- AJAX Search Script -->
  <script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let query = this.value;

        fetch('search_books.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'query=' + encodeURIComponent(query)
        })
        .then(response => response.text())
        .then(data => {
            document.querySelector('.custom-table tbody').innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
    });
  </script>

</body>
</html>
