<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin_email'])){
    header('Location: admin_login.php');
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="Home.css">
    <style>
        .actions a{margin-right:8px;}
        table{width:90%; margin:20px auto; border-collapse:collapse;}
        th,td{padding:10px; border:1px solid #ccc;}
        th{background:#ff69b4;color:white;}
        img.thumb{width:60px;}
    </style>
</head>
<body>
<?php include 'admin_header.php'; ?>

<div style="text-align:center; margin-top:20px;"><a href="admin_add_product.php" class="more-btn">Add New Product</a></div>

<table>
    <tr><th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Actions</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td>₹<?php echo $row['price']; ?></td>
        <td><img class="thumb" src="productimg/<?php echo $row['image']; ?>"></td>
        <td class="actions">
            <a href="admin_edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>
            <a href="admin_products.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include 'admin_footer.php'; ?>
</body>
</html>
<?php
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE id=$id"));
    if($row && $row['image']){
        @unlink('productimg/'.$row['image']);
    }
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header('Location: admin_products.php');
    exit();
}
?>