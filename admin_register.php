<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include 'db.php';

// if logged in redirect
if(isset($_SESSION['admin_email'])){
    header('Location: admin_dashboard.php');
    exit();
}

$message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);

    if($name == '' || $email == '' || $pass == ''){
        $message = 'All fields required';
    } else {
        // ensure table exists
        $conn->query("CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $stmt = $conn->prepare("INSERT INTO admins (name,email,password) VALUES (?,?,?)");
        if(!$stmt){
            die($conn->error);
        }
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt->bind_param('sss', $name, $email, $hashed);
        if($stmt->execute()){
            $message = 'Registration successful. <a href="admin_login.php">Login</a>';
        } else {
            $message = 'Error: ' . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Sign Up</title>
    <link rel="stylesheet" href="Home.css">
</head>
<body class="login-body">
<div class="form-container">
    <h2>Create Admin Account</h2>
    <?php if($message) echo "<p style='text-align:center;'>$message</p>"; ?>
    <form method="post" action="admin_register.php">
        <label>Name</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Register</button>
    </form>
</div>
</body>
</html>