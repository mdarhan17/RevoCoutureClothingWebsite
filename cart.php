<?php
include "includes/header.php";
include "config/db.php";

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID

// Handle adding products to the cart
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {
    $product_id = (int)$_POST["product_id"]; // Get the product ID
    $quantity = (int)$_POST["quantity"]; // Get the quantity

    // Check if the product already exists in the cart for this user
    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();

    // If the product already exists in the cart, update the quantity
    if ($existing) {
        $newQty = $existing["quantity"] + $quantity; // Add the new quantity to the existing quantity
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $newQty, $existing["id"]);
        $update->execute();
    } else {
        // Insert a new product into the cart if it doesn't exist
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $product_id, $quantity);
        $insert->execute();
    }
}

// Fetch the cart items for the logged-in user
$result = $conn->query("SELECT cart.id as cart_id, products.name, products.price, products.image, cart.quantity
                        FROM cart
                        JOIN products ON cart.product_id = products.id
                        WHERE cart.user_id = $user_id");

$total = 0; // Variable to calculate total price
?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Your Cart</h2>
        </div>

        <!-- Cart Items List -->
        <div class="cart-list">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <?php 
                    $subtotal = $row["price"] * $row["quantity"]; // Calculate the subtotal for each item
                    $total += $subtotal; // Add the subtotal to the total
                    ?>

                    <!-- Cart Item -->
                    <div class="cart-item">
                        <img src="assets/images/products/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <div>
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p>Qty: <?php echo (int)$row['quantity']; ?></p>
                            <p>Subtotal: Rs. <?php echo number_format($subtotal, 2); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3>Total: Rs. <?php echo number_format($total, 2); ?></h3>
                    <a href="checkout.php" class="btn btn-dark">Proceed to Checkout</a>
                </div>
            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
include "includes/footer.php";
?>