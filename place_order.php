<?php
session_start();
include("db.php"); // tuza database connection file

if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user_email = $_SESSION['user_email'];
    $fullname = $_POST['fullname'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];

    $sql = "INSERT INTO orders (user_email, fullname, mobile, address, pincode)
            VALUES ('$user_email', '$fullname', '$mobile', '$address', '$pincode')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Order Placed Successfully!'); window.location='home.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>