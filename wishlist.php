<?php
require __DIR__ . '/vendor/autoload.php'; // Adjust path to your vendor/autoload.php

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

$message = '';

$client = new Client("mongodb://localhost:27017");
$wishlistCollection = $client->xfashion_db->wishlist;
$cartCollection = $client->xfashion_db->cart;

// Remove from wishlist
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];

    try {
        $wishlistCollection->deleteOne(['_id' => new ObjectId($id)]);
        header('Location: wishlist.php');
        exit();
    } catch (Exception $e) {
        $message = "Failed to remove item: " . $e->getMessage();
    }
}

// Add to cart
if (isset($_GET['add_to_cart'])) {
    $id = $_GET['add_to_cart'];

    try {
        $wishlistItem = $wishlistCollection->findOne(['_id' => new ObjectId($id)]);
        if ($wishlistItem) {
            $productName = $wishlistItem['name'];
            $productPrice = $wishlistItem['price'];
            $productImage = $wishlistItem['image'];
            $productQuantity = 1;

            $existingCartItem = $cartCollection->findOne(['name' => $productName]);

            if ($existingCartItem) {
                $message = 'Product already added to cart';
            } else {
                $insertResult = $cartCollection->insertOne([
                    'name' => $productName,
                    'price' => $productPrice,
                    'image' => $productImage,
                    'quantity' => $productQuantity
                ]);
                if ($insertResult->getInsertedCount() === 1) {
                    $message = 'Product added to cart successfully';
                    $wishlistCollection->deleteOne(['_id' => new ObjectId($id)]);
                } else {
                    $message = 'Failed to add product to cart';
                }
            }
        } else {
            $message = "Wishlist item not found.";
        }
    } catch (Exception $e) {
        $message = "Error processing request: " . $e->getMessage();
    }
}

// Fetch all wishlist items
$wishlistItems = $wishlistCollection->find();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>Wishlist</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
   <link rel="stylesheet" href="css/button.css" />
   <style>
      /* Keep your existing CSS styles here */
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');
      :root {
         --blue:#090909; --red:tomato; --orange:orange; --black:#333; --white:#fff;
         --bg-color:#eee; --dark-bg:rgba(0,0,0,.7); --box-shadow:0 .5rem 1rem rgba(0,0,0,.1);
         --border:.1rem solid #999;
      }
      * {
         font-family: 'Poppins', sans-serif;
         margin:0; padding:0; box-sizing: border-box; outline: none; border:none;
         text-decoration: none; text-transform: capitalize;
      }
      .container {
         max-width: 900px; margin:0 auto;
      }
      .card { transition: transform 0.5s; }
      .card:hover { transform: scale(1.05); }
      section { padding:2rem; }
      .heading {
         text-align: center; font-size: 3.5rem; text-transform: uppercase;
         color:var(--black); margin-bottom: 2rem; text-decoration: none;
      }
      .btn, .option-btn, .delete-btn {
         display: block; width: 100%; text-align: center;
         background-color: black; color:var(--white); font-size: 15px;
         padding:1.2rem 3rem; border-radius: .5rem; cursor: pointer; margin-top: 1rem;
      }
      .btn:hover, .option-btn:hover, .delete-btn:hover {
         background-color: red;
      }
      .option-btn i, .delete-btn i {
         padding-right: .5rem;
      }
      .option-btn {
         background-color: var(--orange);
      }
      .delete-btn {
         margin-top: 0; background-color: var(--red);
      }
      .message {
         background-color: var(--blue);
         position: sticky; top:0; left:0; z-index: 10000;
         border-radius: .5rem; background-color: var(--white);
         padding:1.5rem 2rem; margin:0 auto; max-width: 1200px;
         display: flex; align-items: center; justify-content: space-between;
         gap:1.5rem;
      }
      .message span {
         font-size: 2rem; color:var(--black);
      }
      .message i {
         font-size: 2.5rem; color:var(--black); cursor: pointer;
      }
      .message i:hover {
         color:var(--red);
      }
      .header {
         background-color: black; position: sticky; top:0; left:0;
         z-index: 1000; text-decoration: none;
      }
      .header .flex {
         display: flex; align-items: center;
         padding:1.5rem 2rem; max-width: 1200px; margin:0 auto;
         text-decoration: none;
      }
      .header .flex .logo {
         margin-right: auto; font-size: 2.5rem; color:var(--white);
         text-decoration: none;
      }
      .header .flex .navbar a {
         margin-left: 20px; font-size: 18px; color:var(--white);
         text-decoration: none;
      }
      .header .flex .navbar a:hover {
         color:red;
      }
      .header .flex .cart {
         margin-left: 2rem; font-size: 18px; color:var(--white);
         text-decoration: none;
      }
      .header .flex .cart:hover {
         color:red;
      }
      .header .flex .cart span {
         padding:.1rem .5rem; border-radius: .5rem;
         background-color: var(--white); color: black; font-size: 18px;
      }
      .header .flex .wishlist {
         margin-left: 2rem; font-size: 18px; color:var(--white);
         text-decoration: none;
      }
      .header .flex .wishlist:hover {
         color:red;
      }
      .header .flex .wishlist span {
         padding:.1rem .5rem; border-radius: .5rem;
         background-color: var(--white); color: black; font-size: 18px;
      }
      .login-button {
         margin-left: 20px;
         background-color: rgb(255, 255, 255);
         color: black;
         border-radius: 50px;
         font-size: 14px;
         padding: 8px 20px;
         text-decoration: none;
         font-weight: 600;
      }
      .login-button:hover {
         background-color: rgb(255, 0, 0);
      }
      .logo h2 {
         font-size: xx-large;
      }
      .logo h2 span {
         color: red;
      }
   </style>
</head>
<body>

<br><br>

<center><h2>Your Wishlist</h2></center>

<div class="container mt-5">
   <!-- Display the message -->
   <?php if($message !== ''): ?>
      <div class="alert alert-info">
         <?php echo htmlspecialchars($message); ?>
      </div>
   <?php endif; ?>

   <div class="row">
      <?php foreach($wishlistItems as $row): ?>
         <div class="col-md-4 mb-4">
            <div class="card">
               <img src="uploaded_img/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
               <div class="card-body">
                  <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                  <p class="card-text">$<?php echo htmlspecialchars($row['price']); ?>/-</p>
                  <a href="wishlist.php?add_to_cart=<?php echo $row['_id']; ?>" class="btn btn">Add to Cart</a>
                  <a href="wishlist.php?remove=<?php echo $row['_id']; ?>" class="btn btn">Remove</a>
               </div>
            </div>
         </div>
      <?php endforeach; ?>
   </div>
</div>

<br><br>
<center>
 <div class="card-bodyy">
    <a href="http://localhost/Project/log/user_page.php" class="btn btn">Go To My Dashboard</a>
  </div>
</center>
<br><br>

</body>
</html>
