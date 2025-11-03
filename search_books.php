<?php
session_start();
if (!isset($_SESSION['user'])) {
    exit('Unauthorized');
}

include 'config/db.php';

// Get search term
$search = isset($_POST['query']) ? $conn->real_escape_string($_POST['query']) : '';

// Fetch matching books
$sql = "SELECT * FROM books 
        WHERE title LIKE '%$search%' OR author LIKE '%$search%'
        ORDER BY id DESC";

$result = $conn->query($sql);

// Generate table rows
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<tr>
                <td><strong>' . $row['id'] . '</strong></td>
                <td><strong>' . htmlspecialchars($row['title']) . '</strong></td>
                <td>' . htmlspecialchars($row['author']) . '</td>
                <td><span class="badge bg-secondary">' . htmlspecialchars($row['genre']) . '</span></td>
                <td>' . htmlspecialchars($row['year']) . '</td>
                <td>
                  <div class="action-buttons">
                    <a href="edit_book.php?id=' . $row['id'] . '" 
                       class="btn-custom btn-primary-custom btn-sm-custom"
                       title="Edit Book">
                      <i class="fas fa-edit"></i>
                      Edit
                    </a>
                    <a href="delete_book.php?id=' . $row['id'] . '" 
                       class="btn-custom btn-danger-custom btn-sm-custom"
                       title="Delete Book"
                       onclick="return confirm(\'Are you sure you want to delete this book?\');">
                      <i class="fas fa-trash"></i>
                      Delete
                    </a>
                  </div>
                </td>
              </tr>';
    }
} else {
    echo '<tr>
            <td colspan="6" class="empty-state">
              <div class="empty-state-icon">🔍</div>
              <h5>No matching books found</h5>
              <p class="text-muted">Try adjusting your search terms</p>
            </td>
          </tr>';
}
?>
