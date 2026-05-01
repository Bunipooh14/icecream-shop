<?php
include 'includes/db.php';
include 'includes/header.php';

// Fetch featured products (first 4)
$featured_products = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT * FROM products LIMIT 4");
    $featured_products = $stmt->fetchAll();
}
?>

<section class="hero">
    <div class="container">
        <h1>Welcome To The Classic Ice Cream Parlor</h1>
        <p>Experience the finest, creamiest ice cream in Binalonan. Made with love and the freshest ingredients.</p>
        <a href="shop.php" class="btn">Order Now</a>
    </div>
</section>

<section class="featured-products container">
    <h2 class="section-title">Featured Flavors</h2>
    <div class="product-grid">
        <?php foreach ($featured_products as $product): ?>
            <div class="product-card">
                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="price">₱<?php echo number_format($product['price'], 2); ?></p>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn add-to-cart-btn">Add to Cart</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align: center; margin-bottom: 50px;">
        <a href="shop.php" class="btn" style="background-color: var(--primary-color);">View All Flavors</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
