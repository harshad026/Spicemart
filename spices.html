<?php 
session_start(); 

// Cart logic: Agar 'add' ya 'remove' par click ho
if (isset($_GET['action'])) {
    $product_name = $_GET['item'];
    
    if ($_GET['action'] == 'add') {
        $_SESSION['cart'][$product_name] = true; // Cart mein add kiya
    } elseif ($_GET['action'] == 'remove') {
        unset($_SESSION['cart'][$product_name]); // Cart se hataya
    }
    
    // Page refresh karo taki button change ho jaye
    header("Location: spices.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Spices | SpiceMart India</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    /* Buttons ka simple design */
    .btn-box { margin-top: 15px; display: flex; flex-direction: column; gap: 8px; }
    .btn-add { background: #e67e22; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; font-size: 14px; }
    .btn-remove { background: #f4f4f4; color: #e74c3c; padding: 10px; border: 1px solid #e74c3c; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; font-size: 14px; }
    .btn-add:hover { background: #d35400; }
    .btn-remove:hover { background: #e74c3c; color: white; }
    
    /* Cart badge style */
    .cart-badge { background: #27ae60; color: white; padding: 2px 8px; border-radius: 50%; font-size: 12px; }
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
        <span class="cart-badge"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
    </a>
  </nav>
</header>

<main>
  <section class="products">
    <h2>Our Spices</h2>

    <div class="products-grid" style="display: flex; gap: 20px; flex-wrap: wrap;">
        
        <div class="card" style="border: 1px solid #ddd; padding: 20px; border-radius: 10px; width: 200px; text-align: center;">
          <img src="https://images.unsplash.com/photo-1601004890684-d8cbf643f5f2?auto=format&fit=crop&w=150&q=60" style="width: 100%; border-radius: 8px;">
          <h3>Turmeric Powder</h3>
          <p class="price">₹180 / 250g</p>
          
          <div class="btn-box">
            <?php if(isset($_SESSION['cart']['turmeric'])): ?>
                <a href="spices.php?action=remove&item=turmeric" class="btn-remove">Remove <i class="fas fa-trash"></i></a>
            <?php else: ?>
                <a href="spices.php?action=add&item=turmeric" class="btn-add">Add to Cart <i class="fas fa-plus"></i></a>
            <?php endif; ?>
          </div>
        </div>

        <div class="card" style="border: 1px solid #ddd; padding: 20px; border-radius: 10px; width: 200px; text-align: center;">
          <img src="https://images.unsplash.com/photo-1604918555465-1d50fcfd7e37?auto=format&fit=crop&w=150&q=60" style="width: 100%; border-radius: 8px;">
          <h3>Red Chilli Powder</h3>
          <p class="price">₹220 / 250g</p>
          
          <div class="btn-box">
            <?php if(isset($_SESSION['cart']['redchilli'])): ?>
                <a href="spices.php?action=remove&item=redchilli" class="btn-remove">Remove <i class="fas fa-trash"></i></a>
            <?php else: ?>
                <a href="spices.php?action=add&item=redchilli" class="btn-add">Add to Cart <i class="fas fa-plus"></i></a>
            <?php endif; ?>
          </div>
        </div>

    </div>
  </section>
</main>

<footer>
  <p>100% Natural • Best Quality</p>
</footer>

</body>
</html>