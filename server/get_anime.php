<?php



include('connection.php');


  $stmt = $conn->prepare("SELECT * FROM products WHERE product_category='anime' LIMIT 12 ");

  $stmt->execute();

  $anime_products = $stmt->get_result();



?>