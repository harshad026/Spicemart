<?php
session_start();

// Products ka data (Price calculate karne ke liye)
$products_info = [
    'turmeric' => ['name' => 'Turmeric Powder', 'price' => 180],
    'redchilli' => ['name' => 'Red Chilli Powder', 'price' => 220],
    'almonds' => ['name' => 'Almonds (Badam)', 'price' => 650],
    'cashews' => ['name' => 'Cashew Nuts (Kaju)', 'price' => 720],
    'raisins' => ['name' => 'Raisins (Kishmish)', 'price' => 300],
    'dates' => ['name' => 'Dates (Khajoor)', 'price' => 280]
];

// Item remove karne ka logic
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

$total_bill = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart | SpiceMart India</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .cart-container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        h2 { border-bottom: 2px solid #e67e22; padding-bottom: 10px; color: #2c3e50; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #eee; }
        .item-info h4 { margin: 0; color: #333; }
        .item-info p { margin: 5px 0 0; color: #e67e22; font-weight: bold; }
        .remove-btn { color: #e74c3c; text-decoration: none; font-size: 14px; font-weight: bold; }
        .total-section { margin-top: 30px; text-align: right; padding-top: 20px; border-top: 2px solid #2c3e50; }
        .total-price { font-size: 24px; color: #27ae60; font-weight: 800; }
        
        /* Button Style */
        .btn-checkout { 
            background: #e67e22; color: white; padding: 15px 30px; border: none; 
            border-radius: 8px; cursor: pointer; font-size: 18px; font-weight: bold; 
            margin-top: 20px; transition: 0.3s; width: 100%; display: inline-block;
            text-align: center; text-decoration: none;
        }
        .btn-checkout:hover { background: #d35400; transform: translateY(-2px); }
        
        .empty-cart { text-align: center; padding: 50px; }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #34495e; font-weight: bold; }
    </style>
</head>
<body>

<div class="cart-container">
    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
    <h2><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h2>

    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
        <?php foreach ($_SESSION['cart'] as $id => $val): 
            // Check kar rahe hain ki kya item hamari list mein hai
            if(isset($products_info[$id])):
                $name = $products_info[$id]['name'];
                $price = $products_info[$id]['price'];
                $total_bill += $price;
        ?>
            <div class="cart-item">
                <div class="item-info">
                    <h4><?php echo $name; ?></h4>
                    <p>₹<?php echo $price; ?></p>
                </div>
                <a href="cart.php?remove=<?php echo $id; ?>" class="remove-btn"><i class="fas fa-trash"></i> Remove</a>
            </div>
        <?php endif; endforeach; ?>

        <div class="total-section">
            <p style="font-size: 18px; margin: 0;">Grand Total:</p>
            <span class="total-price">₹<?php echo $total_bill; ?></span>
            <br>
            
            <a href="checkout.php" style="text-decoration: none;">
                <button type="button" class="btn-checkout">
                    Proceed to Checkout <i class="fas fa-arrow-right"></i>
                </button>
            </a>
        </div>

    <?php else: ?>
        <div class="empty-cart">
            <i class="fas fa-cart-arrow-down" style="font-size: 50px; color: #ccc;"></i>
            <p style="color: #888; font-size: 18px;">Aapka cart khaali hai!</p>
            <a href="products.php" style="color: #e67e22; font-weight: bold;">Abhi shopping karein</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>