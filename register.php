<?php
// ---------- SHOW ERRORS (IMPORTANT FOR DEBUG) ----------
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// ---------- DATABASE CONNECTION ----------
$conn = new mysqli("localhost", "root", "", "glowup_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------- REGISTER LOGIC ----------
$message = "";
$msgColor = "green";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // 🔴 VALIDATION
    if ($name == "" || $email == "" || $password == "") {
        $message = "❌ All fields required!";
        $msgColor = "red";
    } else {

        // 🔍 CHECK EMAIL EXISTS
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        
        if (!$check) {
            die("Prepare failed: " . $conn->error);
        }

        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "❌ Email already registered!";
            $msgColor = "red";
        } else {

            // 🔐 HASH PASSWORD
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // ✅ INSERT USER
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            
            if (!$stmt) {
                die("Insert prepare failed: " . $conn->error);
            }

            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                $message = "✅ Registration Successful!";
                $msgColor = "green";
            } else {
                $message = "❌ Error: " . $stmt->error;
                $msgColor = "red";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>GlowUp Sign Up</title>
    <link rel="stylesheet" href="Home.css">
</head>

<body class="login-page">


<div class="form-container">
    <h2>Sign Up</h2>

    <?php if($message!="") echo "<p style='color:$msgColor; text-align:center;'>$message</p>"; ?>

    <form method="post">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>

    </form>

    <p style="text-align:center; margin-top:10px;">
        Already have account?
        <a href="login.php">Login</a>
    </p>
</div>


</body>
</html>