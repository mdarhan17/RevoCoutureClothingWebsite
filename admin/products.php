<?php
include "../includes/header.php";
include "../config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<section class="section">
    <div class="container">
        <h2>Manage Products</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo htmlspecialchars($row["name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["category"]); ?></td>
                        <td>Rs. <?php echo number_format($row["price"], 2); ?></td>
                        <td><?php echo (int)$row["stock"]; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php
include "../includes/footer.php";
?>
