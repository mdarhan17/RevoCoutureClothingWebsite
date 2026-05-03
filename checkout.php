<?php
include "includes/header.php";
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT cart.product_id, cart.quantity, products.price
                        FROM cart
                        JOIN products ON cart.product_id = products.id
                        WHERE cart.user_id = $user_id");

$total = 0;
$items = [];

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($items)) {
    $status = "Pending";
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $user_id, $total, $status);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    $insertItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($items as $item) {
        $insertItem->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $insertItem->execute();
    }

    $conn->query("DELETE FROM cart WHERE user_id = $user_id");
    header("Location: user/orders.php");
    exit;
}
?>
<section class="section">
    <div class="container narrow">
        <div class="section-head">
            <h2>Checkout</h2>
            <p>Review and place your order.</p>
        </div>
        <div class="card">
            <p><strong>Total Amount:</strong> Rs. <?php echo number_format($total, 2); ?></p>
            <form method="post">
                <button type="submit" class="btn btn-dark full">Place Order</button>
            </form>
        </div>
    </div>
</section>
<?php
include "includes/footer.php";
?>
