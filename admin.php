<?php
include 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Simple Admin Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch Stats
$total_sales = 0;
$total_orders = 0;
$total_customers = 0;
$orders = [];
$products = [];

if ($pdo) {
    $total_sales = $pdo->query("SELECT SUM(total) FROM orders")->fetchColumn() ?: 0;
    $total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $total_customers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
    
    $orders = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC")->fetchAll();
    $products = $pdo->query("SELECT * FROM products")->fetchAll();
}

include 'includes/header.php';
?>

<div class="container">
    <h2 class="section-title">Admin Dashboard</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 50px;">
        <div style="background-color: var(--primary-color); color: white; padding: 20px; border-radius: 15px; text-align: center;">
            <h3>Total Sales</h3>
            <p style="font-size: 2rem; font-weight: bold;">₱<?php echo number_format($total_sales, 2); ?></p>
        </div>
        <div style="background-color: #add8e6; color: white; padding: 20px; border-radius: 15px; text-align: center;">
            <h3>Orders</h3>
            <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_orders; ?></p>
        </div>
        <div style="background-color: #90ee90; color: white; padding: 20px; border-radius: 15px; text-align: center;">
            <h3>Customers</h3>
            <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_customers; ?></p>
        </div>
    </div>

    <div style="margin-bottom: 50px;">
        <h3>Manage Products</h3>
        <table class="cart-table" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><img src="images/<?php echo htmlspecialchars($product['image']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td>₱<?php echo number_format($product['price'], 2); ?></td>
                        <td>
                            <button class="btn" style="padding: 5px 10px; font-size: 0.8rem; background-color: #ffa500;">Edit</button>
                            <button class="btn" style="padding: 5px 10px; font-size: 0.8rem; background-color: #ff4500;">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button class="btn" style="margin-top: 10px;">Add New Product</button>
    </div>

    <div style="margin-bottom: 50px;">
        <h3>Recent Orders</h3>
        <table class="cart-table" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['name']); ?><br><small><?php echo htmlspecialchars($order['email']); ?></small></td>
                        <td><?php echo $order['order_date']; ?></td>
                        <td>₱<?php echo number_format($order['total'], 2); ?></td>
                        <td>
                            <button class="btn" style="padding: 5px 10px; font-size: 0.8rem;">View Details</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
