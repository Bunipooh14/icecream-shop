<?php
include 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle Cart Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $product_id = $_POST['product_id'];

    if ($action == 'add') {
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();

            if ($product) {
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }

                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]['quantity']++;
                } else {
                    $_SESSION['cart'][$product_id] = [
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'quantity' => 1,
                        'image' => $product['image']
                    ];
                }
            }
        }
    } elseif ($action == 'remove') {
        unset($_SESSION['cart'][$product_id]);
    } elseif ($action == 'update') {
        $quantity = intval($_POST['quantity']);
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header("Location: cart.php");
    exit();
}

include 'includes/header.php';
$total = 0;
?>

<div class="container">
    <h2 class="section-title">Your Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <div style="text-align: center; margin: 50px 0;">
            <p>Your cart is empty.</p>
            <a href="shop.php" class="btn" style="margin-top: 20px;">Go Shopping</a>
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                    <?php 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="" style="width: 50px; height: 50px; border-radius: 5px; object-fit: cover;">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </div>
                        </td>
                        <td>₱<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <form action="cart.php" method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                <input type="hidden" name="action" value="update">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" style="width: 50px; padding: 5px;">
                                <button type="submit" class="btn" style="padding: 5px 10px; font-size: 0.8rem;">Update</button>
                            </form>
                        </td>
                        <td>₱<?php echo number_format($subtotal, 2); ?></td>
                        <td>
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                <input type="hidden" name="action" value="remove">
                                <button type="submit" style="background: none; border: none; color: red; cursor: pointer;"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: bold;">Total:</td>
                    <td colspan="2" style="font-weight: bold; font-size: 1.2rem; color: var(--accent-color);">₱<?php echo number_format($total, 2); ?></td>
                </tr>
            </tfoot>
        </table>

        <div style="display: flex; justify-content: space-between; margin-bottom: 50px;">
            <a href="shop.php" class="btn" style="background-color: var(--primary-color);">Continue Shopping</a>
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
