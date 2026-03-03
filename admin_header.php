<?php
// simple header for admin area
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// redirect non-admins
if(!isset($_SESSION['admin_email'])){
    header('Location: admin_login.php');
    exit();
}
?>
<header style="background:#333; color:white; padding:10px 20px; display:flex; align-items:center;">
    <div style="font-size:20px; font-weight:bold; flex:1;">GlowUp Admin</div>
    <nav>
        <a href="admin_dashboard.php" style="color:white; margin-right:15px;">Dashboard</a>
        <a href="admin_products.php" style="color:white; margin-right:15px;">Products</a>
        <a href="admin_orders.php" style="color:white; margin-right:15px;">Orders</a>
        <a href="admin_logout.php" style="color:white;">Logout</a>
    </nav>
</header>
