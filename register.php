<?php
session_start();
require "db.php";

$error = '';

if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $username   = trim($_POST["username"]);
    $email      = trim($_POST["email"]);
    $password   = trim($_POST["password"]);
    $confirmPwd = trim($_POST["confirm_password"]);

    if($username && $email && $password && $confirmPwd){
        if($password !== $confirmPwd){
            $error = "⚠️ Passwords do not match.";
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
            $stmt->bind_param("ss",$username,$email);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows>0){
                $error = "⚠️ Username or Email already exists.";
            } else {
                $hashed = password_hash($password,PASSWORD_DEFAULT);
                $insert = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
                $insert->bind_param("sss",$username,$email,$hashed);
                if($insert->execute()){
                    $_SESSION["UserID"]=$insert->insert_id;
                    $_SESSION["Username"]=$username;
                    header("Location: index.php");
                    exit();
                } else $error="⚠️ Something went wrong.";
            }
        }
    } else $error="⚠️ Fill all fields.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Register</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
