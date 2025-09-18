<?php



include('connection.php');


  $stmt = $conn->prepare("SELECT * FROM products WHERE product_category='1' LIMIT 12 ");

  $stmt->execute();

  $air_force = $stmt->get_result();



?>