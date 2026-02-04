<?php 
session_start(); 

// Cart logic for Dry Fruits
if (isset($_GET['action'])) {
    $item_id = $_GET['item']; 
    
    if ($_GET['action'] == 'add') {
        $_SESSION['cart'][$item_id] = true; 
    } elseif ($_GET['action'] == 'remove') {
        unset($_SESSION['cart'][$item_id]);
    }
    
    // Wapas dryfruits.php par bhej do taki URL clean rahe
    header("Location: dryfruits.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dry Fruits | SpiceMart India</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    /* Professional Layout */
    .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px; padding: 20px; }
    .card { border: 1px solid #eee; padding: 15px; border-radius: 15px; text-align: center; background: white; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
    .card img { width: 100%; height: 160px; object-fit: cover; border-radius: 10px; }
    
    .btn-container { margin-top: 15px; }
    .btn-add { background: #e67e22; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-weight: bold; display: block; }
    .btn-remove { background: #fdf2f2; color: #e74c3c; padding: 10px; border: 1px solid #e74c3c; border-radius: 6px; cursor: pointer; text-decoration: none; font-weight: bold; display: block; }
    
    .cart-count { background: #27ae60; color: white; padding: 2px 8px; border-radius: 50%; font-size: 12px; margin-left: 5px; }
  </style>
</head>

<body class="products-page">

<header>
  <h1>SpiceMart India</h1>
  <nav>
    <a href="index.php">Home</a>
    <div class="dropdown">
      <a href="#" class="dropbtn">Shop</a>
      <div class="dropdown-content">
        <a href="spices.php">Spices</a>
        <a href="nuts.php">Nuts</a>
        <a href="dryfruits.php">Dry Fruits</a>
      </div>
    </div>
    <a href="products.php">All Products</a>
    <a href="contact_backend.php">Contact</a>
    <a href="cart.php" style="font-weight: bold;">
        <i class="fas fa-shopping-basket"></i> Cart 
        <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
    </a>
  </nav>
</header>

<main>
  <section class="products">
    <h2 style="text-align: center; margin: 30px 0;">Healthy & Fresh Dry Fruits</h2>

    <div class="products-grid">
        
        <div class="card">
          <img src="https://images.unsplash.com/photo-1621939514649-280e2ee25f3d?auto=format&fit=crop&w=200&q=60">
          <h3>Raisins (Kishmish)</h3>
          <p class="price">₹300 / 500g</p>
          <div class="btn-container">
            <?php if(isset($_SESSION['cart']['raisins'])): ?>
                <a href="dryfruits.php?action=remove&item=raisins" class="btn-remove"><i class="fas fa-trash-alt"></i> Remove</a>
            <?php else: ?>
                <a href="dryfruits.php?action=add&item=raisins" class="btn-add"><i class="fas fa-cart-plus"></i> Add to Cart</a>
            <?php endif; ?>
          </div>
        </div>

        <div class="card">
          <img src="https://images.unsplash.com/photo-1615484478243-c94e896edbae?auto=format&fit=crop&w=200&q=60">
          <h3>Dates (Khajoor)</h3>
          <p class="price">₹280 / 500g</p>
          <div class="btn-container">
            <?php if(isset($_SESSION['cart']['dates'])): ?>
                <a href="dryfruits.php?action=remove&item=dates" class="btn-remove"><i class="fas fa-trash-alt"></i> Remove</a>
            <?php else: ?>
                <a href="dryfruits.php?action=add&item=dates" class="btn-add"><i class="fas fa-cart-plus"></i> Add to Cart</a>
            <?php endif; ?>
          </div>
        </div>

    </div>
  </section>
</main>

<footer>
  <p>© 2026 SpiceMart India | Quality You Can Trust</p>
</footer>

</body>
</html>