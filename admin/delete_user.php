<?php


session_start(); 

include('../server/connection.php'); 

?>  

<?php

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
}


  if(isset($_GET['user_id'])){
    $user_id = $_GET['user_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id=? ");
    $stmt->bind_param('i',$user_id);


    if($stmt->execute()){



       echo "<script>alert('user has been deleted sucessfully !'); window.location='users.php';</script>";


    }else{

       echo "<script>alert('user not deleted !'); window.location='users.php';</script>"; 

    }    


  }  
    

?>