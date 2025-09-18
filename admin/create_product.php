<?php

include('../server/connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_product'])) {
    
  
    $productName = $_POST['name'];
    $productDescription = $_POST['description'];
    $productPrice = $_POST['price'];
    
    
    $targetDir = "../assets/imgs/";
    $imageName = basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $imageName;
    $imageFileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    
   
    $allowedFileTypes = ['jpg', 'png', 'jpeg', 'gif'];
    if (in_array($imageFileType, $allowedFileTypes)) {
        
      
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            
          
            $query = "INSERT INTO products (product_name, product_description, product_price, product_image) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssss", $productName, $productDescription, $productPrice, $imageName);
            
            if ($stmt->execute()) {
                echo "<script>alert('Product added successfully!'); window.location='index.php';</script>";
               
            } else {
                echo "Error: " . $stmt->error;
            }
            
            $stmt->close();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    }
    
 
    $conn->close();
}
?>