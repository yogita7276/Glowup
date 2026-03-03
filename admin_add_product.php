<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin_email'])){
    header('Location: admin_login.php');
    exit();
}

$message='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $img = $_FILES['image'];

    if($name==''||$price<=0||$img['error']!=0){
        $message='All fields are required and image must be uploaded';
    } else {
        $target = 'productimg/'.basename($img['name']);
        if(move_uploaded_file($img['tmp_name'],$target)){
            $stmt = $conn->prepare("INSERT INTO products (name,price,image) VALUES (?,?,?)");
            $stmt->bind_param('sds',$name,$price,$img['name']);
            $stmt->execute();
            header('Location: admin_products.php');
            exit();
        } else {
            $message='Unable to save image';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="Home.css">
</head>
<body>
<?php include 'admin_header.php'; ?>

<div class="form-container">
    <h2>Add New Product</h2>
    <?php if($message) echo "<p style='color:red;'>$message</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="name" required>
        <label>Price</label>
        <input type="number" step="0.01" name="price" required>
        <label>Image</label>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit">Add Product</button>
    </form>
</div>

<?php include 'admin_footer.php'; ?>
</body>
</html>