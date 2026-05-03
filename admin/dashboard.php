<?php
include "../includes/header.php";
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}
?>
<section class="section">
    <div class="container">
        <h2>Admin Dashboard</h2>
        <div class="grid-3">
            <a class="card link-card" href="add_product.php">Add Product</a>
            <a class="card link-card" href="products.php">Manage Products</a>
            <a class="card link-card" href="orders.php">Manage Orders</a>
        </div>
    </div>
</section>
<?php
include "../includes/footer.php";
?>
