<?php
include_once __DIR__ . '/config/db.php';

$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    if (!empty($username) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (strlen($password) >= 6) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Check if username already exists
                $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
                $check_stmt->bind_param("s", $username);
                $check_stmt->execute();
                $result = $check_stmt->get_result();
                
                if ($result->num_rows === 0) {
                    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                    $stmt->bind_param("ss", $username, $hashed_password);
                    if ($stmt->execute()) {
                        $success_message = "Account created successfully! You can now login.";
                    } else {
                        $error_message = "Registration failed. Please try again.";
                    }
                } else {
                    $error_message = "Username already exists. Please choose a different username.";
                }
            } else {
                $error_message = "Password must be at least 6 characters long.";
            }
        } else {
            $error_message = "Passwords do not match.";
        }
    } else {
        $error_message = "Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Book Management System</title>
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
        <i class="fas fa-user-plus"></i>
      </div>
      <h1 class="auth-title">Create Account</h1>
      <p class="auth-subtitle">Join the Book Management System today</p>
    </div>

    <?php if (!empty($success_message)): ?>
      <div class="alert-custom alert-success-custom">
        <i class="fas fa-check-circle me-2"></i>
        <?= htmlspecialchars($success_message) ?>
        <div class="mt-2">
          <a href="login.php" class="btn-custom btn-primary-custom btn-sm-custom">
            <i class="fas fa-sign-in-alt me-1"></i>
            Go to Login
          </a>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
      <div class="alert-custom alert-error-custom">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= htmlspecialchars($error_message) ?>
      </div>
    <?php endif; ?>

    <?php if (empty($success_message)): ?>
    <form method="POST" action="" class="auth-form">
      <div class="form-group">
        <label class="form-label">
          <i class="fas fa-user me-2"></i>
          Username
        </label>
        <input type="text" name="username" class="form-input" placeholder="Choose a username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        <small class="form-text">Username must be unique and at least 3 characters long.</small>
      </div>

      <div class="form-group">
        <label class="form-label">
          <i class="fas fa-lock me-2"></i>
          Password
        </label>
        <input type="password" name="password" class="form-input" placeholder="Create a password" required>
        <small class="form-text">Password must be at least 6 characters long.</small>
      </div>

      <div class="form-group">
        <label class="form-label">
          <i class="fas fa-lock me-2"></i>
          Confirm Password
        </label>
        <input type="password" name="confirm_password" class="form-input" placeholder="Confirm your password" required>
      </div>

      <button type="submit" class="btn-custom btn-success-custom btn-full">
        <i class="fas fa-user-plus me-2"></i>
        Create Account
      </button>
    </form>
    <?php endif; ?>

    <div class="auth-footer">
      <p class="auth-link-text">
        Already have an account? 
        <a href="login.php" class="auth-link">Sign in here</a>
      </p>
    </div>
  </div>
</div>

</body>
</html>
