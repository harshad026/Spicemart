<?php

session_start();

include "db.php";



if(isset($_POST['login'])){

  $email = $_POST['email'];

  $password = $_POST['password'];



  $query = "SELECT * FROM users WHERE email='$email'";

  $result = mysqli_query($conn, $query);



  if(mysqli_num_rows($result) == 1){

    $user = mysqli_fetch_assoc($result);



    if(password_verify($password, $user['password'])){

      $_SESSION['user_name'] = $user['name'];

      header("Location: index.php");

      exit();

    } else {

      $error = "Wrong Password!";

    }

  } else {

    $error = "User not found!";

  }

}

?>



<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <title>User Login | SpiceMart India</title>



  <!-- ✅ CSS LINK -->

  <link rel="stylesheet" href="styles.css">

</head>



<body>



<div class="auth-container">

  <div class="auth-box">

    <h2>User Login</h2>



    <?php if(isset($error)): ?>

      <p style="color:red; text-align:center;"><?php echo $error; ?></p>

    <?php endif; ?>



    <form method="POST">

      <input type="email" name="email" placeholder="Email Address" required>

      <input type="password" name="password" placeholder="Password" required>



      <button type="submit" name="login">Login</button>

    </form>



    <div class="auth-links">

      New user? <a href="register.php">Create account</a>

    </div>



    <a href="index.php" class="back-home">← Back to Home</a>

  </div>

</div>



</body>

</html>