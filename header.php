<?php
// common header/navbar included on every page
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);

function navLink($href, $text) {
    global $currentPage;
    $class = ($currentPage === $href) ? ' class="active"' : '';
    echo "<a href=\"$href\"$class>$text</a>";
}
?>
<header>
    <div class="logo">GlowUp</div>
    <nav>
        <?php navLink('home.php','Home'); ?>
        <?php navLink('products.php','Products'); ?>
        <?php navLink('viewcart.php','Cart(' . (isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'],'quantity')) : 0) . ')'); ?>
        <?php if(isset($_SESSION['admin_email'])): ?>
            <!-- if admin browses frontend show nothing or maybe link to admin area -->
            <a href="admin_dashboard.php" style="color:white;">Admin</a>
        <?php elseif(isset($_SESSION['user_email'])): ?>
            <?php navLink('checkout.php','Checkout'); ?>
            <?php navLink('my_orders.php','My Orders'); ?>
            <?php navLink('logout.php','Logout'); ?>
        <?php else: ?>
            <?php navLink('login.php','Login'); ?>
            <?php navLink('register.php','Sign Up'); ?>
        <?php endif; ?>
    </nav>
</header>
