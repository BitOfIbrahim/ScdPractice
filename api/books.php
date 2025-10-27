<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Allow all origins for now
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once __DIR__ . '/../config/db.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Get ID from query string if provided (e.g., api/books.php?id=1)
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

switch ($method) {
    case 'GET':
        if ($id) {
            // Fetch single book
            $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $book = $result->fetch_assoc();
            echo json_encode($book ?: []);
        } else {
            // Fetch all books
            $result = $conn->query("SELECT * FROM books ORDER BY id DESC");
            $books = $result->fetch_all(MYSQLI_ASSOC);
            echo json_encode($books);
        }
        break;

    case 'POST':
        // Add new book
        $data = json_decode(file_get_contents('php://input'), true);
        if (!empty($data['title']) && !empty($data['author']) && !empty($data['genre']) && !empty($data['year'])) {
            $stmt = $conn->prepare("INSERT INTO books (title, author, genre, year) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $data['title'], $data['author'], $data['genre'], $data['year']);
            if ($stmt->execute()) {
                echo json_encode(["message" => "Book added successfully", "id" => $stmt->insert_id]);
            } else {
                http_response_code(500);
                echo json_encode(["error" => $stmt->error]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Missing fields"]);
        }
        break;

    case 'PUT':
        // Update book
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "Book ID required"]);
            exit;
        }
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $conn->prepare("UPDATE books SET title=?, author=?, genre=?, year=? WHERE id=?");
        $stmt->bind_param("sssii", $data['title'], $data['author'], $data['genre'], $data['year'], $id);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Book updated successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => $stmt->error]);
        }
        break;

    case 'DELETE':
        // Delete book
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "Book ID required"]);
            exit;
        }
        $stmt = $conn->prepare("DELETE FROM books WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Book deleted successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => $stmt->error]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
        break;
}
