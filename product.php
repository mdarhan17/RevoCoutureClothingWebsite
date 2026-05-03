<?php
include "includes/header.php";
include "config/db.php";

/* PRODUCT DATA */
$products = [
    "whitetshirt" => [
        "name" => "White T-Shirts",
        "price" => 1999,
        "category" => "Tshirt",
        "images" => ["t1.jpeg","t2.jpeg","t3.jpeg","t4.jpeg","t5.jpeg","t6.jpeg"],
        "description" => "Classic slim fit white t-shirts made with premium cotton."
    ],
    "brownhoodie" => [
        "name" => "Brown Hoodie",
        "price" => 3499,
        "category" => "Hoodie",
        "images" => ["hody1.jpeg","hody3.jpeg","hody4.jpeg","hody5.jpeg"],
        "description" => "Super soft fleece hoodie with hooded neckline and ribbed cuffs."
    ],
    "jeans" => [
        "name" => "Denim Jeans",
        "price" => 3999,
        "category" => "Jeans",
        "images" => ["jeans1.jpeg","jeans2.jpeg"],
        "description" => "Premium denim relaxed fit jeans."
    ],
    "formalshirt" => [
        "name" => "Formal Shirt",
        "price" => 4599,
        "category" => "Formal Shirt",
        "images" => ["formal1.jpeg","formal2.jpeg"],
        "description" => "Slim fit performance formal shirt."
    ],
    "grayformal" => [
        "name" => "Gray Formal Shirt",
        "price" => 2999,
        "category" => "Formal Shirt",
        "images" => ["gray1.jpeg","gray2.jpeg","gray3.jpeg"],
        "description" => "Tailored fit gray formal shirt."
    ],
    "blackshirt" => [
        "name" => "Black Casual Shirt",
        "price" => 2999,
        "category" => "Shirt",
        "images" => ["b1.jpeg","b2.jpeg","b3.jpeg","b4.jpeg"],
        "description" => "Premium black casual shirt for everyday wear."
    ],
    "bluejeans" => [
        "name" => "Blue Jeans",
        "price" => 3999,
        "category" => "Jeans",
        "images" => ["bj1.jpeg","bj2.jpeg","bj3.jpeg"],
        "description" => "Comfortable blue denim jeans."
    ],
    "blackjeans" => [
        "name" => "Black Jeans",
        "price" => 3999,
        "category" => "Jeans",
        "images" => ["blackjeans1.jpeg","blackjeans2.jpeg","blackjeans3.jpeg"],
        "description" => "Slim fit black jeans."
    ],
    "formalblack" => [
        "name" => "Black Formal Shirt",
        "price" => 4599,
        "category" => "Formal Shirt",
        "images" => ["blk1.jpeg","blk2.jpeg","blk3.jpeg"],
        "description" => "Elegant black formal shirt."
    ],
    "bluetshirt" => [
        "name" => "Blue T-Shirt",
        "price" => 1999,
        "category" => "Tshirt",
        "images" => ["blue1.jpeg","blue2.jpeg"],
        "description" => "Casual blue t-shirt."
    ],
    "grayjeans" => [
        "name" => "Gray Jeans",
        "price" => 3999,
        "category" => "Jeans",
        "images" => ["gj1.jpeg","gj2.jpeg","gj3.jpeg"],
        "description" => "Comfortable gray denim jeans."
    ],
    "greentshirt" => [
        "name" => "Green T-Shirt",
        "price" => 1999,
        "category" => "Tshirt",
        "images" => ["green1.jpeg","green2.jpeg"],
        "description" => "Casual green t-shirt."
    ],
    "greenhoodie" => [
        "name" => "Green Hoodie",
        "price" => 3499,
        "category" => "Hoodie",
        "images" => ["greenhoody1.jpeg","greenhoody2.jpeg","greenhoody3.jpeg"],
        "description" => "Warm green hoodie."
    ],
    "purplehoodie" => [
        "name" => "Purple Hoodie",
        "price" => 3499,
        "category" => "Hoodie",
        "images" => ["purple1.jpeg","purple2.jpeg"],
        "description" => "Purple stylish hoodie."
    ],
    "whiteshirt" => [
        "name" => "White Shirts",
        "price" => 2999,
        "category" => "Shirt",
        "images" => ["w1.jpeg","w2.jpeg","w3.jpeg","w4.jpeg"],
        "description" => "Formal white shirts."
    ]
];

/* GET PRODUCT */
$key = $_GET['product'] ?? "whitetshirt"; // Default to 'whitetshirt' if no product ID passed
$product = $products[$key] ?? null;

?>

<section class="section">
    <div class="container">

        <?php if ($product): ?>

            <div class="product-detail">

                <!-- LEFT SIDE IMAGES -->
                <div class="product-images">

                    <!-- Main Image -->
                    <img id="mainImage" src="assets/images/products/<?php echo $product['images'][0]; ?>" class="main-product-image">

                    <!-- Thumbnail Gallery -->
                    <div class="product-gallery">
                        <?php foreach ($product['images'] as $img): ?>
                            <img src="assets/images/products/<?php echo $img; ?>" onclick="document.getElementById('mainImage').src=this.src">
                        <?php endforeach; ?>
                    </div>

                </div>

                <!-- RIGHT SIDE INFO -->
                <div class="product-info">

                    <p class="eyebrow"><?php echo $product['category']; ?></p>
                    <h1><?php echo $product['name']; ?></h1>
                    <p class="price">Rs. <?php echo number_format($product['price'], 2); ?></p>
                    <p class="product-description"><?php echo $product['description']; ?></p>
                    <p><strong>Stock:</strong> Available</p>

                    <form action="cart.php" method="post" class="cart-form">
                        <input type="hidden" name="product_id" value="<?php echo $key; ?>">
                        <label>Quantity</label>
                        <input type="number" name="quantity" min="1" value="1">
                        <button type="submit" name="add_to_cart" class="btn btn-dark">Add to Cart</button>
                    </form>

                </div>

            </div>

        <?php else: ?>

            <p>Product not found.</p>

        <?php endif; ?>

    </div>
</section>

<?php include "includes/footer.php"; ?>