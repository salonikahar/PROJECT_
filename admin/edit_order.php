<?php

session_start();  

include('../server/connection.php');



if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];  

    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc(); 
} elseif (isset($_POST['edit_order'])) {
    $order_status = $_POST['order_status'];
    $order_id = $_POST['order_id'];   

    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->bind_param('si', $order_status, $order_id);

    if ($stmt->execute()) {
        echo "<script>alert('Order has been updated successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Something went wrong!'); window.location='index.php';</script>";
    }
} else {
    header('Location: index.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <style>


    body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}

.container {
    display: flex;
    height: 100vh;
}

.sidebar {
    width: 190px; /* Increased width */
    background-color: #333;
    color: #fff;
    padding: 20px;
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: #fff;
    padding: 15px;
    text-decoration: none;
    font-size: 16px;
    border-radius: 4px;
    margin-bottom: 10px;
    transition: background-color 0.3s ease;
}

.sidebar a:hover {
    background-color: #575757;
}

.content {
    flex: 1;
    padding: 20px;
   
}

.header {
background-color: #fff;
padding: 15px;
border-radius: 5px;
border-bottom: 1px solid #ddd;
box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);

}


.header h1 {
    margin: 0;
    font-size: 24px;
}

.details-container {
    margin-top: 20px;
    margin-left: 5px;
    background-color: #fff;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    width: 900px;
    height: 400px; 
}

.details-group {
    margin-bottom: 15px;
}

.details-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.details-group div {
    max-width: ;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    background-color: #f9f9f9;
 
}

.details-group select {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    background-color: #fff;
    cursor: pointer;
}

.btn {
    padding: 6px 20px;
    color: #fff;
    background-color: #333;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}


.btn:hover{
    background-color: #575757;
        
}


    </style>
</head>
<body>

    <?php include('sidemenu.php'); ?>

    <form id="edit-order-form" method="POST" action="edit_order.php">
        <div class="content">
            <div class="header">
                <h1>Order Details</h1>
            </div>
            <div class="details-container">
                <div class="details-group">
                    <label for="order-price">Order ID</label>
                    <div id="order-price"><?php echo $order['order_id']; ?></div>
                    <label for="order-price">Order Price</label>
                    <div id="order-price"><?php echo $order['order_cost']; ?></div>
                </div>
                <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                <div class="details-group">
                    <label for="payment-status">Payment Status</label>
                    <select name="order_status">
                        <option value="not paid yet" <?php if($order['order_status'] == 'not paid yet') { echo "selected"; } ?>>Not Paid Yet</option>
                        <option value="paid" <?php if($order['order_status'] == 'paid') { echo "selected"; } ?>>Paid</option>
                        <option value="shipped" <?php if($order['order_status'] == 'shipped') { echo "selected"; } ?>>Shipped</option>
                        <option value="delivered" <?php if($order['order_status'] == 'delivered') { echo "selected"; } ?>>Delivered</option>
                    </select>
                </div>
                <div class="details-group">
                    <label for="order-date">Order Date</label>
                    <div id="order-date"><?php echo $order['order_date']; ?></div><br>
                </div>
                <div>
                    <input type="submit" class="btn" name="edit_order" value="Save Changes">
                </div>
            </div>
        </div>
    </form>

</body>
</html> 