<?php



include('connection.php');


  $stmt = $conn->prepare("SELECT * FROM products WHERE product_category='4' LIMIT 12 ");

  $stmt->execute();

  $jordan_4 = $stmt->get_result();



?>