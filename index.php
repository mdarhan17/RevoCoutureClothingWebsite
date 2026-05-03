<?php
include "includes/header.php";
?>

<!-- HERO SECTION WITH BACKGROUND SLIDER -->
<section class="hero hero-slider">

<div class="hero-bg">

<img src="assets/images/products/slider1.jpeg" class="slide active">
<img src="assets/images/products/slider2.jpeg" class="slide">
<img src="assets/images/products/slider3.jpeg" class="slide">

</div>


<div class="container hero-grid hero-content">

<div class="hero-left">

<p class="eyebrow">Men's Streetwear Collection</p>

<h1>Timeless style for modern men.</h1>

<p class="hero-text">
Discover premium quality t-shirts, shirts, hoodies and jeans designed
for comfort, style and everyday wear.
</p>

<div class="hero-actions">

<a href="products.php" class="btn btn-dark">
Shop Collection
</a>

<a href="auth/register.php" class="btn btn-light">
Create Account
</a>

</div>

</div>


<div class="hero-image">

<img src="assets/images/logo/logo1.png" alt="Revo Couture Logo">

</div>

</div>

</section>



<!-- CATEGORY CARDS -->
<section class="section">

<div class="container">

<div class="section-head">

<h2>Shop By Category</h2>

<p>Explore our premium men's fashion collection.</p>

</div>


<div class="category-grid">


<!-- T SHIRTS -->
<div class="category-card">

<img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500" alt="T Shirts">

<div class="category-info">

<h3>T-Shirts</h3>

<a href="products.php" class="btn btn-dark">Shop</a>

</div>

</div>



<!-- SHIRTS -->
<div class="category-card">

<img src="https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=500" alt="Shirts">

<div class="category-info">

<h3>Shirts</h3>

<a href="products.php" class="btn btn-dark">Shop</a>

</div>

</div>



<!-- FORMAL -->
<div class="category-card">

<img src="https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?w=500" alt="Formal Wear">

<div class="category-info">

<h3>Formal</h3>

<a href="products.php" class="btn btn-dark">Shop</a>

</div>

</div>



<!-- HOODIES -->
<div class="category-card">

<img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=500" alt="Hoodies">

<div class="category-info">

<h3>Hoodies</h3>

<a href="products.php" class="btn btn-dark">Shop</a>

</div>

</div>



<!-- JEANS -->
<div class="category-card">

<img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=500" alt="Jeans">

<div class="category-info">

<h3>Jeans</h3>

<a href="products.php" class="btn btn-dark">Shop</a>

</div>

</div>


</div>

</div>

</section>



<!-- HERO SLIDER SCRIPT -->
<script>

let slides = document.querySelectorAll(".slide");
let index = 0;

function changeSlide(){

slides.forEach(slide => slide.classList.remove("active"));

index++;

if(index >= slides.length){
index = 0;
}

slides[index].classList.add("active");

}

setInterval(changeSlide,4000);

</script>


<?php
include "includes/footer.php";
?>