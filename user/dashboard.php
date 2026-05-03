<?php
include "../includes/header.php";
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: ../auth/login.php");
    exit;
}
?>
<section class="section">
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?></h2>
        <div class="grid-3">
            <a class="card link-card" href="../products.php">Browse Products</a>
            <a class="card link-card" href="../cart.php">View Cart</a>
            <a class="card link-card" href="orders.php">My Orders</a>
        </div>
    </div>
</section>
<?php
include "../includes/footer.php";
?>
