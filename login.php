<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // SQL prepare
    $sql = "SELECT password FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    // ✅ STEP-2 FIX (important)
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $row = $result->fetch_assoc();
        $dbPassword = $row['password'];

        // password check
        if (password_verify($password, $dbPassword)) {

            // ensure any admin session is cleared when a regular user logs in
            unset($_SESSION['admin_email']);
            $_SESSION['user_email'] = $email;

            header("Location: home.php");
            exit();

        } else {
            echo "<script>alert('Login Failed');</script>";
        }

    } else {
        echo "<script>alert('User not found');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="Home.css">
    <style>
body {
    background: url('login-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: Arial, sans-serif;
}
.login-box {
    width: 350px;
    margin: 100px auto;
    background: rgba(255,255,255,0.9); /* semi-transparent form box */
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}
</style>
</head>

<body class="login-body">


<div class="form-container">
    <h2>User Login</h2>

    <form action="login.php" method="post">

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>
</div>


</body>
</html>