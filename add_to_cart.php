<?php
session_start();

// make sure cart array is available
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_POST['product_name']) && isset($_POST['product_price'])){

    $name = $_POST['product_name'];
    $price = $_POST['product_price'];

    if(isset($_SESSION['cart'][$name])){
        // increment existing quantity
        $_SESSION['cart'][$name]['quantity']++;
    } else {
        // new item
        $_SESSION['cart'][$name] = [
            'price' => $price,
            'quantity' => 1
        ];
    }

    // redirect straight to cart view (was going via cart.php before)
    header("Location: viewcart.php");
    exit();
}
?>