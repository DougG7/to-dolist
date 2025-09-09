<?php
require "db.php";
$message = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = trim($_POST['email']);
    
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();
    
    if($stmt->num_rows > 0){
        $message = "✅ A password reset link has been sent to your email (simulation).";
    } else {
        $message = "⚠️ Email not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Forgot Password</h2>
    <?php if($message) echo "<div class='error'>$message</div>"; ?>
    <form method="post">
        <input type="email" name="email" placeholder="Enter your registered email" required>
        <button type="submit">Send Reset Link</button>
    </form>
    <p>Remember your password? <a href="login.php">Login</a></p>
</div>
</body>
</html>
