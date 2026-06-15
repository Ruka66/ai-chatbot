<?php

@include 'mongo_conn.php'; // MongoDB connection
require 'vendor/autoload.php';
use MongoDB\BSON\ObjectId;

// Check if ID is provided
if (!isset($_GET['edit']) || empty($_GET['edit'])) {
   echo "<p class='message'>Product ID is missing.</p>";
   exit;
}

$id = $_GET['edit'];

$message = [];

if (isset($_POST['update_product'])) {
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_FILES['product_image']['name'];
   $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
   $product_image_folder = 'uploaded_img/' . $product_image;

   if (empty($product_name) || empty($product_price) || empty($product_image)) {
      $message[] = 'Please fill out all fields!';
   } else {
      $update_data = [
         'name' => $product_name,
         'price' => $product_price,
         'image' => $product_image
      ];

      try {
         $result = $db->products->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => $update_data]
         );

         if ($result->getModifiedCount() > 0) {
            move_uploaded_file($product_image_tmp_name, $product_image_folder);
            header('Location: products.php');
            exit;
         } else {
            $message[] = 'Product update failed or no changes made.';
         }
      } catch (Exception $e) {
         $message[] = 'Error: ' . $e->getMessage();
      }
   }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Product</title>
   <link rel="stylesheet" href="csss/styles.css">
   <style>
      .message {
         display: block;
         padding: 10px;
         background-color: #ffc;
         border: 1px solid #ccc;
         margin: 15px auto;
         width: 80%;
         text-align: center;
         color: #333;
         font-weight: bold;
      }
      .btn {
         display: inline-block;
         padding: 10px 20px;
         background-color: #333;
         color: #fff;
         text-decoration: none;
         border: none;
         cursor: pointer;
         margin-top: 10px;
      }
      .btn:hover {
         background-color: tomato;
      }
      .box {
         width: 100%;
         padding: 10px;
         margin: 10px 0;
         border: 1px solid #ccc;
         border-radius: 4px;
      }
      .container {
         width: 500px;
         margin: 50px auto;
         padding: 20px;
         box-shadow: 0 0 10px rgba(0,0,0,0.1);
      }
   </style>
</head>
<body>

<?php
if (!empty($message)) {
   foreach ($message as $msg) {
      echo '<span class="message">' . $msg . '</span>';
   }
}
?>

<div class="container">
   <div class="admin-product-form-container centered">

      <?php
         try {
            $product = $db->products->findOne(['_id' => new ObjectId($id)]);
         } catch (Exception $e) {
            echo "<p class='message'>Invalid Product ID.</p>";
            exit;
         }

         if ($product) {
      ?>

     <form action="" method="post" enctype="multipart/form-data">
      <h3 class="title">Update the product</h3>
      <input type="text" class="box" name="product_name" value="<?php echo $product['name']; ?>" placeholder="Enter the product name">
      <input type="number" min="0" class="box" name="product_price" value="<?php echo $product['price']; ?>" placeholder="Enter the product price">
      <input type="file" class="box" name="product_image" accept="image/png, image/jpeg, image/jpg" required>
      <input type="submit" value="Update Product" name="update_product" class="btn">
      <a href="products.php" class="btn">Go Back</a>
   </form>
<?php
   } else {
      echo "<p class='message'>Product not found.</p>";
   }
?>
   </div>
</div>

</body>
</html>
