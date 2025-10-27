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

    $coverImage = null;

    // Handle file upload
    if (!empty($_FILES['cover_image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $newName = uniqid('book_', true) . '.' . $ext;
            $uploadPath = 'uploads/' . $newName;

            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadPath)) {
                $coverImage = $uploadPath;
            } else {
                echo "❌ Failed to upload file.";
            }
        } else {
            echo "❌ Invalid file type. Only JPG, JPEG, and PNG are allowed.";
        }
    }

    // Insert into database
    if (!empty($title) && !empty($author) && !empty($genre) && !empty($year)) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, genre, year, cover_image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $title, $author, $genre, $year, $coverImage);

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

                // Attach book cover if uploaded
                if ($coverImage) {
                    $mail->addAttachment($coverImage);
                }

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
  <title>Add Book</title>
</head>
<body>
  <h2>Add New Book</h2>
  <form method="POST" action="" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" required><br><br>

    <label>Author:</label>
    <input type="text" name="author" required><br><br>

    <label>Genre:</label>
    <input type="text" name="genre" required><br><br>

    <label>Year:</label>
    <input type="number" name="year" required><br><br>

    <label>Book Cover:</label>
    <input type="file" name="cover_image" accept=".jpg, .jpeg, .png"><br><br>

    <button type="submit">Add Book</button>
  </form>

  <p><a href="index.php">Back to List</a></p>
</body>
</html>
