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
                <td>' . $row['id'] . '</td>
                <td>';
        if (!empty($row['cover_image'])) {
            echo '<img src="uploads/' . htmlspecialchars($row['cover_image']) . '" width="60" height="180" class="rounded shadow-sm">';
        } else {
            echo '<span class="text-muted">No Image</span>';
        }
        echo '</td>
                <td>' . htmlspecialchars($row['title']) . '</td>
                <td>' . htmlspecialchars($row['author']) . '</td>
                <td>' . htmlspecialchars($row['genre']) . '</td>
                <td>' . htmlspecialchars($row['year']) . '</td>
                <td>
                  <a href="edit_book.php?id=' . $row['id'] . '" class="btn btn-primary btn-sm">Edit</a>
                  <a href="delete_book.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this book?\');">Delete</a>
                </td>
              </tr>';
    }
} else {
    echo '<tr><td colspan="7" class="text-muted">No books found.</td></tr>';
}
?>
