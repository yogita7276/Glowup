<?php
session_start();
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Products | GlowUp</title>
    <link rel="stylesheet" href="Home.css">
    <style>
        body{
            background:#ffe6f0;
            font-family: Arial, sans-serif;
        }

        .products-container{
            display:flex;
            flex-wrap:wrap;
            justify-content:center;
            gap:25px;
            padding:40px;
        }

        .product-card{
            width:220px;
            background:white;
            padding:15px;
            border-radius:12px;
            text-align:center;
            box-shadow:0 0 12px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .product-card:hover{
            transform:translateY(-5px);
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .product-card img{
            width:100%;
            height:180px;
            object-fit:cover;
            border-radius:8px;
        }

        .product-card h3{
            margin:10px 0 5px;
            color:#ff4d88;
        }

        .product-card p{
            font-weight:bold;
        }

        .product-card button{
            background:#ff4d88;
            color:white;
            border:none;
            padding:10px 15px;
            border-radius:6px;
            cursor:pointer;
            margin-top:8px;
        }

        .product-card button:hover{
            background:#e6005c;
        }

        h2{
            text-align:center;
            margin-top:30px;
            color:#ff4d88;
        }
    </style>
</head>

<body>
<?php include 'header.php'; ?>


<h2>✨ Our Products ✨</h2>

<div class="products-container">

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="product-card">
        <img src="productimg/<?php echo $row['image']; ?>" alt="">
        <h3><?php echo ucfirst($row['name']); ?></h3>
        <p>₹<?php echo $row['price']; ?></p>

        <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
            <button type="submit">Add to Cart</button>
        </form>
    </div>
<?php } ?>

</div>

<?php include 'footer.php'; ?>
</body>
</html>