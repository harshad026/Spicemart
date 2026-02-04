<?php 
session_start(); 

// Cart logic for Nuts page
if (isset($_GET['action'])) {
    $item_id = $_GET['item']; // Unique ID for the nut
    
    if ($_GET['action'] == 'add') {
        $_SESSION['cart'][$item_id] = true; 
    } elseif ($_GET['action'] == 'remove') {
        unset($_SESSION['cart'][$item_id]);
    }
    
    // Redirect wapas nuts.php par taki URL clean rahe
    header("Location: nuts.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Nuts | SpiceMart India</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    /* Design improvements */
    .btn-container { margin-top: 15px; }
    .btn-add { background: #e67e22; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; display: block; }
    .btn-remove { background: #fdf2f2; color: #e74c3c; padding: 10px 20px; border: 1px solid #e74c3c; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; display: block; }
    .btn-add:hover { background: #d35400; }
    .btn-remove:hover { background: #e74c3c; color: white; }
    
    .cart-count { background: #27ae60; color: white; padding: 2px 8px; border-radius: 50%; font-size: 12px; margin-left: 5px; }
    .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; padding: 20px; }
    .card { border: 1px solid #eee; padding: 20px; border-radius: 12px; text-align: center; background: white; transition: 0.3s; }
    .card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .card img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; }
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
    <a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart 
        <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
    </a>
  </nav>
</header>

<main>
  <section class="products">
    <h2 style="text-align: center; margin-top: 20px;">Premium Quality Nuts</h2>

    <div class="products-grid">
        
        <div class="card">
          <img src="https://images.unsplash.com/photo-1602456322937-cd1e3f4d38c1?auto=format&fit=crop&w=200&q=60">
          <h3>Almonds (Badam)</h3>
          <p class="price">₹650 / 500g</p>
          <div class="btn-container">
            <?php if(isset($_SESSION['cart']['almonds'])): ?>
                <a href="nuts.php?action=remove&item=almonds" class="btn-remove"><i class="fas fa-trash"></i> Remove</a>
            <?php else: ?>
                <a href="nuts.php?action=add&item=almonds" class="btn-add"><i class="fas fa-cart-plus"></i> Add to Cart</a>
            <?php endif; ?>
          </div>
        </div>

        <div class="card">
          <img src="https://images.unsplash.com/photo-1588776814546-3baf8a9f6a1a?auto=format&fit=crop&w=200&q=60">
          <h3>Cashew Nuts (Kaju)</h3>
          <p class="price">₹720 / 500g</p>
          <div class="btn-container">
            <?php if(isset($_SESSION['cart']['cashews'])): ?>
                <a href="nuts.php?action=remove&item=cashews" class="btn-remove"><i class="fas fa-trash"></i> Remove</a>
            <?php else: ?>
                <a href="nuts.php?action=add&item=cashews" class="btn-add"><i class="fas fa-cart-plus"></i> Add to Cart</a>
            <?php endif; ?>
          </div>
        </div>

    </div>
  </section>
</main>

<footer>
  <p>© 2026 SpiceMart India | Premium Quality Nuts • 100% Natural</p>
</footer>

</body>
</html>