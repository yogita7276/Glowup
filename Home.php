<?php
session_start();
include("db.php"); // optional if you need DB on home page
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GlowUp | Beauty Products</title>
<link rel="stylesheet" href="Home.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Hero Section -->
<?php
// determine slider images
$sliderImgs = [];
for($i=1;$i<=3;$i++){
    if(file_exists("slider$i.jpg")) $sliderImgs[] = "slider$i.jpg";
}
?>
<section class="hero" <?php if(!$sliderImgs) echo "style=\"background-image: url('backgroundimage.jpeg');\""; ?> >
    <?php if($sliderImgs): ?>
        <div class="hero-slider">
            <?php foreach($sliderImgs as $img): ?>
                <div class="slide" style="background-image:url('<?php echo $img; ?>')"></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="hero-content">
        <a href="#products">
            <button>Shop Now</button>
        </a>
    </div>
</section>

<!-- Products Section -->
<section id="products" class="products">
    <h2>Our Products</h2>
    <div class="product-box">
        <div class="card">
            <img src="facecream.jpeg" alt="Product">
            <h3>Face Cream</h3>
            <p>₹499</p>
           <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_name" value="facecream">
            <input type="hidden" name="product_price" value="499">
            <button type="submit">Add to Cart</button>
        </form>
        </div>
        <div class="card">
            <img src="lipstick.jpeg" alt="Product">
            <h3>Lipstick</h3>
            <p>₹299</p>
            <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_name" value="lipstick">
            <input type="hidden" name="product_price" value="299">
            <button type="submit">Add to Cart</button>
        </form>
        </div>
        <div class="card">
            <img src="serum.jpeg" alt="Product">
            <h3>Hair Serum</h3>
            <p>₹399</p>
            <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_name" value="serum">
            <input type="hidden" name="product_price" value="399">
            <button type="submit">Add to Cart</button>
        </form>
        </div>
        </div>
        <div style="text-align:center; margin: 30px 0;">
    <a href="products.php" class="more-btn">Get More Products</a>
</div>
    
</section>

<script>
// simple slider rotation
(function(){
    const slides = document.querySelectorAll('.hero-slider .slide');
    if(slides.length > 1){
        let idx=0;
        slides[idx].classList.add('active');
        setInterval(()=>{
            slides[idx].classList.remove('active');
            idx=(idx+1)%slides.length;
            slides[idx].classList.add('active');
        },4000);
    }
})();
</script>

<!-- About Us -->
<section id="about-us">
  <h2>About Us</h2>
  <p>
    GlowUp provides premium beauty and skincare products designed to enhance your natural glow. 
    Our mission is to empower everyone to feel confident and radiant in their own skin.
  </p>
  <p>
    We believe in cruelty-free, high-quality, and eco-friendly products that are safe for all skin types.
    From daily skincare essentials to luxury beauty items, GlowUp ensures you get the best care.
  </p>
</section>

<!-- Contact -->
<section id="contact">
  <h2>Contact Us</h2>
  <p>Email: <a href="mailto:glowup@email.com">glowup@email.com</a></p>
  <p>Phone: +91 98765 43210</p>
  <p>Address: 123 Beauty Lane, Pune, Maharashtra, India</p>
  <p>Follow us on:
    <a href="#">Instagram</a> |
    <a href="#">Facebook</a> |
    <a href="#">Twitter</a>
  </p>
</section>

<?php include 'footer.php'; ?>

</body>
</html>