<?php
session_start();    

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
}

include('../server/connection.php');

$product_id = $_GET['product_id'];


$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = $conn->query($sql);
$product = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_image = $_FILES['product_image']['name'];
    $target = "../assets/imgs/" . basename($new_image);

    if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target)) {
        // Update the product image in the database
        $sql = "UPDATE products SET product_image = '$new_image' WHERE product_id = $product_id";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Edited image successfully!'); window.location.href='products.php';</script>";
        } else {
            echo "Error updating record: " . $conn->error;
        }
    } else {
        echo "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product Image</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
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
        .container {
            display: flex;
            height: 100vh;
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
        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group img {
            max-width: 100px;
            margin-bottom: 10px;
        }
        .form-group input[type="file"] {
            padding: 10px;
        }
        .btn {
            padding: 10px 20px;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
            background-color: #333;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #333;
        }


    </style>
</head>
<body>
   
   <?php include('sidemenu.php');?>

    <div class="content">
        <div class="header">
            <h1>Edit Product Image</h1>
        </div>
        <div class="form-container">
            <form action="edit_images.php?product_id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Current Image</label>
                    <img src="<?php echo "../assets/imgs/" . $product['product_image']; ?>" alt="Product Image">
                </div>
                <div class="form-group">
                    <label>New Image</label>
                    <input type="file" name="product_image" required>
                </div>
                <button type="submit" class="btn btn-primary">Change Image</button>
            </form>
        </div>
    </div>
</body>
</html>