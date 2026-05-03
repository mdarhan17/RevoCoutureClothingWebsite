<?php
include __DIR__ . '/../config/session.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Revo Couture</title>

<link rel="stylesheet" href="/revo-couture/assets/css/style.css">

</head>


<body>


<header class="site-header">

<div class="container nav">


<!-- BRAND LOGO -->
<a href="/revo-couture/index.php" class="brand">

<img src="/revo-couture/assets/images/logo/logo.png"
alt="Revo Couture"
class="logo">

</a>



<!-- NAVIGATION -->
<nav>

<ul class="nav-links">

<li><a href="/revo-couture/index.php">Home</a></li>

<li><a href="/revo-couture/products.php">Shop</a></li>

<li><a href="/revo-couture/cart.php">Cart</a></li>


<?php if (isset($_SESSION['user_id'])): ?>

<li><a href="/revo-couture/user/dashboard.php">Dashboard</a></li>

<li><a href="/revo-couture/auth/logout.php">Logout</a></li>

<?php else: ?>

<li><a href="/revo-couture/auth/login.php">Login</a></li>

<?php endif; ?>


</ul>

</nav>


</div>

</header>


<main>