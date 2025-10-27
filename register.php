<?php
include_once __DIR__ . '/config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed_password);
        if ($stmt->execute()) {
            echo "User registered successfully. <a href='login.php'>Login here</a>";
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Please fill all fields.";
    }
}
?>

<form method="POST" action="">
  <h2>Register</h2>
  <input type="text" name="username" placeholder="Username" required><br><br>
  <input type="password" name="password" placeholder="Password" required><br><br>
  <button type="submit">Register</button>
</form>

<p><a href="login.php">Already have an account? Login</a></p>
