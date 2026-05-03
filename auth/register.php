<?php
include "../includes/header.php";
include "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    // basic validation
    if(empty($name) || empty($email) || empty($password)){
        $message = "All fields are required!";
    } else {

        // check email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0){
            $message = "Email already exists!";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (name, email, password, address, role)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->bind_param("sssss", $name, $email, $hashedPassword, $address, $role);

            if ($stmt->execute()) {
                $message = "Registration successful. You can now login.";
            } else {
                $message = "Registration failed. Try again.";
            }
        }
    }
}
?>

<section class="login-section">

<div class="login-box">

<h2>Create Account</h2>

<?php if ($message): ?>
<p class="<?php echo (strpos($message, 'successful') !== false) ? 'success' : 'error'; ?>">
<?php echo $message; ?>
</p>
<?php endif; ?>

<form method="post">

<label>Full Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Address</label>
<textarea name="address" required></textarea>

<label>Password</label>
<input type="password" name="password" required>

<!-- 🔥 NEW ROLE SELECT -->
<label>Account Type</label>
<select name="role" required>
    <option value="user">Customer</option>
    <option value="seller">Seller</option>
</select>

<button type="submit" class="btn btn-dark full">Register</button>

</form>

<p class="login-link">
Already have an account? <a href="login.php">Login</a>
</p>

</div>

</section>

<?php include "../includes/footer.php"; ?>