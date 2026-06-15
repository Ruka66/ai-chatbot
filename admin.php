<?php

@include 'mongo_conn.php';

use MongoDB\BSON\ObjectId;

if (isset($_POST['add_product'])) {
   $p_name = $_POST['p_name'];
   $p_price = $_POST['p_price'];
   $p_image = $_FILES['p_image']['name'];
   $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
   $p_image_folder = 'uploaded_img/' . $p_image;

   $insert_result = $db->products->insertOne([
      'name' => $p_name,
      'price' => $p_price,
      'image' => $p_image
   ]);

   if ($insert_result->getInsertedCount() > 0) {
      move_uploaded_file($p_image_tmp_name, $p_image_folder);
      $message[] = 'product add successfully';
   } else {
      $message[] = 'could not add the product';
   }
}

if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete_result = $db->products->deleteOne(['_id' => new ObjectId($delete_id)]);

   if ($delete_result->getDeletedCount() > 0) {
      header('location:admin.php');
      $message[] = 'product has been deleted';
   } else {
      header('location:admin.php');
      $message[] = 'product could not be deleted';
   }
}

if (isset($_POST['update_product'])) {
   $update_p_id = $_POST['update_p_id'];
   $update_p_name = $_POST['update_p_name'];
   $update_p_price = $_POST['update_p_price'];
   $update_p_image = $_FILES['update_p_image']['name'];
   $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'];
   $update_p_image_folder = 'uploaded_img/' . $update_p_image;

   $update_result = $db->products->updateOne(
      ['_id' => new ObjectId($update_p_id)],
      ['$set' => [
         'name' => $update_p_name,
         'price' => $update_p_price,
         'image' => $update_p_image
      ]]
   );

   if ($update_result->getModifiedCount() > 0) {
      move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
      $message[] = 'product updated successfully';
      header('location:admin.php');
   } else {
      $message[] = 'product could not be updated';
      header('location:admin.php');
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>admin panel</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
   .add-product-form{
      max-width: 600px;
      background-color: black;
      border-radius: 10px;
      padding:2rem;
      margin:0 auto;
      margin-top: 2rem;
   }
   .add-product-form h3{
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color:var(--white);
      text-transform: uppercase;
      text-align: center;
   }
   .add-product-form .box{
      text-transform: none;
      padding:1.2rem 1.4rem;
      font-size: 1.7rem;
      color:var(--black);
      border-radius: .5rem;
      background-color: var(--white);
      margin:1rem 0;
      width: 100%;
   }
   .display-product-table table{
      width: 100%;
      text-align: center;
   }
   .display-product-table table thead th{
      padding:1.5rem;
      font-size: 2rem;
      background-color: black;
      color:var(--white);
   }
   .display-product-table table td{
      padding:1.5rem;
      font-size: 2rem;
      color:var(--black);
   }
   .display-product-table table td:first-child{
      padding:0;
   }
   .display-product-table table tr:nth-child(even){
      background-color: var(--bg-color);
   }
   .display-product-table .empty{
      margin-bottom: 2rem;
      text-align: center;
      background-color: var(--bg-color);
      color:var(--black);
      font-size: 2rem;
      padding:1.5rem;
   }
   .btn {
      width: 300px;
      background-color: black;
      color: white;
      padding: 15px 30px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      text-decoration: none;
      display: inline-block;
      cursor: pointer;
      transition: background-color 0.3s ease;
   }
   .btn:hover {
      background-color: red;
   }
   .add-product-form .btn {
      width: 300px;
      background-color: red;
      color: white;
      padding: 15px 30px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      text-decoration: none;
      display: inline-block;
      cursor: pointer;
      transition: background-color 0.3s ease;
   }
   .add-product-form .btn:hover {
      background-color: gray;
   }
   .delete-btn {
      background-color: red;
   }
   .delete-btn:hover {
      background-color: black;
   }
   .option-btn {
      background-color: green;
   }
   .option-btn:hover {
      background-color: black;
   }
   </style>
</head>
<body>

<?php
if (isset($message)) {
   foreach ($message as $message) {
      echo '<div class="message"><span>' . $message . '</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
   };
}
?>

<?php include 'adminheader.php'; ?>

<div class="container">
<section>
<form action="" method="post" class="add-product-form" enctype="multipart/form-data">
   <h3>add a product</h3>
   <input type="text" name="p_name" placeholder="enter the product name" class="box" required>
   <input type="number" name="p_price" min="0" placeholder="enter the product price" class="box" required>
   <input type="file" name="p_image" accept="image/png, image/jpg, image/jpeg" class="box" required>
   <center><input type="submit" value="add product" name="add_product" class="btn"></center>
</form>
</section>

<section class="display-product-table">
   <table>
      <thead>
         <th>product image</th>
         <th>product name</th>
         <th>product price</th>
         <th>action</th>
      </thead>
      <tbody>
         <?php
         $products = $db->products->find();
         foreach ($products as $row) {
         ?>
         <tr>
            <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="100" alt=""></td>
            <td><?php echo $row['name']; ?></td>
            <td>$<?php echo $row['price']; ?>/-</td>
            <td>
               <a href="admin.php?delete=<?php echo $row['_id']; ?>" class="delete-btn" onclick="return confirm('are your sure you want to delete this?');"> <i class="fas fa-trash"></i> delete </a>
               <a href="admin.php?edit=<?php echo $row['_id']; ?>" class="option-btn"> <i class="fas fa-edit"></i> update </a>
            </td>
         </tr>
         <?php } ?>
      </tbody>
   </table>
</section>

<section class="edit-form-container">
   <?php
   if (isset($_GET['edit'])) {
      $edit_id = $_GET['edit'];
      $edit_product = $db->products->findOne(['_id' => new ObjectId($edit_id)]);
      if ($edit_product) {
   ?>
   <form action="" method="post" enctype="multipart/form-data">
      <img src="uploaded_img/<?php echo $edit_product['image']; ?>" height="200" alt="">
      <input type="hidden" name="update_p_id" value="<?php echo $edit_product['_id']; ?>">
      <input type="text" class="box" required name="update_p_name" value="<?php echo $edit_product['name']; ?>">
      <input type="number" min="0" class="box" required name="update_p_price" value="<?php echo $edit_product['price']; ?>">
      <input type="file" class="box" required name="update_p_image" accept="image/png, image/jpg, image/jpeg">
      <input type="submit" value="update the prodcut" name="update_product" class="btn">
      <input type="reset" value="cancel" id="close-edit" class="option-btn">
   </form>
   <?php
         }
         echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
      }
   ?>
</section>
</div>
<br><br>
<center>
<div>
<div class="card text-center">
  <div class="card-body">
    <a href="http://localhost/Project/log/admin_page.php" class="btn btn">Back To Dashboard</a>
  </div>
</center>
<br><br>
<script src="js/script.js"></script>
</body>
</html>
