<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit();
}

include('../server/connection.php');


if (isset($_POST['edit_product'])) {
    $product_id = $_POST['product_id'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $color = $_POST['color'];
    $special_offer = $_POST['special_offer'];


    $update_sql = "UPDATE products SET 
        product_description = ?, 
        product_price = ?, 
        product_name = ?, 
        product_category = ?, 
        product_color = ?, 
        product_special_offer = ? 
        WHERE product_id = ?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sdssssi", $description, $price, $name, $category, $color, $special_offer, $product_id);

if ($stmt->execute()) {
    
   echo "<script>alert('updated sucessfully !'); window.location='products.php';</script>";
    exit();
} else {
    echo "Error updating record: " . $conn->error;
}
}


if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
} elseif (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
} else {
    echo "No product ID provided.";
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "Product not found.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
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
            border-radius: 5px;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        form {
            margin-top: 20px;
            margin-left: 1px; 
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            max-width: 1000px;
        }
        form h2 {
            margin-bottom: 20px;
            font-size: 22px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group textarea {
            align-items: flex-start;
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group input[type="number"] {
            -moz-appearance: textfield;
        }
        .form-group input[type="number"]::-webkit-outer-spin-button,
        .form-group input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .form-group textarea {
            resize: vertical;
            height: 100px;
        }
        .form-group input[type="submit"] {
            background-color: #333;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .form-group input[type="submit"]:hover {
            background-color: #575757;
        }



    </style>
</head>
<body>

    <?php include('sidemenu.php'); ?>

    <div class="content">
        <div class="header">
            <h1>Edit Product</h1>
        </div>
        <form action="edit_product.php?product_id=<?php echo $product['product_id']; ?>" method="post">
            <h2>Product Details</h2>
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="product-description" name="description" placeholder="Description" required><?php echo htmlspecialchars($product['product_description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input style="font-family: monospace;" type="number" id="product-price" name="price" placeholder="Price" value="<?php echo $product['product_price']; ?>" required>
            </div>
            <div class="form-group">
                <label for="category">Name</label>
                <input style="font-family: monospace;" type="text" id="product-name" name="name" placeholder="Product name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <input style="font-family: monospace;" type="text" id="product-category" name="category" placeholder="Category" value="<?php echo htmlspecialchars($product['product_category']); ?>" required>
            </div>
            <div class="form-group">
                <label for="color">Color</label>
                <input style="font-family: monospace;" type="text" id="product-color" name="color" placeholder="Color" value="<?php echo htmlspecialchars($product['product_color']); ?>" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Save Changes" name="edit_product">
            </div>
        </form>
    </div>

</body>
</html>