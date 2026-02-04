<?php
include "db.php"; 
$status_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Data capture safely
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 2. Table create logic (if not exists)
    $createTable = "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(100),
        message TEXT,
        date_sent TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $createTable);

    // 3. Data Insert query
    $query = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $query)) {
        // Redirection fix: window.location.pathname se ye usi page pe reload hoga bina error ke
        echo "<script>
                alert('Message Received! Database mein save ho gaya. ✅'); 
                window.location.href = window.location.pathname; 
              </script>";
        exit();
    } else {
        $status_msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | SpiceMart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; color: #e67e22; }
        .container { display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 20px; }
        .contact-card { background: white; padding: 35px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 420px; }
        .contact-card h2 { text-align: center; color: #2c3e50; margin-bottom: 25px; }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; font-size: 15px; }
        input:focus, textarea:focus { outline: none; border-color: #e67e22; box-shadow: 0 0 8px rgba(230,126,34,0.2); }
        .btn { background: #27ae60; color: white; border: none; padding: 14px; width: 100%; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s; margin-top: 10px; }
        .btn:hover { background: #219150; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(39,174,96,0.3); }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; font-size: 14px; transition: 0.2s; }
        .back-link:hover { color: #e67e22; }
    </style>
</head>
<body>

<div class="header">
    <h1><i class="fas fa-pepper-hot"></i> SpiceMart Support</h1>
</div>

<div class="container">
    <div class="contact-card">
        <h2>Get in Touch</h2>
        
        <?php if($status_msg): ?>
            <p style="color:red; background:#ffebeb; padding:10px; border-radius:5px; font-size:14px; border-left: 5px solid red;"><?php echo $status_msg; ?></p>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <textarea name="message" rows="5" placeholder="Tell us what you need..." required></textarea>
            <button type="submit" class="btn">Send Message <i class="fas fa-paper-plane"></i></button>
        </form>
        
        <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home Page</a>
    </div>
</div>

</body>
</html>