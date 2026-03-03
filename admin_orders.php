<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin_email'])){
    header('Location: admin_login.php');
    exit();
}

$query = "SELECT * FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Orders</title>
    <link rel="stylesheet" href="Home.css">
    <style>
        table{width:90%; margin:20px auto; border-collapse:collapse;}
        th,td{padding:10px; border:1px solid #ccc;}
        th{background:#ff69b4;color:white;}
        tr:nth-child(even){background:#f9f9f9;}
    </style>
</head>
<body>
<?php include 'admin_header.php'; ?>

<h2 style="text-align:center; margin-top:20px; color:#ff4d88;">All Orders</h2>

<table>
    <tr>
        <th>ID</th><th>User Email</th><th>Fullname</th><th>Mobile</th><th>Address</th><th>Pincode</th><th>Product</th><th>Price</th><th>Date</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['user_email']); ?></td>
        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
        <td><?php echo htmlspecialchars($row['mobile']); ?></td>
        <td><?php echo htmlspecialchars($row['address']); ?></td>
        <td><?php echo htmlspecialchars($row['pincode']); ?></td>
        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
        <td>₹<?php echo $row['product_price']; ?></td>
        <td><?php echo $row['order_date']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include 'admin_footer.php'; ?>
</body>
</html>