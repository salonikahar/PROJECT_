<?php
session_start();    

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
}

include('../server/connection.php');


$sql = "SELECT * FROM products";
$result = $conn->query($sql);

$products = array(); 

if ($result->num_rows > 0) {
    
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    echo "No orders found.";
}


?>
  
    
    
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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
            width: 190px;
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
            overflow-y: auto;
        }
        .header {
            background-color: #fff;
            padding: 15px;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        table th, table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
            table th {
            color: white;
            background-color: dodgerblue;
        }
        table tr:hover {
            background-color: #f1f1f1;
        }

        .btn {
            padding: 8px 20px;
            color: #fff;

            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .btn-primary {
            padding: 8px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s, transform 0.3s;
            background-color: #333;
        }

        .btn-primary1 {
                padding: 8px 20px;
                text-align: center;
                text-decoration: none;
                display: inline-block;
                font-size: 16px;
                cursor: pointer;
                border-radius: 4px;
                transition: background-color 0.3s, transform 0.3s;
                        background-color: deepskyblue;
        }
        .btn-primary1:hover{
             transform: scale(1.1);
            background-color: dodgerblue;
                
        }

        .btn-danger {
                padding: 8px 20px;
                text-align: center;
                text-decoration: none;
                display: inline-block;
                font-size: 16px;
                cursor: pointer;
                border-radius: 4px;
                transition: background-color 0.3s, transform 0.3s;
            background-color: darkorange;
        }

        .btn-primary:hover{
             transform: scale(1.1);
            background-color: black;
                
        }
        .btn-danger:hover{
             transform: scale(1.1);
            background-color: #ff751a;
        }


    </style>
</head>
<body>
  

        <?php include('sidemenu.php'); ?>



        <div class="content">
          <div id="dashboard">
</div>

<div id="orders">
    <div class="header">
    <h1>products</h1>
   </div>
    <table class="table table-striped table-bordered">
    <thead class="thead-dark">
        <tr>
            <th>Sr No</th>
            <!-- <th>Product ID</th> -->
            <th>Product Image</th>
            <th>Product Name</th>
            <th>Product Price</th>
            <th>Edit</th>
            <th>Delete</th>
            <th>Edit Image</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $srNo = 1; // Initialize serial number
        foreach ($products as $product) { 
        ?>
        <tr>
            <td><?php echo $srNo++; ?></td>
            <!-- <td><?php echo htmlspecialchars($product['product_id']); ?></td> -->
            <td>
                <img src="<?php echo "../assets/imgs/" . htmlspecialchars($product['product_image']); ?>" 
                     style="width: 70px; height: 70px;" 
                     alt="Product Image">
            </td>
            <td><?php echo htmlspecialchars($product['product_name']); ?></td>
            <td><?php echo "$" . htmlspecialchars($product['product_price']); ?></td>
            <td>
                <a class="btn btn-sm btn-primary" 
                   href="edit_product.php?product_id=<?php echo urlencode($product['product_id']); ?>">
                   Edit
                </a>
            </td>
            <td>
                <a class="btn btn-sm btn-danger" 
                   href="delete_product.php?product_id=<?php echo urlencode($product['product_id']); ?>" 
                   onclick="return confirm('Are you sure you want to delete this product?');">
                   Delete
                </a>
            </td>
            <td>
                <a class="btn btn-sm btn-primary" 
                   href="edit_images.php?product_id=<?php echo urlencode($product['product_id']); ?>">
                   Edit Image
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</div>




</body>
</html>
