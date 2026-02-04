<?php
session_start();
include "db.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $products_info = [
        'turmeric' => 180, 'redchilli' => 220, 'almonds' => 650,
        'cashews' => 720, 'raisins' => 300, 'dates' => 280
    ];
    
    $total_bill = 0;
    if(isset($_SESSION['cart'])){
        foreach ($_SESSION['cart'] as $id => $val) {
            if(isset($products_info[$id])) {
                $total_bill += $products_info[$id];
            }
        }
    }

    $sql = "INSERT INTO orders (customer_name, phone, address, total_amount) 
            VALUES ('$name', '$phone', '$address', '$total_bill')";

    if (mysqli_query($conn, $sql)) {
        $order_id = mysqli_insert_id($conn); 
        unset($_SESSION['cart']); 
        $order_done = true;
    } else {
        die("Database Error: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed | SpiceMart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; text-align: center; padding: 50px; background: #f4f4f4; }
        .box { background: white; padding: 40px; border-radius: 10px; display: inline-block; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { color: #27ae60; }
        .btn { background: #e67e22; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin: 10px; border:none; cursor:pointer; }
        .btn-pdf { background: #e74c3c; }
    </style>
</head>
<body>
    <div class="box">
        <?php if(isset($order_done)): ?>
            <h1>✅ Order Placed!</h1>
            <p>Bhai, aapka order database mein save ho gaya hai.</p>
            <p>Total Bill: <b>₹<?php echo $total_bill; ?></b></p>
            
            <br>
            <a href="invoice.php?order_id=<?php echo $order_id; ?>" class="btn btn-pdf">
                <i class="fas fa-file-invoice"></i> View/Download Invoice
            </a>
            
            <br>
            <a href="index.php" class="btn">Back to Home</a>
        <?php else: ?>
            <h1>❌ Something went wrong</h1>
            <a href="checkout.php" class="btn">Go Back</a>
        <?php endif; ?>
    </div>
</body>
</html>