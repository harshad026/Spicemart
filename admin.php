<?php
session_start();
include "db.php";

// Database Stats
$total_pro = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$total_ord = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$total_rev = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders"))['total'];

// Dummy Stats
$total_cats = 8; $delivered = 9; $pending = 22; $feedbacks = 3;

// Product Logic (Add/Delete)
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $category = $_POST['category'];
    mysqli_query($conn, "INSERT INTO products (name, price, image, category) VALUES ('$name', '$price', '$image', '$category')");
    header("Location: admin.php"); exit();
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: admin.php"); exit();
}

// Data Fetching
$products = mysqli_query($conn, "SELECT * FROM products");
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SpiceMart Admin Pro</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: #2c3e50; color: white; padding: 20px; position: fixed; height: 100%; }
        .content { margin-left: 260px; flex: 1; padding: 30px; background: #f4f7f6; }
        .card { background: white; padding: 25px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .sidebar h2 { color: #e67e22; margin-bottom: 30px; font-size: 1.5rem; }
        .sidebar a { display: block; color: #ecf0f1; text-decoration: none; padding: 12px 0; border-bottom: 1px solid #34495e; transition: 0.3s; scroll-behavior: smooth; }
        .sidebar a:hover { color: #e67e22; padding-left: 10px; }
        
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-add { background: #27ae60; color: white; border: none; padding: 12px; cursor: pointer; width: 100%; border-radius: 6px; font-weight: bold; }
        .btn-del { background: #e74c3c; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.85rem; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #333; font-weight: 600; }

        .grid-container { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 30px; }
        .stat-card { background: #fff; padding: 15px; border-radius: 8px; display: flex; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-left: 4px solid #ddd; }
        .stat-card.blue { border-left-color: #4099ff; }
        .stat-card.pink { border-left-color: #ff5370; }
        .stat-card.yellow { border-left-color: #ffb64d; }
        .icon-box { width: 40px; height: 40px; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: #fff; margin-right: 12px; }
        .info { flex: 1; text-align: right; }
        .info span { font-size: 11px; color: #888; display: block; }
        .info h4 { margin: 2px 0; font-size: 18px; }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <div class="sidebar">
        <h2><i class="fas fa-pepper-hot"></i> SpiceMart Admin</h2>
        <a href="#inventory"><i class="fas fa-box"></i> Manage Inventory</a>
        <a href="#orders"><i class="fas fa-shopping-basket"></i> Customer Orders</a>
        <a href="index.php"><i class="fas fa-eye"></i> View Website</a>
        <a href="logout.php" style="color: #e74c3c; margin-top: 50px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <div class="grid-container">
            <div class="stat-card blue"><div class="icon-box" style="background:#4099ff"><i class="fas fa-list"></i></div><div class="info"><span>Categories</span><h4><?php echo $total_cats; ?></h4></div></div>
            <div class="stat-card pink"><div class="icon-box" style="background:#ff5370"><i class="fas fa-cube"></i></div><div class="info"><span>Products</span><h4><?php echo $total_pro; ?></h4></div></div>
            <div class="stat-card blue"><div class="icon-box" style="background:#4099ff"><i class="fas fa-shopping-cart"></i></div><div class="info"><span>Total Orders</span><h4><?php echo $total_ord; ?></h4></div></div>
            <div class="stat-card yellow"><div class="icon-box" style="background:#ffb64d"><i class="fas fa-check"></i></div><div class="info"><span>Delivered</span><h4><?php echo $delivered; ?></h4></div></div>
            <div class="stat-card pink"><div class="icon-box" style="background:#ff5370"><i class="fas fa-clock"></i></div><div class="info"><span>Pending</span><h4><?php echo $pending; ?></h4></div></div>
            <div class="stat-card blue"><div class="icon-box" style="background:#4099ff"><i class="fas fa-users"></i></div><div class="info"><span>Users</span><h4><?php echo $total_users; ?></h4></div></div>
            <div class="stat-card pink"><div class="icon-box" style="background:#ff5370"><i class="fas fa-wallet"></i></div><div class="info"><span>Sold Amt</span><h4>₹<?php echo $total_rev ? $total_rev : '0'; ?></h4></div></div>
            <div class="stat-card yellow"><div class="icon-box" style="background:#ffb64d"><i class="fas fa-comment"></i></div><div class="info"><span>Feedback</span><h4><?php echo $feedbacks; ?></h4></div></div>
        </div>

        <div class="card" id="inventory">
            <h3>Add New Product</h3>
            <form method="POST">
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="number" name="price" placeholder="Price" required>
                <input type="text" name="image" placeholder="Image URL" required>
                <select name="category">
                    <option value="spices">Spices</option>
                    <option value="dryfruits">Dry Fruits</option>
                    <option value="nuts">Nuts</option>
                </select>
                <button type="submit" name="add_product" class="btn-add">Add Product</button>
            </form>
        </div>

        <div class="card">
            <h3>Inventory List</h3>
            <table>
                <thead><tr><th>Image</th><th>Name</th><th>Price</th><th>Action</th></tr></thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($products)) { ?>
                    <tr>
                        <td><img src="<?php echo $row['image']; ?>" width="45"></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>₹<?php echo $row['price']; ?></td>
                        <td><a href="admin.php?delete=<?php echo $row['id']; ?>" class="btn-del">Delete</a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="card" id="orders">
            <h3><i class="fas fa-shopping-basket"></i> Customer Orders</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Total</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($orders) > 0) {
                        while($order = mysqli_fetch_assoc($orders)) { ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><strong><?php echo $order['customer_name']; ?></strong><br><?php echo $order['phone']; ?></td>
                            <td><?php echo $order['address']; ?></td>
                            <td style="color:#27ae60; font-weight:bold;">₹<?php echo $order['total_amount']; ?></td>
                            <td><?php echo date('d M, Y', strtotime($order['order_date'])); ?></td>
                        </tr>
                    <?php } } else { ?>
                        <tr><td colspan="5" style="text-align:center;">Abhi koi order nahi hai.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>