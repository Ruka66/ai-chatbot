<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <style>
        .search-form {
            background-color: Black;
            border-radius: 18px;
            box-shadow: 0 0 10px red;
            padding: 5px;
            width: 100%;
            max-width: 280px;
            margin: 0 auto; /* Center the form */
            display: flex;
            justify-content: space-between;
        }

        .search-form input[type="text"] {
            width: calc(100% - 50px); /* Adjust width based on button size */
            padding: 10px;
            border: 2px solid black;
            border-radius: 15px;
            font-size: 16px;
            margin-right: 10px;
        }

        .search-form input[type="text"]:focus {
            border-color: red;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .search-form button {
            width: 80px;
            padding: 10px;
            border: none;
            border-radius: 17px;
            background-color: white;
            color: black;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-form button:hover {
            background-color: red;
        }

        .header .flex .wishlist{
   margin-left: 2rem;
   font-size: 18px;
   color:var(--white);
   text-decoration: none;
}

.header .flex .wishlist:hover{
   color:red;
}

.header .flex .wishlist span{
   padding:.1rem .5rem;
   border-radius: .5rem;
   background-color: var(--white);
   color: black;
   font-size: 18px;
}
    </style>
</head>
<body>
   

<header class="header">

   <div class="flex">

      <a href="#" class="logo"><h2><span>X</span>Fashion</h2></a>

      <nav class="navbar">
         <a href="products.php">Home</a>
         <a href="men.html">Men</a>
         <a href="aboutus.html">About Us</a>
         <a href="Contact/contact.php">Contact Us</a>
      </nav>

      <?php
      
require 'vendor/autoload.php';
@include 'mongo_conn.php'; 


// Fetch Cart item count
$cart_count = $db->cart->countDocuments();

// Fetch Wishlist item count
$wishlist_count = $db->wishlist->countDocuments();
      ?>

      <a href="cart.php" class="cart">Cart <span><?php echo $cart_count; ?></span></a>
      
     <a href="wishlist.php" class="wishlist">Wishlist <i class="fas fa-heart"></i> <span><?php echo $wishlist_count; ?></span></a>

      <a href="log/login_form.php" class="login-button">Sign Up</a>

      <form class="search-form" action="search_results.php" method="GET">
        <input type="text" name="query" placeholder="Search for products" required>
        <button type="submit">Search</button>
      </form>

   </div>

</header>


</body>
</html>