<?php
session_start();

// Agar cart khali hai toh checkout par nahi aane dena
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: products.php");
    exit();
}

// Same price list jo cart.php mein thi
$products_info = [
    'turmeric' => ['name' => 'Turmeric Powder', 'price' => 180],
    'redchilli' => ['name' => 'Red Chilli Powder', 'price' => 220],
    'almonds' => ['name' => 'Almonds (Badam)', 'price' => 650],
    'cashews' => ['name' => 'Cashew Nuts (Kaju)', 'price' => 720],
    'raisins' => ['name' => 'Raisins (Kishmish)', 'price' => 300],
    'dates' => ['name' => 'Dates (Khajoor)', 'price' => 280]
];

$total_bill = 0;
foreach ($_SESSION['cart'] as $id => $val) {
    $total_bill += $products_info[$id]['price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | SpiceMart India</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; padding: 40px; }
        .checkout-container { max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; }
        
        .billing-card, .summary-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        
        h3 { border-bottom: 2px solid #e67e22; padding-bottom: 10px; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .total-row { border-top: 2px solid #eee; margin-top: 15px; padding-top: 15px; font-size: 20px; font-weight: bold; color: #27ae60; }
        
        .btn-order { background: #27ae60; color: white; width: 100%; padding: 15px; border: none; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 20px; }
        .btn-order:hover { background: #219150; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="checkout-container">
    <div class="billing-card">
        <h3><i class="fas fa-map-marker-alt"></i> Delivery Details</h3>
        <form action="confirm_order.php" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="9876543210" required>
            </div>
            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="address" rows="4" placeholder="House No, Street, City, Pincode" required></textarea>
            </div>
            <div class="form-group">
                <label>Payment Method</label>
                <div style="background: #f9f9f9; padding: 10px; border-radius: 5px; border: 1px dashed #e67e22;">
                    <input type="radio" checked> <b>Cash on Delivery (COD)</b>
                </div>
            </div>
            <button type="submit" class="btn-order">Confirm Order <i class="fas fa-check-circle"></i></button>
        </form>
    </div>

    <div class="summary-card">
        <h3>Order Summary</h3>
        <?php foreach ($_SESSION['cart'] as $id => $val): ?>
            <div class="summary-item">
                <span><?php echo $products_info[$id]['name']; ?></span>
                <span>₹<?php echo $products_info[$id]['price']; ?></span>
            </div>
        <?php endforeach; ?>
        
        <div class="summary-item" style="margin-top: 20px; color: #888;">
            <span>Delivery Charges</span>
            <span style="color: #27ae60;">FREE</span>
        </div>
        
        <div class="total-row">
            <span>Total Amount:</span>
            <span>₹<?php echo $total_bill; ?></span>
        </div>
        
        <p style="font-size: 12px; color: #999; margin-top: 20px;">
            *By confirming, you agree to buy these fresh products.
        </p>
    </div>
</div>

</body>
</html>