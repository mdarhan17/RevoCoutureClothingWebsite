<?php
include "../includes/header.php";
include "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$result = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");
?>
<section class="section">
    <div class="container">
        <h2>My Orders</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row["id"]; ?></td>
                                <td>Rs. <?php echo number_format($row["total"], 2); ?></td>
                                <td><?php echo htmlspecialchars($row["status"]); ?></td>
                                <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php
include "../includes/footer.php";
?>
