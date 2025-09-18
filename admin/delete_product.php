<?php


session_start(); 

include('../server/connection.php'); 

?>  

<?php

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
}


  if(isset($_GET['product_id'])){
    $product_id = $_GET['product_id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=? ");
    $stmt->bind_param('i',$product_id);


    if($stmt->execute()){



       echo "<script>alert('product has been deleted sucessfully !'); window.location='products.php';</script>";


    }else{

       echo "<script>alert('product not deleted !'); window.location='products.php';</script>"; 

    }    


  }  
    

?>