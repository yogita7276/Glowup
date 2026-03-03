<?php
session_start();
if(!isset($_SESSION['admin_email'])){
    header('Location: admin_login.php');
    exit();
}

include 'db.php';

// handle slider uploads only
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['slider_images'])){
    $files = $_FILES['slider_images'];
    for($i=0;$i<3;$i++){
        if(isset($files['tmp_name'][$i]) && $files['error'][$i]===0){
            $tmp = $files['tmp_name'][$i];
            list($w,$h)=getimagesize($tmp);
            if($w>0 && $h>0){
                move_uploaded_file($tmp, 'slider'.($i+1).'.jpg');
            }
        }
    }
    $sliderMessage = 'Slider images updated';
}

// calculate KPIs
$userCount = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$productCount = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$orderCount = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$revenue = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(product_price) FROM orders"))[0];

// prepare data for orders-per-day chart (last 7 days)
$chartData = [];
$today = new DateTime();
for($i=6;$i>=0;$i--){
    $day = $today->sub(new DateInterval('P'.$i.'D'))->format('Y-m-d');
    $q = mysqli_query($conn, "SELECT COUNT(*) FROM orders WHERE DATE(order_date)='$day'");
    $count = mysqli_fetch_row($q)[0];
    $chartData[] = ['date'=>$day,'count'=>$count];
    $today = new DateTime();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="Home.css">
    <style>
        body.admin {
            display: flex;
        }
        .sidebar {
            width: 220px;
            background: #333;
            color: white;
            padding: 20px 10px;
            height: 100vh;
            position: fixed;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 4px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #ff69b4;
            color: white;
        }
        .main-content {
            margin-left: 240px;
            padding: 20px;
            flex:1;
        }
        .kpi-cards {display:flex; gap:20px; justify-content:flex-start; flex-wrap:nowrap; margin-top:30px; overflow-x:auto;}
        .kpi-card {background:#fff; padding:20px 30px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.15); width:200px; text-align:center; border-top:4px solid #ff4d88;}
        .kpi-card h3 {margin:10px 0; color:#ff4d88; font-weight:600;}
        .kpi-card p {font-size:24px; font-weight:bold; color:#333;}
        .chart-container {width:100%; max-width:800px; margin:40px auto;}
    </style>
</head>
<body>
<?php include 'admin_header.php'; ?>

<body class="admin">
<div class="sidebar">
    <h3 style="text-align:center;">Admin Menu</h3>
    <a href="admin_dashboard.php" class="active">Dashboard</a>
    <a href="admin_products.php">Manage Products</a>
    <a href="admin_orders.php">View Orders</a>
    <div style="margin-top:30px; padding-top:20px; border-top:1px solid #555;">
        <h4 style="color:#fff; text-align:center;">Slider Images</h4>
        <?php if(isset($sliderMessage)) echo "<p style='color:#ff4d88;'>$sliderMessage</p>"; ?>
        <form method="post" enctype="multipart/form-data">
            <label style="color:#fff;">Slider Images (3)</label>
            <input type="file" name="slider_images[]" accept="image/*" style="width:100%;" required>
            <input type="file" name="slider_images[]" accept="image/*" style="width:100%; margin-top:4px;">
            <input type="file" name="slider_images[]" accept="image/*" style="width:100%; margin-top:4px;">
            <button type="submit" class="more-btn" style="margin-top:8px; width:100%;">Upload</button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="kpi-cards">
        <div class="kpi-card">
            <h3>Total Users</h3>
            <p><?php echo $userCount; ?></p>
        </div>
        <div class="kpi-card">
            <h3>Products</h3>
            <p><?php echo $productCount; ?></p>
        </div>
        <div class="kpi-card">
            <h3>Orders</h3>
            <p><?php echo $orderCount; ?></p>
        </div>
        <div class="kpi-card">
            <h3>Revenue</h3>
            <p>₹<?php echo number_format($revenue,2); ?></p>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="ordersChart"></canvas>
    </div>
</div>

<?php include 'admin_footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('ordersChart').getContext('2d');
    const data = {
        labels: [<?php foreach($chartData as $d) echo '"'.$d['date'].'",'; ?>],
        datasets: [{
            label: 'Orders per day',
            data: [<?php foreach($chartData as $d) echo $d['count'].','; ?>],
            backgroundColor: 'rgba(255,77,136,0.2)',
            borderColor: 'rgba(255,77,136,1)',
            borderWidth: 1,
            fill: true,
            tension:0.4
        }]
    };
    new Chart(ctx, {type:'line', data:data, options:{scales:{y:{beginAtZero:true}}}});
</script>
</body>
</html>