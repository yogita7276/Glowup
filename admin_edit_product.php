<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin_email'])){
    header('Location: admin_login.php');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    header('Location: admin_products.php');
    exit();
}

// fetch existing
$res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($res);
if(!$product){
    header('Location: admin_products.php');
    exit();
}

$message='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $img = $_FILES['image'];

    if($name==''||$price<=0){
        $message='Name and price are required';
    } else {
        $filename = $product['image'];
        if($img['error']===0){
            $target = 'productimg/'.basename($img['name']);
            if(move_uploaded_file($img['tmp_name'],$target)){
                // delete old file
                @unlink('productimg/'.$product['image']);
                $filename = $img['name'];
            }
        }
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, image=? WHERE id=?");
        $stmt->bind_param('sdsi',$name,$price,$filename,$id);
        $stmt->execute();
        header('Location: admin_products.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="Home.css">
</head>
<body>
<?php include 'admin_header.php'; ?>

<div class="form-container">
    <h2>Edit Product</h2>
    <?php if($message) echo "<p style='color:red;'>$message</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
        <label>Image (leave blank to keep current)</label>
        <input type="file" name="image" accept="image/*">
        <div style="margin:10px 0;"><img src="productimg/<?php echo $product['image']; ?>" width="80"></div>
        <button type="submit">Update Product</button>
    </form>
</div>

<?php include 'admin_footer.php'; ?>
</body>
</html>