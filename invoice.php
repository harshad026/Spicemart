<?php
include "db.php";
$order_id = $_GET['order_id'];

// Database se data lana
$query = "SELECT * FROM orders WHERE id = '$order_id'";
$result = mysqli_query($conn, $query);
$order = mysqli_fetch_assoc($result);

if(!$order) { die("Order nahi mila!"); }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?php echo $order['id']; ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; background: #f9f9f9; padding: 30px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; background: #fff; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #e67e22; padding-bottom: 20px; }
        .title { color: #e67e22; font-size: 28px; font-weight: bold; }
        .details { margin-top: 30px; display: flex; justify-content: space-between; }
        .bill-table { width: 100%; margin-top: 40px; border-collapse: collapse; }
        .bill-table th { background: #f4f4f4; text-align: left; padding: 10px; border: 1px solid #ddd; }
        .bill-table td { padding: 10px; border: 1px solid #ddd; }
        .total-row { font-size: 20px; font-weight: bold; color: #27ae60; text-align: right; margin-top: 20px; }
        .print-btn { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        
        /* Print ke waqt button hide karne ke liye */
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="invoice-box" id="invoice">
    <div class="header">
        <div>
            <div class="title">SPICEMART INDIA</div>
            <p>Fresh & Pure Indian Spices</p>
        </div>
        <div style="text-align: right;">
            <p>Order ID: #<?php echo $order['id']; ?></p>
            <p>Date: <?php echo date('d M, Y', strtotime($order['order_date'])); ?></p>
        </div>
    </div>

    <div class="details">
        <div>
            <strong>Billed To:</strong><br>
            <?php echo $order['customer_name']; ?><br>
            <?php echo $order['phone']; ?>
        </div>
        <div style="text-align: right; max-width: 200px;">
            <strong>Shipping Address:</strong><br>
            <?php echo $order['address']; ?>
        </div>
    </div>

    <table class="bill-table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Status</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Spice/Nut Order Bundle</td>
                <td>Paid</td>
                <td>₹<?php echo $order['total_amount']; ?></td>
            </tr>
        </tbody>
    </table>

    <div class="total-row">
        Total Amount: ₹<?php echo $order['total_amount']; ?>
    </div>

    <hr style="margin-top: 50px; border: 0; border-top: 1px solid #eee;">
    <p style="text-align: center; color: #888;">Thank you for shopping with us!</p>
</div>

<div style="text-align: center; margin-top: 30px;" class="no-print">
    <button onclick="window.print()" class="print-btn">Download / Print Invoice</button>
    <br><br>
    <a href="index.php" style="color: #666; text-decoration: none;">← Back to Home</a>
</div>

</body>
</html>