<?php

@include 'mongo_conn.php';
require 'vendor/autoload.php';
use MongoDB\BSON\ObjectId;

// Update quantity
if(isset($_POST['update_update_btn'])){
   $update_value = (int)$_POST['update_quantity'];
   $update_id = $_POST['update_quantity_id'];

   $db->cart->updateOne(
      ['_id' => new ObjectId($update_id)],
      ['$set' => ['quantity' => $update_value]]
   );
   header('location:cart.php');
   exit;
}

// Remove single item
if(isset($_GET['remove'])){
   $remove_id = $_GET['remove'];
   $db->cart->deleteOne(['_id' => new ObjectId($remove_id)]);
   header('location:cart.php');
   exit;
}

// Delete all items
if(isset($_GET['delete_all'])){
   $db->cart->deleteMany([]);
   header('location:cart.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>shopping cart</title>

   <!-- font awesome link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">

<section class="shopping-cart">

   <h1 class="heading">shopping cart</h1>

   <table>

      <thead>
         <th>image</th>
         <th>name</th>
         <th>price</th>
         <th>quantity</th>
         <th>total price</th>
         <th>action</th>
      </thead>

      <tbody>

         <?php 
         $cart_items = $db->cart->find();
         $grand_total = 0;

         foreach ($cart_items as $item) {
            $sub_total = $item['price'] * $item['quantity'];
            $grand_total += $sub_total;
         ?>

         <tr>
            <td><img src="uploaded_img/<?php echo $item['image']; ?>" height="100" alt=""></td>
            <td><?php echo $item['name']; ?></td>
            <td>$<?php echo number_format($item['price']); ?>/-</td>
            <td>
               <form action="" method="post">
                  <input type="hidden" name="update_quantity_id" value="<?php echo $item['_id']; ?>">
                  <input type="number" name="update_quantity" min="1" value="<?php echo $item['quantity']; ?>">
                  <input type="submit" value="update" name="update_update_btn">
               </form>   
            </td>
            <td>$<?php echo number_format($sub_total); ?>/-</td>
            <td><a href="cart.php?remove=<?php echo $item['_id']; ?>" onclick="return confirm('remove item from cart?')" class="delete-btn"> <i class="fas fa-trash"></i> remove</a></td>
         </tr>

         <?php } ?>

         <tr class="table-bottom">
            <td><a href="products.php" class="option-btn" style="margin-top: 0;">continue shopping</a></td>
            <td colspan="3">grand total</td>
            <td>$<?php echo number_format($grand_total); ?>/-</td>
            <td><a href="cart.php?delete_all" onclick="return confirm('are you sure you want to delete all?');" class="delete-btn"> <i class="fas fa-trash"></i> delete all </a></td>
         </tr>

      </tbody>

   </table>

   <div class="checkout-btn">
      <a href="checkout.php" class="btn <?= ($grand_total > 1)?'':'disabled'; ?>">proceed to checkout</a>
   </div>

</section>

</div>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
