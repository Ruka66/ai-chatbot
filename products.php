<?php
@include 'mongo_conn.php';

$message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = $_POST['email'];
$collection = $db->subscribers;

try {
    $collection->insertOne(['email' => $email]);
    $message = "Thank you for subscribing!";
} catch (Exception $e) {
    $message = "Error: " . $e->getMessage();
}

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>products</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <script src="https://kit.fontawesome.com/984581c00f.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
   /* Designers Section Styles */
.designers-section {
    padding: 100px 0;
    background-color: white;
}

.designers-section .subtitle {
    font-size: 20px; /* Change this value (original was 15px) */
}

.designers-section .section-title h2 {
    font-size: 3rem; /* Change this value (matches the first one) */
}

.designer-item {
    text-align: center;
    margin-bottom: 50px;
    position: relative;
}

/* Container for animation elements */
.designer-pic-container {
    position: relative;
    width: 240px;
    height: 240px;
    margin: 0 auto 30px;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Frame for the red border */
.designer-pic-frame {
    width: 220px;
    height: 220px;
    border-radius: 50%;
    border: 5px solid black;
    padding: 5px;
    background: white;
    position: relative;
    z-index: 3;
    transition: all 0.5s ease;
    box-sizing: border-box;
    overflow: hidden;
}

/* Actual image */
.designer-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: block;
}

/* Light ring animation */
.light-ring {
    position: absolute;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    border: 5px solid transparent;
    border-top-color: #f31c04ff; /* Red color */
    animation: rotateLight 6s linear infinite;
    z-index: 2;
    box-sizing: border-box;
}

/* Glow effect */
.light-glow {
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(231,76,60,0.3) 0%, transparent 70%);
    animation: pulse 3s infinite;
    z-index: 1;
}

/* Text styles */
.designer-item h4 {
    font-size: 25px;
    margin-bottom: 10px;
    font-family: 'Playfair Display', serif;
    color: #1a1a1a;
}

.designer-item .title {
    color: red;
    font-weight: 500;
    font-size: 15px;
    margin-bottom: 15px;
    display: block;
}

.subtitle {
    font-size: 15px;
    color: #777;
}

/* Hover effects */
.designer-pic-frame:hover {
    transform: scale(1.05);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.designer-item:hover .light-ring {
    border-top-color: #c0392b; /* Darker red */
    border-width: 4px;
    filter: drop-shadow(0 0 10px rgba(231, 76, 60, 0.9));
    animation-duration: 3s;
}

.designer-item:hover .light-glow {
    animation-duration: 1.5s;
    background: radial-gradient(circle, rgba(231,76,60,0.4) 0%, transparent 70%);
}

/* Animations */
@keyframes rotateLight {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes pulse {
    0% { opacity: 0.5; transform: scale(0.98); }
    50% { opacity: 0.8; transform: scale(1.02); }
    100% { opacity: 0.5; transform: scale(0.98); }
}
       
/* Ultra-Premium Hero Styles - EXACTLY AS BEFORE */
.luxury-hero {
  position: relative;
  height: 85vh;
  overflow: hidden;
  background: #000;
}

.luxury-hero-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0.85;
  filter: grayscale(15%) contrast(110%);
  transition: transform 8s cubic-bezier(0.2, 0.96, 0.34, 1);
}

.luxury-hero:hover .luxury-hero-image {
  transform: scale(1.08);
}

.luxury-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    135deg, 
    rgba(0,0,0,0.7) 0%, 
    rgba(0,0,0,0.3) 50%, 
    rgba(0,0,0,0.7) 100%
  );
}

.luxury-content {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  color: #fff;
  width: 80%;
  max-width: 1200px;
  z-index: 10;
}

.luxury-title {
  font-family: 'Playfair Display', serif;
  font-size: 5.5rem;
  font-weight: 300;
  letter-spacing: 8px;
  margin-bottom: 1.5rem;
  text-transform: uppercase;
  opacity: 0;
  transform: translateY(30px);
  animation: fadeInUp 1.5s ease-out 0.3s forwards;
}

.luxury-subtitle {
  font-family: 'Montserrat', sans-serif;
  font-size: 1.2rem;
  font-weight: 300;
  letter-spacing: 6px;
  margin-bottom: 3rem;
  text-transform: uppercase;
  opacity: 0;
  transform: translateY(30px);
  animation: fadeInUp 1.5s ease-out 0.6s forwards;
}

.luxury-btn {
  display: inline-block;
  padding: 18px 45px;
  background: transparent;
  color: #fff;
  border: 1px solid #fff;
  font-family: 'Montserrat', sans-serif;
  font-size: 0.9rem;
  font-weight: 500;
  letter-spacing: 3px;
  text-transform: uppercase;
  text-decoration: none;
  transition: all 0.6s cubic-bezier(0.2, 0.96, 0.34, 1);
  opacity: 0;
  transform: translateY(30px);
  animation: fadeInUp 1.5s ease-out 0.9s forwards;
}

.luxury-btn:hover {
  background: rgba(255,255,255,0.15);
  letter-spacing: 5px;
}

.luxury-scroll-indicator {
  position: absolute;
  bottom: 40px;
  left: 50%;
  transform: translateX(-50%);
  color: rgba(255,255,255,0.7);
  font-family: 'Montserrat', sans-serif;
  font-size: 0.7rem;
  letter-spacing: 3px;
  text-transform: uppercase;
  opacity: 0;
  animation: fadeIn 1s ease-out 1.8s forwards;
}

.luxury-scroll-indicator:after {
  content: '';
  display: block;
  width: 1px;
  height: 60px;
  background: rgba(255,255,255,0.5);
  margin: 15px auto 0;
  animation: pulse 2.5s infinite;
}

@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes fadeIn {
  to {
    opacity: 1;
  }
}

@keyframes pulse {
  0%, 100% { height: 60px; opacity: 0.5; }
  50% { height: 90px; opacity: 1; }
}

/* Responsive Adjustments - EXACTLY AS BEFORE */
@media (max-width: 1200px) {
  .luxury-title {
    font-size: 4.5rem;
  }
}

@media (max-width: 768px) {
  .luxury-title {
    font-size: 3rem;
    letter-spacing: 5px;
  }
  
  .luxury-subtitle {
    font-size: 1rem;
    letter-spacing: 4px;
  }
  
  .luxury-btn {
    padding: 15px 35px;
  }
}

@media (max-width: 480px) {
  .luxury-title {
    font-size: 2.2rem;
    letter-spacing: 3px;
  }
  
  .luxury-subtitle {
    font-size: 0.9rem;
    letter-spacing: 2px;
    margin-bottom: 2rem;
  }
}



.header-container {
    position: relative;
    width: 100%;
  }
  
  .header-image {
    width: 100%;
    display: block;
  }
  
  .shipping-banner {
    background-color: #f8f8f8;
    border-top: 1px solid #e1e1e1;
    border-bottom: 1px solid #e1e1e1;
    padding: 15px 0;
    font-family: 'Helvetica Neue', Arial, sans-serif;
    margin-top: -5px; /* Removes any potential gap */
  }
  
  .banner-container {
    display: flex;
    justify-content: space-around;
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
  }
  
  .banner-item {
    display: flex;
    align-items: center;
    color: #333;
    font-size: 14px;
    font-weight: 500;
  }
  
  .banner-item i {
    margin-right: 10px;
    color: #555;
    font-size: 18px;
  }
  
  .divider {
    color: #ddd;
  }

  /*Gender section*/

 .gender-section {
    display: flex;
    justify-content: center;
    gap: 20px;
    padding: 40px 20px;
    max-width: 1400px;
    margin: 0 auto;
  }
  
  .gender-card {
    position: relative;
    width: 100%;
    overflow: hidden;
    text-align: center;
    aspect-ratio: 6/3; /* Rectangular proportion */
  }
  
  .gender-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  
  .gender-card:hover .gender-image {
    transform: scale(1.03);
  }
  
  .gender-overlay {
    position: absolute;
    bottom: 40px;
    left: 0;
    right: 0;
    text-align: center;
  }
  
  .gender-title {
    font-family: 'Helvetica Neue', sans-serif;
    font-size: 2.5rem;
    font-weight: 300;
    color: white;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
  }
  
  .shop-button {
    display: inline-block;
    padding: 12px 30px;
    background-color: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid white;
    font-family: 'Helvetica Neue', sans-serif;
    font-size: 15px;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
  }
  
  .shop-button:hover {
    background-color: white;
    color: black;
  }
  
  @media (max-width: 768px) {
    .gender-section {
      flex-direction: column;
    }
    
    .gender-card {
      aspect-ratio: 2/3; /* Slightly taller rectangles on mobile */
    }
  }

  :root {
    --primary-color: #1a1a1a;
    --secondary-color: #f81a01ff;
    --light-color: #f9f9f9;
    --dark-color: #121212;
    --accent-color: #c0392b;
    --text-color: #333;
    --text-light: #777;
}

body {
    font-family: 'Montserrat', sans-serif;
    color: var(--text-color);
    overflow-x: hidden;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Playfair Display', serif;
    font-weight: 600;
}

.section-title {
    margin-bottom: 40px; /* Reduced from 60px */
    text-align: center;
}

.section-title h2 {
    font-size: 3rem; /* Reduced from 2.5rem */
    position: relative;
    display: inline-block;
    padding-bottom: 10px; /* Reduced from 15px */
}

.section-title h2 span {
    color: var(--secondary-color);
}

.section-title h2:after {
    content: '';
    position: absolute;
    width: 60px; /* Reduced from 80px */
    height: 2px;
    background-color: var(--secondary-color);
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
}

.products-section {
    padding: 60px 0; /* Reduced from 100px */
}

.product-card {
    border: none;
    margin-bottom: 0px; /* Reduced from 30px */
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
    background-color: var(--light-color);
    width: 270px;
    margin-bottom: 30px;
}

.product-card img {
    transition: all 0.5s ease;
    height: 380px; /* Added fixed height */
    object-fit: cover; /* Ensures images maintain aspect ratio */
    width: 100%;
}

.product-card:hover img {
    transform: scale(1.03); /* Reduced from 1.05 */
}

.product-card .card-body {
    padding: 15px; /* Reduced from 20px */
    text-align: center;
}

.product-card h5 {
    font-size: 20px; /* Reduced size */
    margin-bottom: 10px; /* Reduced spacing */
}

.btn-outline-red {
    background-color: transparent;
    color: var(--secondary-color);
    border: 1px solid var(--secondary-color); /* Thinner border */
    padding: 8px 20px; /* Reduced from 12px 30px */
    border-radius: 0;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 1px;
    transition: all 0.3s ease;
}

.btn-outline-red:hover {
    background-color: black;
    color: white;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .section-title h2 {
        font-size: 1.8rem; /* Adjusted */
    }
    
    .product-card img {
        height: 150px; /* Smaller on tablets */
    }
}

@media (max-width: 576px) {
    .section-title h2 {
        font-size: 1.5rem; /* Smaller on mobile */
    }
    
    .product-card img {
        height: 120px; /* Smaller on mobile */
    }
    
    .btn-outline-red {
        padding: 6px 15px; /* Smaller on mobile */
        font-size: 0.75rem; /* Smaller on mobile */
    }
}


.container {
    padding-left: 48px !important;
    padding-right: 35px !important;
    max-width: 100%;
}

/* Adjust Bootstrap grid gutters */
.row {
    --bs-gutter-x: 0.5rem; /* Reduce horizontal gap */
    margin-left: -6px;
    margin-right: -6px;
}

.col-lg-3, .col-md-6 {
    padding-left: 20px !important;
    padding-right: 20px !important;
}

/* Slide Container */
  .luxury-slide {
    position: relative;
    width: 100%;
    height: 70vh; /* Adjust this value to change height (70vh = 70% of viewport height) */
    min-height: 500px; /* Minimum height */
    overflow: hidden;
    margin: 40px 0;
  }

  /* Slide Image with Parallax Effect */
  .luxury-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transform: scale(1.1);
    transition: transform 8s cubic-bezier(0.2, 0.96, 0.34, 1);
    will-change: transform;
  }

  /* Hover Zoom Effect */
  .luxury-slide:hover img {
    transform: scale(1.15);
  }

  /* Overlay for Better Text Visibility */
  .luxury-slide::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.5) 100%);
  }

  /* Slide Content */
  .slide-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
    z-index: 2;
    width: 80%;
    max-width: 1200px;
    opacity: 0;
    transition: opacity 1.5s ease, transform 1.5s ease;
    transform: translate(-50%, -40%);
  }

  .luxury-slide:hover .slide-content {
    opacity: 1;
    transform: translate(-50%, -50%);
  }

  /* Slide Text Styling */
  .slide-content h2 {
    font-family: 'Playfair Display', serif;
    font-size: 4rem;
    font-weight: 300;
    letter-spacing: 5px;
    margin-bottom: 20px;
    text-transform: uppercase;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
  }

  .slide-content p {
    font-family: 'Montserrat', sans-serif;
    font-size: 1.2rem;
    letter-spacing: 3px;
    margin-bottom: 30px;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
  }

  /* Slide Button */
  .slide-btn {
    display: inline-block;
    padding: 15px 40px;
    background-color: transparent;
    color: white;
    border: 1px solid white;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.9rem;
    font-weight: 500;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.5s ease;
  }

  .slide-btn:hover {
    background-color: white;
    color: black;
  }

  /* Floating Particles Effect */
  .particles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
    overflow: hidden;
  }

  .particle {
    position: absolute;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    animation: float 15s infinite linear;
  }

  @keyframes float {
    0% { transform: translateY(0) rotate(0deg); opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 1; }
    100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; }
  }

  /* Responsive Adjustments */
  @media (max-width: 1200px) {
    .slide-content h2 {
      font-size: 3rem;
    }
  }

  @media (max-width: 768px) {
    .luxury-slide {
      height: 60vh;
      min-height: 400px;
    }
    
    .slide-content h2 {
      font-size: 2rem;
    }
    
    .slide-content p {
      font-size: 1rem;
    }
  }

  /*Email*/
  
  .email-contact-card {
    background-color: #ffffff;
    border: none;
    border-top: 3px solid #f31c04;
    padding: 30px 20px;
    margin: 30px 0;
    width: 100%;
    text-align: center;
    font-size: 20px;
    transform: none !important;
    transition: none !important;
  }

  .card-title {
    font-size: 30px;
  }

  .email-contact-card:hover {
    transform: none !important;
    box-shadow: none !important;
  }

  .email-contact-btn {
    background-color: #050505ff;
    color: white;
    border: none;
    padding: 10px 40px;
    font-size: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;        
    height: 50px; 
  }

  .email-contact-btn:hover {
    background-color: #ff0404ff; 
    color: white;
  }



   </style>
</head>
<body>
   

<?php include 'header.php'; ?>

<div class="luxury-hero">
  <img src="img.jpg" alt="Luxury Fashion" class="luxury-hero-image">
  <div class="luxury-overlay"></div>
  <div class="luxury-content">
    <h1 class="luxury-title">Timeless Elegance</h1>
    <p class="luxury-subtitle">Discover our exclusive collection</p>
    <a href="#latest-products" class="luxury-btn">Explore Now</a>
  </div>
  <div class="luxury-scroll-indicator">Scroll</div>
</div>
<!-- Feature section -->
<div class="shipping-banner">
    <div class="banner-container">
      <div class="banner-item">
        <i class="fas fa-truck"></i>
        <span>Fast & Free Shipping Over $100</span>
      </div>
      
      <div class="divider">|</div>
      
      <div class="banner-item">
        <i class="fas fa-headset"></i>
        <span>24/7 Customer Support</span>
      </div>
      
      <div class="divider">|</div>
      
      <div class="banner-item">
        <i class="fas fa-gift"></i>
        <span>Premium Gift Wrapping</span>
      </div>
    </div>
  </div>
</div>

<!-- Feature section end -->

<!-- Gender section -->

<div class="gender-section">
  <div class="gender-card">
    <img src="men cloth.jpg" alt="Men's Collection" class="gender-image">
    <div class="gender-overlay">
      <a href="#latest-products" class="shop-button">Shop Now</a>
    </div>
  </div>
  
  <div class="gender-card">
    <img src="women cloth.jpg" alt="Women's Collection" class="gender-image">
    <div class="gender-overlay">
      <a href="#latest-products" class="shop-button">Shop Now</a>
    </div>
  </div>
</div>

<!-- Gender section End -->


<!-- products section -->

<section class="products-section" id="products">
  <div id="latest-products" class="container mt-5">
    <div class="container">
        <div class="section-title">
            <h2 data-aos="fade-up">Discover our <span>latest creations</span></h2>
        </div>
        
        <div class="row">
            <?php
            $collection = $db->products;
            $select_products = $collection->find();
            $delay = 0;

            foreach ($select_products as $fetch_product) {
                $image = isset($fetch_product->image) ? $fetch_product->image : 'default.jpg';
                $name = isset($fetch_product->name) ? $fetch_product->name : 'Unnamed Product';
                $productId = isset($fetch_product->_id) ? $fetch_product->_id : '';
                $delay += 100;
            ?>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="product-card">
                        <img src="uploaded_img/<?php echo $image; ?>" class="card-img-top" alt="<?php echo $name; ?>">
                        <div class="card-body">
                            <h5><?php echo $name; ?></h5>
                            <a href="product_detail.php?product_id=<?php echo $productId; ?>" class="btn btn-outline-red">VIEW DETAILS</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Smooth scroll script (unchanged from original) -->
<script>
document.querySelector('.luxury-btn').addEventListener('click', function(e) {
    e.preventDefault();
    document.querySelector('#latest-products').scrollIntoView({
        behavior: 'smooth'
    });
});
</script>


<div class="luxury-slide">
  <img src="slide.jpg" alt="Luxury Fashion Slide">
  
  <!-- Floating Particles -->
  <div class="particles" id="particles-js"></div>
  
  <!-- Slide Content -->
  <div class="slide-content">
    <h2>NEW COLLECTION</h2>
    <p>Discover our latest designs for the season</p>
    <a href="men.html" class="slide-btn">SHOP NOW</a>
  </div>
</div>

<script>
  // Create floating particles
  document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('particles-js');
    const particleCount = 15;
    
    for (let i = 0; i < particleCount; i++) {
      const particle = document.createElement('div');
      particle.classList.add('particle');
      
      // Random properties
      const size = Math.random() * 10 + 5;
      const posX = Math.random() * 100;
      const delay = Math.random() * 15;
      const duration = Math.random() * 10 + 15;
      
      particle.style.width = `${size}px`;
      particle.style.height = `${size}px`;
      particle.style.left = `${posX}%`;
      particle.style.bottom = `-${size}px`;
      particle.style.animationDelay = `${delay}s`;
      particle.style.animationDuration = `${duration}s`;
      
      container.appendChild(particle);
    }
  });
</script>

<!--end-->



<section class="milestones-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-sm-6">
                <div class="milestone">
                    <h2>1374</h2>
                    <p>Happy Customers</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="milestone">
                    <h2>356</h2>
                    <p>Daily Sales</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="milestone">
                    <h2>57k</h2>
                    <p>IG Followers</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="milestone">
                    <h2>24/7</h2>
                    <p>Open Hours</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Milestones section end -->




  <!-- Designers Section -->
<section class="designers-section">
    <div class="container">
        <div class="section-title">
            <h2>CREATIVE <span>DESIGNERS</span></h2>
            <p class="subtitle">The masterminds behind our collections</p>
        </div>
        
        <div class="row">
            <!-- Designer 1 -->
            <div class="col-lg-3 col-sm-6">
                <div class="designer-item">
                    <div class="designer-pic-container">
                        <div class="light-ring"></div>
                        <div class="light-glow"></div>
                        <div class="designer-pic-frame">
                            <img src="images/designer (1).jpg" alt="Michael Smith" class="designer-img">
                        </div>
                    </div>
                    <h4>Michael Smith</h4>
                    <span class="title">Creative Director</span>
                    <p>His visionary approach has redefined modern luxury fashion</p>
                </div>
            </div>
            
            <!-- Designer 2 -->
            <div class="col-lg-3 col-sm-6">
                <div class="designer-item">
                    <div class="designer-pic-container">
                        <div class="light-ring"></div>
                        <div class="light-glow"></div>
                        <div class="designer-pic-frame">
                            <img src="images/designer (2).jpg" alt="Jessica Black" class="designer-img">
                        </div>
                    </div>
                    <h4>Jessica Black</h4>
                    <span class="title">Head of Womenswear</span>
                    <p>Her designs celebrate the modern woman's strength and grace</p>
                </div>
            </div>
            
            <!-- Designer 3 -->
            <div class="col-lg-3 col-sm-6">
                <div class="designer-item">
                    <div class="designer-pic-container">
                        <div class="light-ring"></div>
                        <div class="light-glow"></div>
                        <div class="designer-pic-frame">
                            <img src="images/designer (4).jpg" alt="James Brown" class="designer-img">
                        </div>
                    </div>
                    <h4>James Brown</h4>
                    <span class="title">Head of Menswear</span>
                    <p>Pioneer of architectural tailoring in contemporary menswear</p>
                </div>
            </div>
            
            <!-- Designer 4 -->
            <div class="col-lg-3 col-sm-6">
                <div class="designer-item">
                    <div class="designer-pic-container">
                        <div class="light-ring"></div>
                        <div class="light-glow"></div>
                        <div class="designer-pic-frame">
                            <img src="images/designer (3).jpg" alt="Paula Carlton" class="designer-img">
                        </div>
                    </div>
                    <h4>Paula Carlton</h4>
                    <span class="title">Textile Innovator</span>
                    <p>Revolutionizing sustainable luxury fabrics and techniques</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Designers section end -->



<!--Testimonials-->
<section class="testimonials-section">
    <div class="container">
        <div class="section-title text-center">
            <h2>Customer <span>Reviews</span></h2>
        </div>
        <div class="row">
            <div class="col-lg-3 col-sm-6">
                <div class="testimonials-item">
                    
                    <h4>Michael Smith</h4>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <br><br>
                    <p>I have been using it for two weeks and I am very pleased with how they do not slip in.</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="testimonials-item">
                
                    <h4>Jessica Black</h4>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <br><br>
                    <p>I had enough doubts to buy, but when they arrived I really liked how they are, they are comfortable.</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="testimonials-item">
                    
                    <h4>James Brown</h4>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <br><br>
                    <p>Excellent design, they arrived in perfect time, if there is a complaint.</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="testimonials-item">
                    
                    <h4>Paula Carlton</h4>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <i class="fa-solid fa-star" style="color: #030303;"></i>
                    <br><br>
                    <p>The purchase and delivery was good. They arrived in perfect condition.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Testimonials-->

<br><br><br>

<!--Customization-->

<div class="card email-contact-card">
  <div class="card-body">
    <h2 class="card-title">EMAIL US</h2>
    <p class="card-text">Contact Us Via Email</p>
    <a href="http://localhost/Project/Contact/contact.php" class="btn email-contact-btn">EMAIL</a>
  </div>
</div>

<!--End Customization-->

<!--footer-->
<footer class="footer-section">
<div class="footer-newsletter">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <h2>Our <span>Newsletter</span></h2>
                        <h6>Subscribe to our newsletter to know about upcoming news and offers</h6>
                    </div>
                    <div class="col-lg-6">
                        <form action="products.php" method="post">
                            <input type="email" name="email" required>
                            <input type="submit" value="Subscribe">
                        </form><br>
                        <?php if (!empty($message)) : ?>
                            <p><?php echo $message; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-sm-6">
        <div class="footer-widget">
          <h3>Location</h3>
          <div class="fw-info-box">
            <img src="C:\Users\Administrator\Downloads\New folder (8)\New folder (2)\1.png" alt="">
            <div class="fw-info-text">
              <p>1525  Matale Road, Kandy</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="footer-widget">
          <h3>Telephone</h3>
          <div class="fw-info-box">
            <img src="C:\Users\Administrator\Downloads\New folder (8)\New folder (2)\2.png" alt="">
            <div class="fw-info-text">
              <p>+94 425 456 985</p>
              <p>+94 562 846 257</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="footer-widget">
          <h3>E-mail</h3>
          <div class="fw-info-box">
            <img src="C:\Users\Administrator\Downloads\New folder (8)\New folder (2)\3.png" alt="">
            <div class="fw-info-text">
              <p>Contact@xfashion.com</p>
              <p>Help@xfashion.com</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="footer-widget">
          <h3>Social Media</h3>
          <div class="fw-info-box">
            <img src="C:\Users\Administrator\Downloads\New folder (8)\New folder (2)\4.png" alt="">
            <div class="social-links">
              <a href="#"><i class="fa fa-pinterest"></i></a>
              <a href="#"><i class="fa fa-facebook"></i></a>
              <a href="#"><i class="fa fa-twitter"></i></a>
              <a href="#"><i class="fa fa-dribbble"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="col-md-6 order-1 order-md-2">
      <ul class="footer-menu">
        <li><a href="file:///C:/Users/Administrator/Desktop/Website%20Project/Home%20Page/xfashion.html">Home</a></li>
        <li><a href="file:///C:/Users/Administrator/Desktop/Website%20Project/Woman%20Page/woman.html">Woman</a></li>
        <li><a href="file:///C:/Users/Administrator/Desktop/Website%20Project/Men%20Page/men.html">Men</a></li>
        <li><a href="file:///C:/Users/Administrator/Desktop/Website%20Project/About%20Us%20Page/aboutus.html">About Us</a></li>
        <li><a href="file:///C:/Users/Administrator/Desktop/Website%20Project/Contact%20Us%20Page/contactus.html">Contact Us</a></li>
      </ul>
    </div>
  </div>
</div>
        
</footer>
</body>
</html>