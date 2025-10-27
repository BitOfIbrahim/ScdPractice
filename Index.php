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
  <title>Book Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1>📚 Book Management System</h1>
      <div>
        <span class="me-2 text-muted">Welcome, <?= htmlspecialchars($_SESSION['user']) ?></span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
      </div>
    </div>

    <!-- Add Book Button -->
    <div class="d-flex justify-content-end mb-3">
      <a href="add_book.php" class="btn btn-success">+ Add New Book</a>
    </div>

    <!-- Search Form -->
    <div class="mb-3">
      <input type="text" id="searchInput" class="form-control" placeholder="Search by title or author...">
    </div>

    <!-- Book Table -->
    <div class="card shadow-sm">
      <div class="card-body">
        <table class="table table-bordered table-striped text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Cover</th>
              <th>Title</th>
              <th>Author</th>
              <th>Genre</th>
              <th>Year</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td>
                    <?php if (!empty($row['cover_image'])): ?>
                      <img src="uploads/<?= htmlspecialchars($row['cover_image']) ?>" 
                           alt="Cover" width="60" height="180" class="rounded shadow-sm">
                    <?php else: ?>
                      <span class="text-muted">No Image</span>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($row['title']) ?></td>
                  <td><?= htmlspecialchars($row['author']) ?></td>
                  <td><?= htmlspecialchars($row['genre']) ?></td>
                  <td><?= htmlspecialchars($row['year']) ?></td>
                  <td>
                    <a href="edit_book.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="delete_book.php?id=<?= $row['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-muted">No books found. Click “Add New Book” to create one.</td>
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
            document.querySelector('table tbody').innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
    });
  </script>

</body>
</html>
