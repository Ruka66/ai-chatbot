<?php
@include 'mongo_conn.php'; // replaces config.php
require 'vendor/autoload.php';

use MongoDB\BSON\ObjectId;

$message = '';

// ✅ First, check and load the product
if(isset($_GET['product_id'])){
   try {
      $product_id = $_GET['product_id'];
      $fetch_product = $db->products->findOne(['_id' => new ObjectId($product_id)]);

      if (!$fetch_product) {
         echo "<script>alert('Product not found'); window.location.href='products.php';</script>";
         exit;
      }
   } catch (Exception $e) {
      echo "<script>alert('Invalid product ID'); window.location.href='products.php';</script>";
      exit;
   }
} else {
   echo "<script>alert('No product selected'); window.location.href='products.php';</script>";
   exit;
}

if(isset($_POST['add_to_cart'])){
   $product_name = $_POST['product_name'];
   $product_price = (float)$_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = 1;

   // ✅ Use product_id for uniqueness
   $product_object_id = new MongoDB\BSON\ObjectId($product_id);
   $cartItem = $db->cart->findOne(['product_id' => $product_object_id]);

   if ($cartItem) {
      $message = 'Product already added to cart';
   } else {
      $insertResult = $db->cart->insertOne([
         'product_id' => $product_object_id,
         'name' => $product_name,
         'price' => $product_price,
         'image' => $product_image,
         'quantity' => $product_quantity
      ]);
      $message = $insertResult->getInsertedCount() > 0 ? 'Product added to cart successfully' : 'Failed to add product to cart';
   }
}



if(isset($_POST['add_to_wishlist'])){
   $product_name = $_POST['product_name'];
   $product_price = (float)$_POST['product_price'];
   $product_image = $_POST['product_image'];

   $wishlistItem = $db->wishlist->findOne(['name' => $product_name]);

   if ($wishlistItem) {
      $message = 'Product already added to wishlist';
   } else {
      $insertResult = $db->wishlist->insertOne([
   'product_id' => new MongoDB\BSON\ObjectId($product_id), // optional
   'name' => $product_name,
   'price' => $product_price,
   'image' => $product_image
]);

      $message = $insertResult->getInsertedCount() > 0 ? 'Product added to wishlist successfully' : 'Failed to add product to wishlist';
   }
}

if(isset($_GET['product_id'])){
   try {
      $product_id = $_GET['product_id'];
      $fetch_product = $db->products->findOne(['_id' => new ObjectId($product_id)]);

      if (!$fetch_product) {
         echo "<script>alert('Product not found'); window.location.href='products.php';</script>";
         exit;
      }
   } catch (Exception $e) {
      echo "<script>alert('Invalid product ID'); window.location.href='products.php';</script>";
      exit;
   }
} else {
   echo "<script>alert('No product selected'); window.location.href='products.php';</script>";
   exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Product Detail</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   <script src="https://kit.fontawesome.com/984581c00f.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!--<link rel="stylesheet" href="css/prodetail.css">--->

   <style>


@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

:root{
   --blue:#2980b9;
   --red:tomato;
   --orange:orange;
   --black:#333;
   --white:#fff;
   --bg-color:#eee;
   --dark-bg:rgba(0,0,0,.7);
   --box-shadow:0 .5rem 1rem rgba(0,0,0,.1);
   --border:.1rem solid #999;
}

*{
   font-family: 'Poppins', sans-serif;
   margin:0; padding:0;
   box-sizing: border-box;
   outline: none; border:none;
   text-decoration: none;
   text-transform: capitalize;
}



.container{
   max-width: 1200px;
   margin:0 auto;
   /* padding-bottom: 5rem; */
}

section{
   padding:2rem;
}

.heading{
   text-align: center;
   font-size: 3.5rem;
   text-transform: uppercase;
   color:var(--black);
   margin-bottom: 2rem;
   text-decoration: none;
}

.btn,
.option-btn,
.delete-btn{
   display: block;
   width: 100%;
   text-align: center;
   background-color: black;
   color:var(--white);
   font-size: 16px;
   padding:1.2rem 3rem;
   border-radius: .5rem;
   cursor: pointer;
   margin-top: 1rem;
}

.btn:hover,
.option-btn:hover,
.delete-btn:hover{
   background-color: red;
}

.option-btn i,
.delete-btn i{
   padding-right: .5rem;
}

.option-btn{
   background-color: var(--orange);
}

.delete-btn{
   margin-top: 0;
   background-color: var(--red);
}

.message{
   font-size: x-large;
   background-color: var(--blue);
   position: sticky;
   top:0; left:0;
   z-index: 10000;
   border-radius: .5rem;
   background-color: var(--white);
   padding:1.5rem 2rem;
   margin:0 auto;
   max-width: 1200px;
   display: flex;
   align-items: center;
   justify-content: space-between;
   gap:1.5rem;
}

.message span{
   font-size: 2rem;
   color:var(--black);
}

.message i{
   font-size: 2.5rem;
   color:var(--black);
   cursor: pointer;
}

.message i:hover{
   color:var(--red);
}

.header{
   background-color: black;
   position: sticky;
   top:0; left:0;
   z-index: 1000;
   text-decoration: none;
}

.header .flex{
   display: flex;
   align-items: center;
   padding:1.5rem 2rem;
   max-width: 1200px;
   margin:0 auto;
   text-decoration: none;
}

.header .flex .logo{
   margin-right: auto;
   font-size: 2.5rem;
   color:var(--white);
   text-decoration: none;
}

.header .flex .navbar a{
   margin-left: 2rem;
   font-size: 18px;
   color:var(--white);
   text-decoration: none;
}

.header .flex .navbar a:hover{
   color:red;
}

.header .flex .cart{
   margin-left: 2rem;
   font-size: 18px;
   color:var(--white);
   text-decoration: none;
}

.header .flex .cart:hover{
   color:red;
}

.header .flex .cart span{
   padding:.1rem .5rem;
   border-radius: .5rem;
   background-color: var(--white);
   color:var(--blue);
   font-size: 18px;
}

#menu-btn{
   margin-left: 2rem;
   font-size: 3rem;
   cursor: pointer;
   color:var(--white);
   display: none;
}

.add-product-form{
   max-width: 50rem;
   background-color: var(--bg-color);
   border-radius: .5rem;
   padding:2rem;
   margin:0 auto;
   margin-top: 2rem;
}

.add-product-form h3{
   font-size: 2.5rem;
   margin-bottom: 1rem;
   color:var(--black);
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
   background-color: var(--black);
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

.edit-form-container{
   position: fixed;
   top:0; left:0;
   z-index: 1100;
   background-color: var(--dark-bg);
   padding:2rem;
   display: none;
   align-items: center;
   justify-content: center;
   min-height: 100vh;
   width: 100%;
}

.edit-form-container form{
   width: 50rem;
   border-radius: .5rem;
   background-color: var(--white);
   text-align: center;
   padding:2rem;
}

.edit-form-container form .box{
   width: 100%;
   background-color: var(--bg-color);
   border-radius: .5rem;
   margin:1rem 0;
   font-size: 1.7rem;
   color:var(--black);
   padding:1.2rem 1.4rem;
   text-transform: none;
}

.products .box-container{
   display: grid;
   grid-template-columns: repeat(auto-fit, 35rem);
   gap:1.5rem;
   justify-content: center;
}

.products .box-container .box{
   text-align: center;
   padding:2rem;
   box-shadow: var(--box-shadow);
   border:var(--border);
   border-radius: .5rem;
}

.products .box-container .box img{
   height: 25rem;
}

.products .box-container .box h3{
   margin:1rem 0;
   font-size: 2.5rem;
   color:var(--black);
}

.products .box-container .box .price{
   font-size: 2.5rem;
   color:var(--black);
}

.shopping-cart table{
   text-align: center;
   width: 100%;
}

.shopping-cart table thead th{
   padding:1.5rem;
   font-size: 2rem;
   color:var(--white);
   background-color: var(--black);
}

.shopping-cart table tr td{
   border-bottom: var(--border);
   padding:1.5rem;
   font-size: 2rem;
   color:var(--black);
}

.shopping-cart table input[type="number"]{
   border: var(--border);
   padding:1rem 2rem;
   font-size: 2rem;
   color:var(--black);
   width: 10rem;
}

.shopping-cart table input[type="submit"]{
   padding:.5rem 1.5rem;
   cursor: pointer;
   font-size: 2rem;
   background-color: var(--orange);
   color:var(--white);
}

.shopping-cart table input[type="submit"]:hover{
   background-color: var(--black);
}

.shopping-cart table .table-bottom{
   background-color: var(--bg-color);
}

.shopping-cart .checkout-btn{
   text-align: center;
   margin-top: 1rem;
}

.shopping-cart .checkout-btn a{
   display: inline-block;
   width: auto;
}

.shopping-cart .checkout-btn a.disabled{
   pointer-events: none;
   opacity: .5;
   user-select: none;
   background-color: var(--red);
}

.checkout-form form{
   padding:2rem;
   border-radius: .5rem;
   background-color: var(--bg-color);
}

.checkout-form form .flex{
   display: flex;
   flex-wrap: wrap;
   gap:1.5rem;
}

.checkout-form form .flex .inputBox{
   flex:1 1 40rem;
}

.checkout-form form .flex .inputBox span{
   font-size: 2rem;
   color:var(--black);
}

.checkout-form form .flex .inputBox input,
.checkout-form form .flex .inputBox select{
   width: 100%;
   background-color: var(--white);
   font-size: 1.7rem;
   color:var(--black);
   border-radius: .5rem;
   margin:1rem 0;
   padding:1.2rem 1.4rem;
   text-transform: none;
   border:var(--border);
}

.display-order{
   max-width: 50rem;
   background-color: var(--white);
   border-radius: .5rem;
   text-align: center;
   padding:1.5rem;
   margin:0 auto;
   margin-bottom: 2rem;
   box-shadow: var(--box-shadow);
   border:var(--border);
}

.display-order span{
   display: inline-block;
   border-radius: .5rem;
   background-color: var(--bg-color);
   padding:.5rem 1.5rem;
   font-size: 2rem;
   color:var(--black);
   margin:.5rem;
}

.display-order span.grand-total{
   width: 100%;
   background-color: var(--red);
   color:var(--white);
   padding:1rem;
   margin-top: 1rem;
}

.order-message-container{
   position: fixed;
   top:0; left:0;
   height: 100vh;
   overflow-y: scroll;
   overflow-x: hidden;
   padding:2rem;
   display: flex;
   align-items: center;
   justify-content: center;
   z-index: 1100;
   background-color: var(--dark-bg);
   width: 100%;
}

.order-message-container::-webkit-scrollbar{
   width: 1rem;
}

.order-message-container::-webkit-scrollbar-track{
   background-color: var(--dark-bg);
}

.order-message-container::-webkit-scrollbar-thumb{
   background-color: var(--blue);
}

.order-message-container .message-container{
   width: 50rem;
   background-color: var(--white);
   border-radius: .5rem;
   padding:2rem;
   text-align: center;
}

.order-message-container .message-container h3{
   font-size: 2.5rem;
   color:var(--black);
}

.order-message-container .message-container .order-detail{
   background-color: var(--bg-color);
   border-radius: .5rem;
   padding:1rem;
   margin:1rem 0;
}

.order-message-container .message-container .order-detail span{
   background-color: var(--white);
   border-radius: .5rem;
   color:var(--black);
   font-size: 2rem;
   display: inline-block;
   padding:1rem 1.5rem;
   margin:1rem;
}

.order-message-container .message-container .order-detail span.total{
   display: block;
   background: var(--red);
   color:var(--white);
}

.order-message-container .message-container .customer-details{
   margin:1.5rem 0;
}

.order-message-container .message-container .customer-details p{
   padding:1rem 0;
   font-size: 2rem;
   color:var(--black);
}

.order-message-container .message-container .customer-details p span{
   color:var(--blue);
   padding:0 .5rem;
   text-transform: none;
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

/*----------------------
Feature section
-----------------------*/

.section-title h1 span {
   color: red;
}

.feature-section h4 {
  font-size: 22px;
}

.feature-section {
  padding-top: 113px;
  padding-bottom: 63px;
}

.ib-icon {
  font-size: large;
   text-align: center;
   padding-bottom: 10px;
   
}

.icon-box-item .ib-icon {
  width: 112px;
  height: 112px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #ededed;
  margin: 0 auto 25px;
  
}

.icon-box-item:hover .ib-icon {
  background: red;
}

.icon-box-item {
  text-align: center;
  margin-bottom: 40px;
}

.feature-section h1{
  font-size: xx-large;
  text-align: center;
}

/*-----------------------
Milestone
------------------------*/


.milestones-section {
  background: #f6f9fa;
  padding: 59px 0 5px;
}

.milestone {
  text-align: center;
  margin-bottom: 30px;
}

.milestone h2 {
  font-size: xx-large;
  display: inline-block;
  background: #f62929;
  padding: 4px 11px;
  margin-bottom: 2px;
}

.milestone p {
  margin-bottom: 0;
  font-size: 18px;
}

/*---------------------------
Designers section
----------------------------*/

.designers-section {
  padding: 80px 0 75px;
}

.designers-section h2 {
  font-size: xx-large;
}

.designers-section .section-title {
  margin-bottom: 78px;
}

.designer-item {
  text-align: center;
  padding: 0 5px;
  margin-bottom: 30px;
}

.designer-item .designer-pic {
  width: 200px;
  height: 200px;
  border-radius: 50%;
  margin: 0 auto 30px;
  overflow: hidden;
}

.designer-item .designer-pic img {
  max-width: 100%;
}

.designer-item h4 {
  font-size: x-large;
  margin-bottom: 20px;
}

.designer-item p {
  font-family: 'Times New Roman', Times, serif;
  font-size: 18px;
  margin-bottom: 0;
}


.designers-section .section-title {
  margin-bottom: 78px;
}

.section-title h2 span {
  color: red;
}


/*-----------------------
Testimonials
------------------------*/

.testimonials-section {
  padding: 100px 0 75px;
}

.testimonials-section h2{
  font-size: xx-large;
}

.testimonials-section .section-title {
  margin-bottom: 78px;
}


.testimonials-item {
  text-align: center;
  padding: 0 5px;
  margin-bottom: 30px;
}

.testimonials-item h4 {
  font-size: x-large;
  margin-bottom: 20px;
}

.testimonials-item p {
  font-family: 'Times New Roman', Times, serif;
  font-size: 16px;
  margin-bottom: 0;
}

.testimonials-section {
  background: #f6f9fa;
  padding: 59px 10 5px;
}

.testimonials-section .fa-solid {
  font-size: large;
}

.text-center h2 {
  font-size: xx-large;
}

.text-center p {
  font-family: 'Times New Roman', Times, serif;
  font-size: 18px;
}

/*-----------------------
Footer
------------------------*/

.footer-section {
  padding-top: 40px;
  padding-bottom: 23px;
   background-color: black;
}

.footer-newsletter {
  padding-top: 10px;
  padding-bottom: 40px;
  background: #000000;
  color: #fff;
  font-size: 14px;
  font-family: 'Times New Roman', Times, serif;
}


.footer-newsletter h2 {
  font-size: xx-large;
padding-top: 30px;
text-align: left;

}

.footer-newsletter h6 {
  font-size: 18px;
  text-align: left;
  
}

.footer-newsletter form {
  margin-top: 30px;
  background: #fff;
  padding: 6px 10px;
  position: relative;
  border-radius: 50px
}

.footer-newsletter form input[type="email"]{
  border: 0;
  padding: 8px;
  width: calc(100% - 140px)
}

.footer-newsletter form input[type="submit"]{
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  border: 0;
  background: none;
  font-size: 16px;
  padding: 0 30px;
  margin: 3px;
  background: #ff0000;
  color: #ffffff;
  transition: 0.3s;
  border-radius: 50px
}

.footer-newsletter form input[type="submit"]:hover{
  background: #000000
}


.footer-widget {
  margin-bottom: 50px;
}

.footer-widget h4 {
  
  color: #fff;
  margin-bottom: 30px;
   
}

.footer-widget .fw-info-box img {
  float: left;
  margin-right: 12px;
  padding-top: 7px;
}

.footer-widget .fw-info-box p {
  color: #b5babc;
  line-height: 1.8;
  margin-bottom: 0;
}

.footer-section p {
  font-family: 'Times New Roman', Times, serif;
  font-size: 18px;
  text-align: left;
}

.footer-section .row h3 {
  font-size: 20px;
  text-align: left;
  font-family: 'Times New Roman', Times, serif;
  padding-bottom: 30px;
  color: white;
  
  
}

.footer-widget .fw-info-box .fw-info-text {
  max-width: 145px;
  overflow: hidden;
   text-align: center;
}

.footer-widget .social-links a {
  display: inline-block;
  padding: 9px 5px;
  color: #d1d1d1;
  margin-right: 18px;
}

.social-links {
  text-align: left;
}

.footer-widget .fa {
  font-size: 20px;
}



.fa:hover {
  color: red;
}

.footer-menu {
  list-style: none;
  text-align: left;
  padding-top: 30px;
  
}

.footer-menu li {
  display: inline-block;
  
}

.footer-menu li a {
  color: #fff;
  font-size: 14px;
  font-family: 'Times New Roman', Times, serif;
  font-weight: 600;
  padding: 5px;
  text-decoration: none;
  padding-right: 8px;
  padding-left: 0px;
}

.footer-menu li a:hover {
  color: red;
}




/* media queries  */

@media (max-width:1200px){

   .shopping-cart{
      overflow-x: scroll;
   }

   .shopping-cart table{
      width: 120rem;
   }

   .shopping-cart .heading{
      text-align: left;
   }

   .shopping-cart .checkout-btn{
      text-align: left;
   }

}

@media (max-width:991px){

   html{
      font-size: 55%;
   }

}

@media (max-width:768px){

   #menu-btn{
      display: inline-block;
      transition: .2s linear;
   }

   #menu-btn.fa-times{
      transform: rotate(180deg);
   }

   .header .flex .navbar{
      position: absolute;
      top:99%; left:0; right:0;
      background-color: var(--blue);
      clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
      transition: .2s linear;
   }

   .header .flex .navbar.active{
      clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);
   }

   .header .flex .navbar a{
      margin:2rem;
      display: block;
      text-align: center;
      font-size: 2.5rem;
   }

   .display-product-table{
      overflow-x: scroll;
   }

   .display-product-table table{
      width: 90rem;
   }

}

@media (max-width:450px){

   html{
      font-size: 50%;
   }

   .heading{
      font-size: 3rem;
   }

   .products .box-container{
      grid-template-columns: 1fr;
   }

}


      * {
         margin: 0px;
         padding: 0px;
         box-sizing: border-box;
         font-family: 'Times New Roman', Times, serif;
      }

      body {
         background-color: #f3f3f3;
      }

      .product-details {
         max-width: 1200px;
         width: 90%;
         display: grid;
         grid-template-columns: 1fr 1fr;
         margin: 50px auto;
         min-height: 100vh;
      }

      .product-img {
         background-color: #e3e3e3;
         position: relative;
         width: 100%;
         overflow: hidden;
      }

      .product-img img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         object-position: center;
      }

      .product-text {
         font-size: 30px;
         background-color: #ffffff;
         padding: 60px;
         position: relative;
      }

      .product-text .product-category {
         color: #5e5e5e;
         font-size: 30px;
      }

      .product-text h3 {
         color: #252525;
         font-size: 30px;
         font-weight: 600;
         margin: 10px 0px;
      }

      .product-text .product-price {
         font-size: 30px;
         color: #252525;
         font-weight: 500;
      }

      .product-text p {
         font-size: 15px;
         color: #5e5e5e;
         letter-spacing: 1px;
         margin: 30px 0;
         text-align: justify;
      }

      .product-size-container strong {
         color: #252525;
         font-size: 20px;
         font-weight: 600;
         letter-spacing: 2px;
         border-bottom: 1px solid #252525;
      }

      .product-size-container {
         margin-top: 20px;
      }

      .product-size {
         display: flex;
         justify-content: flex-start;
         align-items: center;
         flex-wrap: wrap;
         margin-top: 20px;
      }

      .product-size label {
         font-size: 20px;
         background-color: #f7f7f7;
         width: 40px;
         height: 40px;
         display: flex;
         justify-content: center;
         align-items: center;
         margin-right: 10px;
         cursor: pointer;
         user-select: none;
         font-weight: 500;
      }

      .s-checkbox:checked + .s-label {
	background-color: #1f2124;
	color: #ffffff;

}

.s-checkbox {
	display: none;
}

      .product-buttons {
         display: grid;
         margin: 30px 0px;
         grid-gap: 20px;
      }

      .product-buttons .add-bag-btn {
         width: 100%;
         height: 45px;
         display: flex;
         justify-content: center;
         align-items: center;
         font-weight: 600;
         letter-spacing: 0.5px;
         font-size: 20px;
         border-radius: 4px;
      }

      .product-buttons .add-wishlist-btn {
         width: 100%;
         height: 45px;
         display: flex;
         justify-content: center;
         align-items: center;
         font-weight: 600;
         letter-spacing: 0.5px;
         font-size: 20px;
         border-radius: 4px;
      }

      .product-buttons .add-bag-btn {
         background-color: black;
         color: #ffffff;
      }

      .product-buttons .add-wishlist-btn {
         background-color: #f1f1f1;
         color: #252525;
      }

      .product-buttons .add-bag-btn:hover {
         background-color: red;
      }

      .product-buttons .add-wishlist-btn:hover {
         background-color: #e3e3e3;
      }

      .card-section h2{
         font-size: 40px;
      }


      @media(max-width:1024px){
         .product-text {
            padding: 30px;
         }
      }

      @media(max-width:820px){
         .product-details {
            grid-template-columns: 1fr;
         }

         .product-buttons {
            margin-bottom: 40px;
         }
      }
   </style>
</head>
<body>

<?php include 'header.php'; ?>

<br><br><br>

<div class="container">
   <?php if($message != ''): ?>
      <div class="alert alert-info">
         <?php echo $message; ?>
      </div>
   <?php endif; ?>

   <div class="product-details">
      <div class="product-img">
         <img src="uploaded_img/<?php echo htmlspecialchars($fetch_product['image']); ?>" alt="">

      </div>
      <div class="product-text">
         <h3><?php echo $fetch_product['name']; ?></h3>
         <div class="product-price">$<?php echo $fetch_product['price']; ?>/-</div>
         
         <p><?= isset($fetch_product['description']) ? htmlspecialchars($fetch_product['description']) : 'No description available.' ?></p>

         <div class="product-size-container">
            <strong>Select Size:-</strong>
            <div class="product-size">
               
          <input type="checkbox" class="s-checkbox" id="s-xl">
          <label for="s-xl" class="s-label">XL</label>
          <input type="checkbox" class="s-checkbox" id="s-s">
          <label for="s-s" class="s-label">S</label>
          <input type="checkbox" class="s-checkbox" id="s-m">
          <label for="s-m" class="s-label">M</label>
          <input type="checkbox" class="s-checkbox" id="s-l">
          <label for="s-l" class="s-label">L</label>
         </div>
         </div>
         <div class="product-buttons">
            <form action="" method="post">
               <input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
               <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
               <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">
               <input type="submit" class="add-bag-btn" value="Add to Cart" name="add_to_cart">
            </form>
            <form action="" method="post">
               <input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
               <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
               <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">
               <input type="submit" class="add-wishlist-btn" value="Add to Wishlist" name="add_to_wishlist">
            </form>
         </div>
      </div>
   </div>
</div>
<br><br><br>
<!--card-->
<section class="card-section">
  <div class="h2">
    <center><h2>Related Product</h2></center><br><br><br>
  </div>
 <div class="row row-cols-1 row-cols-md-5 g-5">
    <div class="col">
      <div class="card">
        <img src="images/women (1).jpg" class="card-img-top" alt="...">
        <div class="card-body">
          
          <a href="file:///C:/Users/Administrator/Desktop/wevb%20-%20Copy/productpage.html" class="btn btn">BUY THIS ITEM</a>
          
          
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card">
        <img src="images/women (2).jpg" class="card-img-top" alt="...">
        <div class="card-body">
          
          <a href="file:///C:/Users/Administrator/Desktop/wevb%20-%20Copy/productpage.html" class="btn btn">BUY THIS ITEM</a>
          
        </div>
      </div>
    </div>

    <div class="col">
      <div class="card">
        <img src="images/women (3).jpg" class="card-img-top" alt="...">
        <div class="card-body">
         
          <a href="file:///C:/Users/Administrator/Desktop/wevb%20-%20Copy/productpage.html" class="btn btn">BUY THIS ITEM</a>
         
        </div>
      </div>
    </div>

    <div class="col">
      <div class="card">
        <img src="images/women (4).jpg" class="card-img-top" alt="...">
        <div class="card-body">
          
          <a href="file:///C:/Users/Administrator/Desktop/wevb%20-%20Copy/productpage.html" class="btn btn">BUY THIS ITEM</a>
          
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card">
        <img src="images/women (4).jpg" class="card-img-top" alt="...">
        <div class="card-body">
          
          <a href="file:///C:/Users/Administrator/Desktop/wevb%20-%20Copy/productpage.html" class="btn btn">BUY THIS ITEM</a>
         
        </div>
      </div>
    </div>
  </div>
</section>
  <!--end card-->

  <!--Designers Section-->

<section class="designers-section">
  <div class="container">
      <div class="section-title text-center">
          <h2>Meet the <span>Designers</span></h2>
      </div>
      <div class="row">
          <div class="col-lg-3 col-sm-6">
              <div class="designer-item">
                  <div class="designer-pic">
                      <img src="images/designer (1).jpg" alt="">
                  </div>
                  <h4>Michael Smith</h4>
                  <p>An Italian fashion designer, is synonymous with sophistication and refinement.</p>
              </div>
          </div>
          <div class="col-lg-3 col-sm-6">
              <div class="designer-item">
                  <div class="designer-pic">
                      <img src="images/designer (2).jpg" alt="">
                  </div>
                  <h4>Jessica Black</h4>
                  <p>An iconic figure in the world of fashion, revolutionized women's clothing with her designs.</p>
              </div>
          </div>
          <div class="col-lg-3 col-sm-6">
              <div class="designer-item">
                  <div class="designer-pic">
                      <img src="images/designer (4).jpg" alt="">
                  </div>
                  <h4>James Brown</h4>
                  <p>American fashion designer, has become synonymous with classic American style.</p>
              </div>
          </div>
          <div class="col-lg-3 col-sm-6">
              <div class="designer-item">
                  <div class="designer-pic">
                      <img src="images/designer (3).jpg" alt="">
                  </div>
                  <h4>Paula Carlton</h4>
                  <p>Italian fashion designer, has taken the helm of her brother Gianni Versace's eponymous label.</p>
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


<!--Footer-->
<footer id="footer"> 
  <div class="footer-newsletter"> 
    <div class="container"> <div class="row"> 
      <div class="col-lg-6"> <h2>Our Newsletter</h2> 
        <h6>Subscribe our newsletter to know about up coming news and offers</h6> 
      </div> 
      <div class="col-lg-6"> 
        <form action="" method="post"> 
          <input type="email" name="email">
          <input type="submit" value="Subscribe"> 
        </form> 
      </div> 
    </div> 
  </div> 
</div> 


<footer class="footer-section set-bg" data-setbg="img/footer-bg.jpg">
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
        <li><a href="file:///C:/Users/Administrator/Desktop/wevb%20-%20Copy/xfashion.html">Home</a></li>
        <li><a href="file:///C:/Users/Administrator/Desktop/wevb%20-%20Copy/contact/woman.html">Woman</a></li>
        <li><a href="">Classes</a></li>
        <li><a href="">News</a></li>
        <li><a href="">Contact</a></li>
      </ul>
    </div>
  </div>
</div>
</footer>
<!--Footer-->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
