<?php

session_start();
include('connection.php');

if(isset($_GET['transaction_id']) && isset($_GET['order_id'])){

    $order_id = $_GET['order_id'];
    $order_status = "paid";
    $transaction_id = $_GET['transaction_id'];
    $user_id = $_SESSION['user_id'];
    $payment_date = date('Y-m-d H:i:s');

    
    $stmt1 = $conn->prepare('UPDATE orders SET order_status=? WHERE order_id=?');
    $stmt1->bind_param('si', $order_status, $order_id);
    $stmt1->execute();
    $stmt1->close(); 

    $stmt2 = $conn->prepare("INSERT INTO payments (order_id, user_id, transaction_id,payment_date) VALUES (?,?,?,?)");
    $stmt2->bind_param('iiss', $order_id, $user_id, $transaction_id,$payment_date);
    $stmt2->execute();
    $stmt2->close(); 


    header("location: ../account.php?payment_message= paid successfully thanks for choosing us");
    exit;

} else {
    header("location: index.php");
    exit;
}

?>