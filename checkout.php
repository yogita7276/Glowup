<?php
session_start();
include("db.php");

// require login before checkout
if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}

// Redirect if cart empty
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "<script>alert('Your cart is empty!'); window.location='home.php';</script>";
    exit();
}

// Handle place order
if(isset($_POST['place_order'])){
    $fullname = $_POST['fullname'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];
    $user_email = $_SESSION['user_email'];

    // Loop through cart items
    foreach($_SESSION['cart'] as $product => $item){
        $price = $item['price'];
        $qty = $item['quantity'];

        for($i=0; $i<$qty; $i++){
            $sql = "INSERT INTO orders (user_email, fullname, mobile, address, pincode, product_name, product_price) 
                    VALUES ('$user_email','$fullname','$mobile','$address','$pincode','$product','$price')";
            mysqli_query($conn, $sql);
        }
    }

    // Clear cart after order
    unset($_SESSION['cart']);
    echo "<script>alert('Order placed successfully!'); window.location='order_success.php';</script>";
    exit();
}

// Calculate total
$total = 0;
foreach($_SESSION['cart'] as $product => $item){
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout | GlowUp</title>
    <link rel="stylesheet" href="Home.css">
    <style>
        body {
            background: url('checkout-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        .checkout-box {
            width: 400px;
            margin: 50px auto;
            background: rgba(255,255,255,0.9); /* semi-transparent form box */
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2{ text-align:center; color:#ff4d88; }
        input, textarea{ width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:6px; }
        button{ width:100%; padding:12px; background:#ff4d88; color:white; border:none; border-radius:6px; font-size:16px; cursor:pointer; }
        button:hover{ background:#e6005c; }
        ul{ list-style:none; padding-left:0; }
        li{ padding:5px 0; border-bottom:1px solid #eee; }
        h3{ margin-top:15px; color:#ff4d88; }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="checkout-box">
    <h2>Checkout</h2>
    <h3>Cart Summary</h3>
    <ul>
        <?php foreach($_SESSION['cart'] as $product => $item): ?>
            <li><?php echo ucfirst($product) . " x " . $item['quantity'] . " = ₹" . ($item['price'] * $item['quantity']); ?></li>
        <?php endforeach; ?>
    </ul>
    <h3>Total: ₹<?php echo $total; ?></h3>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="text" name="mobile" placeholder="Mobile Number" required>
        <textarea name="address" placeholder="Delivery Address" required></textarea>
        <input type="text" name="pincode" placeholder="Pincode" required>

        <button type="submit" name="place_order">Place Order</button>
    </form>
</div>

<?php include 'footer.php'; ?>
</body>
</html>