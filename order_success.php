<?php
session_start();
if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success | GlowUp</title>

    <style>
        body {
            background: url('order-success-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        /* SUCCESS BOX */
        .success-box {
            width: 400px;
            margin: 200px auto 50px auto; /* box thoda khali */
            background: rgba(255,255,255,0.92);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.15);
            text-align: center;
            position: relative;
            z-index: 2;
        }

        /* HEADING ANIMATION */
        #order-text span {
            opacity: 0;
            display: inline-block;
            transform: translateY(-20px);
            animation: fadeInUp 0.5s forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-box h2 {
            color: #28a745;
            margin-bottom: 15px;
        }

        .success-box p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .success-box a {
            display: inline-block;
            padding: 10px 20px;
            background: #ff4d88;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            margin: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .success-box a:hover {
            background: #e6005c;
            transform: translateY(-2px);
        }

        /* STARS ✨ */
        .star {
            position: fixed;
            width: 10px;
            height: 10px;
            background: gold;
            border-radius: 50%;
            animation: starFall 1.6s linear forwards;
            z-index: 1;
        }

        @keyframes starFall {
            from {
                transform: translateY(-20px) rotate(0deg);
                opacity: 1;
            }
            to {
                transform: translateY(200px) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>

<body>

<div class="success-box">
    <h2 id="order-text">🎉 Order Placed Successfully!</h2>
    <p>Thank you for shopping with GlowUp.</p>
    <a href="home.php">Back to Home</a>
    <a href="my_orders.php">View My Orders</a>
</div>


<script>
/* WORD BY WORD ANIMATION */
const text = "🎉 Order Placed Successfully!";
const orderText = document.getElementById("order-text");
orderText.innerHTML = "";

text.split(" ").forEach((word, index) => {
    const span = document.createElement("span");
    span.textContent = word + " ";
    span.style.animationDelay = (index * 0.3) + "s";
    orderText.appendChild(span);
});

/* FLYING STARS ✨ */
for(let i = 0; i < 25; i++){
    const star = document.createElement("div");
    star.className = "star";
    star.style.left = Math.random() * 100 + "vw";
    star.style.top = "0px";
    star.style.animationDelay = Math.random() * 0.5 + "s";
    document.body.appendChild(star);

    setTimeout(() => star.remove(), 1600);
}
</script>

</body>
</html>