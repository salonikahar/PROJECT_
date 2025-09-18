<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
      <!-- Bootstrap CSS -->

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
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            border-radius: 5px;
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
        .form-group textarea,
        .form-group input[type="file"] {
            width: 80%; 
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-group textarea {
            resize: vertical;
            height: 100px;
        }
        .form-group input[type="submit"] {
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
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
            <h1>Create Product</h1>
        </div>  
        <div class="form-container">
            <form action="create_product.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="product_name">Product name</label>
                    <input  style="font-family: monospace;" type="text" id="product_name" name="name" placeholder="product name"  required>
                </div>
                <div class="form-group">
                    <label for="product_description">Product description</label>
                    <textarea style="font-family:monospace;" id="product_description" name="description" placeholder="product description" required></textarea>
                </div>
                <div class="form-group">    
                    <label for="product_price">Product price</label>
                    <input  style="font-family:monospace;"  type="text" id="product_price" name="price"  placeholder="product price" required>
                </div >
                <div class="form-group">
                    <label for="product_image">Product image</label>
                    <input type="file" id="product_image" name="image"  placeholder="product image" accept="image/*" required>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn" name="create_product" value="Create">
                </div>
            </form>
        </div>
    </div>

</body>
</html>