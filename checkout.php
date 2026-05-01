<?php
include 'includes/db.php';
include 'includes/header.php';

if (empty($_SESSION['cart'])) {
    header("Location: shop.php");
    exit();
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    if ($pdo) {
        try {
            $pdo->beginTransaction();

            // Insert into orders table
            $stmt = $pdo->prepare("INSERT INTO orders (name, email, phone, address, total) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $address, $total]);
            $order_id = $pdo->lastInsertId();

            // Insert into order_items table
            $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $item) {
                $stmt_item->execute([$order_id, $item['name'], $item['quantity'], $item['price']]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);
            $success = true;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Order failed: " . $e->getMessage();
        }
    } else {
        $error = "Database connection unavailable.";
    }
}
?>

<div class="container">
    <h2 class="section-title">Checkout</h2>

    <?php if ($success): ?>
        <div style="text-align: center; margin: 50px 0; padding: 30px; background-color: #d4edda; color: #155724; border-radius: 15px;">
            <h3>Thank you for your order!</h3>
            <p>Your delicious treats will be ready soon. We have received your order.</p>
            <a href="index.php" class="btn" style="margin-top: 20px;">Return Home</a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-wrap: wrap; gap: 30px; margin-bottom: 50px;">
            <div style="flex: 1; min-width: 300px;">
                <h3>Shipping Details</h3>
                <?php if ($error): ?>
                    <p style="color: red;"><?php echo $error; ?></p>
                <?php endif; ?>
                <form action="checkout.php" method="POST" class="form-container" style="margin: 20px 0; max-width: 100%;">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label>Delivery Address</label>
                        <textarea name="address" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn" style="width: 100%;">Place Order (₱<?php echo number_format($total, 2); ?>)</button>
                </form>
            </div>
            
            <div style="flex: 0.5; min-width: 250px; background-color: var(--light-gray); padding: 20px; border-radius: 15px; height: fit-content;">
                <h3>Order Summary</h3>
                <ul style="list-style: none; margin-top: 20px;">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <li style="display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">
                            <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                            <span>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li style="display: flex; justify-content: space-between; font-weight: bold; margin-top: 15px; font-size: 1.2rem;">
                        <span>Total:</span>
                        <span style="color: var(--accent-color);">₱<?php echo number_format($total, 2); ?></span>
                    </li>
                </ul>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
