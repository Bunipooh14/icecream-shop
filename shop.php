<?php
include 'includes/db.php';
include 'includes/header.php';

$products = [];
$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($pdo) {
    if ($search) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ?");
        $stmt->execute(['%' . $search . '%']);
    } else {
        $stmt = $pdo->query("SELECT * FROM products");
    }
    $products = $stmt->fetchAll();
}
?>

<div class="container">
    <h2 class="section-title">Our Ice Cream Shop</h2>
    
    <div style="max-width: 600px; margin: 0 auto 30px;">
        <form action="shop.php" method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="search" placeholder="Search for flavors..." value="<?php echo htmlspecialchars($search); ?>" style="flex: 1; padding: 10px; border-radius: 20px; border: 1px solid #ddd;">
            <button type="submit" class="btn">Search</button>
        </form>
    </div>

    <div class="product-grid">
        <?php if (empty($products)): ?>
            <p style="text-align: center; grid-column: 1 / -1;">No flavors found.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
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
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
