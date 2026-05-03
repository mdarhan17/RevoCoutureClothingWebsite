<?php
include "includes/header.php";

$base = "assets/images/products/";
$images = glob($base . "*.{jpg,jpeg,png,webp}", GLOB_BRACE);

/* MAP IMAGE PREFIX TO PRODUCT KEY */
$map = [
"b" => "blackshirt",
"bj" => "bluejeans",
"blackjeans" => "blackjeans",
"blk" => "formalblack",
"blue" => "bluetshirt",
"formal" => "formalshirt",
"gj" => "grayjeans",
"gray" => "grayformal",
"green" => "greentshirt",
"greenhoody" => "greenhoodie",
"hody" => "brownhoodie",
"jeans" => "jeans",
"purple" => "purplehoodie",
"t" => "whitetshirt",
"w" => "whiteshirt"
];

$products = [];

/* GROUP IMAGES BY PREFIX */
foreach($images as $img){
    $file = basename($img);

    preg_match('/^[a-zA-Z]+/', $file, $match);
    $prefix = strtolower($match[0]);

    if(isset($map[$prefix])){
        $productKey = $map[$prefix];

        if(!isset($products[$productKey])){
            $products[$productKey] = $img; // first image only
        }
    }
}
?>

<section class="section">
<div class="container">

<div class="section-head">
<h2>Shop Products</h2>
<p>Browse the Revo Couture collection.</p>
</div>

<div class="product-grid">

<?php foreach($products as $key => $img): ?>

<div class="product-card">

<img src="<?php echo $img; ?>">

<h3><?php echo ucfirst($key); ?></h3>

<p class="muted">Men Fashion</p>

<p class="price">Rs. 2999</p>

<a class="btn btn-dark full"
href="product.php?product=<?php echo $key; ?>">
View Product
</a>

</div>

<?php endforeach; ?>

</div>

</div>
</section>

<?php include "includes/footer.php"; ?>