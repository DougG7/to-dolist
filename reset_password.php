<?php
session_start();
require "db.php";

$error = '';
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);
    if($password && $confirm){
        if($password !== $confirm){
            $error = "⚠️ Passwords do not match.";
        } else {
            $hashed = password_hash($password,PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
            $stmt->bind_param("ss",$hashed,$_SESSION['reset_email']);
            if($stmt->execute()){
                unset($_SESSION['reset_email']);
                header("Location: login.php");
                exit();
            } else $error="⚠️ Something went wrong.";
        }
    } else $error="⚠️ Fill all fields.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Reset Password</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <form method="post">
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Reset</button>
    </form>
</div>
</body>
</html>
