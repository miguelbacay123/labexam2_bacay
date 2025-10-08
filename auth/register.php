<?php
session_start();
$error = '';

$conn = new mysqli("127.0.0.1", "root", "", "firstlab_bacay");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed);
            $stmt->execute();
            header("Location: login.php?registered=true");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { font-family: Arial; background: #f4f4f4; }
    .container { max-width: 400px; margin: 80px auto; background: #fff; padding: 32px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
    .error { background: #ffe6e6; color: #b00020; padding: 10px; border-radius: 8px; margin-bottom: 16px; text-align: center; }
    .link { text-align: center; margin-top: 20px; }
    .link a button { background-color: #007bff; color: white; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Sign Up</h2>
    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" required><br><br>
      <label>Email</label>
      <input type="email" name="email" required><br><br>
      <label>Password</label>
      <input type="password" name="password" required><br><br>
      <button type="submit"><i class="fas fa-user-plus"></i> Register</button>
    </form>
    <div class="link">
      <a href="login.php"><button><i class="fas fa-arrow-left"></i> Back to Login</button></a>
    </div>
  </div>
</body>
</html>
