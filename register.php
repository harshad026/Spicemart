<?php
include "db.php";

if(isset($_POST['register'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $query = "INSERT INTO users (name, email, password)
            VALUES ('$name', '$email', '$password')";

  if(mysqli_query($conn, $query)){
    header("Location: login.php");
    exit();
  } else {
    $error = "Email already exists!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Register | SpiceMart</title>

  <!-- ✅ SAME CSS FILE -->
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="auth-container">
  <div class="auth-box">
    <h2>Create Account</h2>
    <p class="subtitle">Join SpiceMart India 🌶️</p>

    <?php 
      if(isset($error)) {
        echo "<p class='error'>$error</p>";
      }
    ?>

    <form method="POST">
      <input type="text" name="name" placeholder="Full Name" required>

      <input type="email" name="email" placeholder="Email Address" required>

      <input type="password" name="password" placeholder="Password" required>

      <button type="submit" name="register">Register</button>
    </form>

    <div class="auth-links">
      Already have an account? <a href="login.php">Login</a>
    </div>

    <a href="index.php" class="back-home">← Back to Home</a>
  </div>
</div>

</body>
</html>
