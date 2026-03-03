<?php
session_start();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* ---------- INCREASE ---------- */
if(isset($_GET['inc'])){
    $p = $_GET['inc'];
    if(isset($_SESSION['cart'][$p])){
        $_SESSION['cart'][$p]['quantity']++;
    }
}

/* ---------- DECREASE ---------- */
if(isset($_GET['dec'])){
    $p = $_GET['dec'];
    if(isset($_SESSION['cart'][$p])){
        $_SESSION['cart'][$p]['quantity']--;
        if($_SESSION['cart'][$p]['quantity'] <= 0){
            unset($_SESSION['cart'][$p]);
        }
    }
}

/* ---------- REMOVE ---------- */
if(isset($_GET['remove'])){
    $p = $_GET['remove'];
    unset($_SESSION['cart'][$p]);
}

header("Location: viewcart.php");
exit();
?>