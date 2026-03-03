<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];

$query = "SELECT * FROM orders WHERE user_email='$user_email' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders | GlowUp</title>
<link rel="stylesheet" href="Home.css">

<style>
body{
    background:#ffe6f0;
    font-family: Arial, sans-serif;
}

.container{
    width: 80%;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#ff4d88;
}

table{
    width:100%;
    border-collapse: collapse;
    margin-top:20px;
}

th, td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}

th{
    background:#ff4d88;
    color:white;
}

tr:nth-child(even){
    background:#f9f9f9;
}
</style>
</head>

<body>
<?php include 'header.php'; ?>

<div class="container">
    <h2>My Orders</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>Address</th>
            <th>Pincode</th>
            <th>Date</th>
        </tr>

        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['fullname']."</td>
                        <td>".$row['mobile']."</td>
                        <td>".$row['address']."</td>
                        <td>".$row['pincode']."</td>
                        <td>".$row['order_date']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No orders found</td></tr>";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>

</body>
</html>