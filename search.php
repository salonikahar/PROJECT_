<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f4f9;
            font-family: 'Arial', sans-serif;
        }
        h3 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
        .card-img-top {
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            height: 180px;
            object-fit: cover;
        }
        .card-body {
            padding: 20px;
        }
        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }
        .card-text {
            font-size: 0.9rem;
            color: #555;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
           
        }
        .col-md-3 {
            display: flex;
            justify-content: center;
        }
   
    </style>
</head>
<body>

<div class="container mt-5">
    <?php
    
    include('server/connection.php');


    $search_query = isset($_GET['query']) ? htmlspecialchars(trim($_GET['query'])) : '';


    if (!empty($search_query)) {
        $query = "SELECT * FROM products WHERE product_name LIKE ? OR product_description LIKE ?";
        $stmt = $conn->prepare($query);
        $search_term = "%" . $search_query . "%";
        $stmt->bind_param('ss', $search_term, $search_term);
        $stmt->execute();
        $result = $stmt->get_result();

  
        if ($result->num_rows > 0) {
            echo "<h3>Search Results for '" . $search_query . "'</h3>";
            echo "<div class='row'>";
            
         
            while ($row = $result->fetch_assoc()) {
            echo "<div class='col-md-3 mb-4'>";  
            echo "<div class='card' style='width: 18rem;'>";
            echo "<img src='assets/imgs/" . $row['product_image'] . "' class='card-img-top' alt='" . $row['product_name'] . "'>";  
            echo "<div class='card-body'>";
            echo "<h5 class='card-title'>" . $row['product_name'] . "</h5>";
            echo "<p class='card-text'>" . substr($row['product_description'], 0, 100) . "...</p>";
            echo "<a href='single_product.php?product_id=" . $row['product_id'] . "' class='btn btn-primary'>View Product</a>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
            }
            
            echo "</div>";
        } else {
            header("location:not_found.php");
        }
    } else {
        header("location:not_found.php");
    }
    ?>
</div>

</body>
</html>