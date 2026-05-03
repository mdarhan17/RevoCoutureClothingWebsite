<?php
include "../includes/header.php";
include "../config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = (float)$_POST["price"];
    $category = trim($_POST["category"]);
    $stock = (int)$_POST["stock"];
    $image = $_FILES["image"]["name"];

    if ($image) {
        move_uploaded_file($_FILES["image"]["tmp_name"], "../assets/images/products/" . $image);
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category, stock) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssi", $name, $description, $price, $image, $category, $stock);

    $message = $stmt->execute() ? "Product added successfully." : "Failed to add product.";
}
?>
<section class="section">
    <div class="container narrow">
        <h2>Add Product</h2>
        <?php if ($message): ?><p class="success"><?php echo $message; ?></p><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="form-card">
            <input type="text" name="name" placeholder="Product Name" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="text" name="category" placeholder="Category" required>
            <input type="number" name="stock" placeholder="Stock" required>
            <input type="file" name="image" required>
            <button type="submit" class="btn btn-dark full">Add Product</button>
        </form>
    </div>
</section>
<?php
include "../includes/footer.php";
?>
