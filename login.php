<?php
session_start();
include_once __DIR__ . '/config/db.php';

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $error_message = "Incorrect password.";
        }
    } else {
        $error_message = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Book Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>

<div class="auth-container">
  <div class="auth-card fade-in">
    <div class="auth-header">
      <div class="auth-icon">
        <i class="fas fa-book-open"></i>
      </div>
      <h1 class="auth-title">Welcome Back</h1>
      <p class="auth-subtitle">Sign in to your Book Management System</p>
    </div>

    <?php if (!empty($error_message)): ?>
      <div class="alert-custom alert-error-custom">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= htmlspecialchars($error_message) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="" class="auth-form">
      <div class="form-group">
        <label class="form-label">
          <i class="fas fa-user me-2"></i>
          Username
        </label>
        <input type="text" name="username" class="form-input" placeholder="Enter your username" required>
      </div>

      <div class="form-group">
        <label class="form-label">
          <i class="fas fa-lock me-2"></i>
          Password
        </label>
        <input type="password" name="password" class="form-input" placeholder="Enter your password" required>
      </div>

      <button type="submit" class="btn-custom btn-primary-custom btn-full">
        <i class="fas fa-sign-in-alt me-2"></i>
        Sign In
      </button>
    </form>

    <div class="auth-footer">
      <p class="auth-link-text">
        Don't have an account? 
        <a href="register.php" class="auth-link">Create one here</a>
      </p>
    </div>
  </div>
</div>

</body>
</html>
