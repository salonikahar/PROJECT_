<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit();
}

include('../server/connection.php');

if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);

    
    $sql = "DELETE FROM orders WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
    
        echo "<script>alert('order deleted sucessfully !'); window.location='index.php';</script>";

        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "No order ID specified.";
}

$conn->close();
?>