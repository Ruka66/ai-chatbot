<?php

require 'vendor/autoload.php';
@include 'mongo_conn.php'; 

use MongoDB\BSON\ObjectId;

if (isset($_POST['order_btn'])) {
   $name = $_POST['name'];
   $number = $_POST['number'];
   $email = $_POST['email'];
   $method = $_POST['method'];
   $flat = $_POST['flat'];
   $street = $_POST['street'];
   $city = $_POST['city'];
   $state = $_POST['state'];
   $country = $_POST['country'];
   $pin_code = $_POST['pin_code'];

   
   $cart_cursor = $db->cart->find();
   $cart_items = iterator_to_array($cart_cursor);
   $cart_total = count($cart_items);

   $product_name = [];
   $price_total = 0;

   foreach ($cart_items as $item) {
      $product_name[] = $item['name'] . ' (' . $item['quantity'] . ')';
      $price_total += $item['price'] * $item['quantity'];
   }

   if ($cart_total != 0) {
      $orderData = [
         'name' => $name,
         'number' => $number,
         'email' => $email,
         'method' => $method,
         'flat' => $flat,
         'street' => $street,
         'city' => $city,
         'state' => $state,
         'country' => $country,
         'pin_code' => $pin_code,
         'total_products' => implode(', ', $product_name),
         'total_price' => $price_total,
         'created_at' => new MongoDB\BSON\UTCDateTime(time() * 1000),
         'status' => 'completed'
      ];

      $insertResult = $db->orders->insertOne($orderData);

if ($insertResult->getInsertedCount() === 1) {

   // 🔁 Update 'sold' field for each product in the cart
   foreach ($cart_items as $item) {
      if (isset($item['product_id']) && isset($item['quantity'])) {
         $db->products->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($item['product_id'])],
            ['$inc' => ['sold' => $item['quantity']]]
         );
      }
   }

   // Clear the cart
   $db->cart->deleteMany([]);

   echo "
   <div class='order-message-container'>
      <div class='message-container'>
         <h3>Thank you for shopping!</h3>
         <div class='order-detail'>
            <span>" . implode(', ', $product_name) . "</span>
            <span class='total'> Total : $" . $price_total . "/- </span>
         </div>
         <div class='customer-details'>
            <p>Your name: <span>" . $name . "</span></p>
            <p>Your number: <span>" . $number . "</span></p>
            <p>Your email: <span>" . $email . "</span></p>
            <p>Your address: <span>" . $flat . ", " . $street . ", " . $city . ", " . $state . ", " . $country . " - " . $pin_code . "</span></p>
            <p>Your payment mode: <span>" . $method . "</span></p>
            <p>(*Pay when product arrives*)</p>
         </div>
         <a href='log/user_page.php' class='btn'>Go To My Dashboard</a>
      </div>
   </div>
   ";
} else {
   echo "<script>alert('Order failed to save.');</script>";
}

} else {
   echo "<script>alert('Cart is empty! Cannot place an order.');</script>";
}

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout</title>

   <!-- font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">

<section class="checkout-form">

   <h1 class="heading">Complete Your Order</h1>

   <form action="" method="post">

   <div class="display-order">
      <?php
         $cart_items = $db->cart->find();
         $grand_total = 0;
         $has_items = false;

         foreach ($cart_items as $item) {
            $has_items = true;
            $total_price = $item['price'] * $item['quantity'];
            $grand_total += $total_price;
            echo "<span>" . $item['name'] . " (" . $item['quantity'] . ")</span>";
         }

         if (!$has_items) {
            echo "<div class='display-order'><span>Your cart is empty!</span></div>";
         } else {
            echo "<span class='grand-total'> Grand Total : $" . $grand_total . "/- </span>";
         }
      ?>
   </div>

      <div class="flex">
         <div class="inputBox">
            <span>Your Name</span>
            <input type="text" placeholder="Enter your name" name="name" required>
         </div>
         <div class="inputBox">
            <span>Your Number</span>
            <input type="number" placeholder="Enter your number" name="number" required>
         </div>
         <div class="inputBox">
            <span>Your Email</span>
            <input type="email" placeholder="Enter your email" name="email" required>
         </div>
         <div class="inputBox">
            <span>Payment Method</span>
            <select name="method">
               <option value="cash on delivery" selected>Cash on Delivery</option>
               <option value="credit card">Credit Card</option>
               <option value="paypal">PayPal</option>
            </select>
         </div>
         <div class="inputBox">
            <span>Address Line 1</span>
            <input type="text" placeholder="Enter your address line 1" name="flat" required>
         </div>
         <div class="inputBox">
            <span>Address Line 2</span>
            <input type="text" placeholder="Enter your address line 2" name="street" required>
         </div>
         <div class="inputBox">
            <span>City</span>
            <input type="text" placeholder="Enter your city" name="city" required>
         </div>
         <div class="inputBox">
            <span>State</span>
            <input type="text" placeholder="Enter your state" name="state" required>
         </div>
         <div class="inputBox">
            <span>Country</span>
            <input type="text" placeholder="Enter your country" name="country" required>
         </div>
         <div class="inputBox">
            <span>Pin Code</span>
            <input type="text" placeholder="Enter your pin code" name="pin_code" required>
         </div>
      </div>
      <input type="submit" value="Order Now" name="order_btn" class="btn">
   </form>

</section>

</div>

<!-- custom js file link -->
<script src="js/script.js"></script>
</body>
</html>
