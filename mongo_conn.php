<?php
require 'vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");
$db = $client->xfashion_db; 

$ordersCollection = $db->orders;       
$productsCollection = $db->products;   
