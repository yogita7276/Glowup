<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include 'db.php';

// redirect if already logged in
if(isset($_SESSION['admin_email'])){
    header('Location: admin_dashboard.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT password FROM admins WHERE email=?";
    $stmt = $conn->prepare($sql);
    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            // clear any user session
            unset($_SESSION['user_email']);
            $_SESSION['admin_email'] = $email;
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $error = "Invalid credentials";
        }
    } else {
        $error = "Admin not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="Home.css">
</head>
<body class="login-body">
<div class="form-container">
    <h2>Administrator Login</h2>
    <?php if(!empty($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
    <form method="post" action="admin_login.php">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p style="text-align:center; margin-top:10px;"><a href="admin_register.php">Register new admin</a></p>
</div>
</body>
</html>