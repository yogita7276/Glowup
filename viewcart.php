<?php
session_start();

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="Home.css">
</head>
<body>

<?php include 'header.php'; ?>


<div class="cart-container">
    <h2 class="cart-title">Your Cart 🛒</h2>

    <table class="cart-table">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Action</th>
        </tr>

        <?php
        if(empty($_SESSION['cart'])){
            echo "<tr>
                    <td colspan='4' style='text-align:center; font-size:18px; color:#666; padding:25px;'>
                        Your cart is empty 🛒
                    </td>
                  </tr>";
        }
        else{
            foreach($_SESSION['cart'] as $product => $item){

                // stored price/qty within session
                $price = $item['price'];
                $qty   = $item['quantity'];
                $subtotal = $price * $qty;
                $total += $subtotal;

                echo "<tr>
                        <td>" . ucfirst($product) . "</td>
                        <td>₹$price</td>
                        <td>
                            <a class='qty-btn' href='cart.php?dec=$product'>➖</a>
                            $qty
                            <a class='qty-btn' href='cart.php?inc=$product'>➕</a>
                        </td>
                        <td>
                            <a class='remove-btn' href='cart.php?remove=$product'>❌ Remove</a>
                        </td>
                      </tr>";
            }
        }
        ?>
    </table>

    <h3 class="cart-total">Total: ₹<?php echo $total; ?></h3>

    <div style="text-align:center; margin-top:20px;">
        <a class="continue-btn" href="Home.php">Continue Shopping</a>
        <?php if(!empty(
            
            
            
            
            
            
            
    $_SESSION['cart'])): ?>
            <a class="continue-btn" href="checkout.php">Proceed to Checkout</a>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>