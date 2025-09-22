<?php
session_start();

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
}

include('../server/connection.php');

// Pagination and search parameters
$items_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$offset = ($page - 1) * $items_per_page;

// Build search query
$search_condition = "";
$params = array();
$types = "";

if (!empty($search)) {
    $search_param = "%$search%";
    $search_condition = " WHERE product_name LIKE ? OR product_category LIKE ? OR product_description LIKE ?";
    $params = array($search_param, $search_param, $search_param);
    $types = "sss";
}

// Get total products count for pagination
$count_sql = "SELECT COUNT(*) as total FROM products" . $search_condition;
if (!empty($params)) {
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param($types, ...$params);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
} else {
    $count_result = $conn->query($count_sql);
}

$total_products = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $items_per_page);

// Get products with pagination and search
$sql = "SELECT * FROM products" . $search_condition . " ORDER BY product_id DESC LIMIT ? OFFSET ?";
$params[] = $items_per_page;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$products = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Clean up
if (isset($count_stmt)) {
    $count_stmt->close();
}
$stmt->close();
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

        /* Pagination Styles */
        .pagination {
            margin-top: 20px;
            text-align: center;
        }
        .pagination a, .pagination span {
            padding: 8px 12px;
            margin: 0 2px;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 4px;
            color: #333;
            background-color: #fff;
        }
        .pagination a:hover {
            background-color: #f0f0f0;
        }
        .pagination .current {
            background-color: dodgerblue;
            color: white;
            border-color: dodgerblue;
        }
        .pagination .disabled {
            color: #999;
            cursor: not-allowed;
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
        <h1>Products</h1>

        <!-- Search Form -->
        <div style="margin-bottom: 20px;">
            <form method="GET" action="" style="display: inline-block;">
                <input type="text" name="search" placeholder="Search products by name, category, or description..."
                       value="<?php echo htmlspecialchars($search); ?>"
                       style="padding: 8px; width: 300px; border: 1px solid #ddd; border-radius: 4px;">
                <button type="submit" class="btn-primary" style="margin-left: 10px;">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="products.php" class="btn-danger" style="margin-left: 10px;">Clear Search</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Search Results Info -->
        <?php if (!empty($search)): ?>
            <div style="margin-bottom: 15px; color: #666;">
                <p>Search results for: "<strong><?php echo htmlspecialchars($search); ?></strong>" -
                   Showing <?php echo count($products); ?> of <?php echo $total_products; ?> products</p>
            </div>
        <?php else: ?>
            <div style="margin-bottom: 15px; color: #666;">
                <p>Total Products: <?php echo $total_products; ?> | Showing page <?php echo $page; ?> of <?php echo $total_pages; ?></p>
            </div>
        <?php endif; ?>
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
        $srNo = ($page - 1) * $items_per_page + 1; // Initialize serial number based on page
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

<!-- Pagination Controls -->
<?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo ($page - 1); ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">&laquo; Previous</a>
        <?php else: ?>
            <span class="disabled">&laquo; Previous</span>
        <?php endif; ?>

        <?php
        $start_page = max(1, $page - 2);
        $end_page = min($total_pages, $page + 2);

        if ($start_page > 1): ?>
            <a href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">1</a>
            <?php if ($start_page > 2): ?>
                <span>...</span>
            <?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
            <?php if ($i == $page): ?>
                <span class="current"><?php echo $i; ?></span>
            <?php else: ?>
                <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($end_page < $total_pages): ?>
            <?php if ($end_page < $total_pages - 1): ?>
                <span>...</span>
            <?php endif; ?>
            <a href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>"><?php echo $total_pages; ?></a>
        <?php endif; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo ($page + 1); ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Next &raquo;</a>
        <?php else: ?>
            <span class="disabled">Next &raquo;</span>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- No Results Message -->
<?php if (empty($products)): ?>
    <div style="text-align: center; margin-top: 50px; color: #666;">
        <h3>No products found</h3>
        <?php if (!empty($search)): ?>
            <p>Try adjusting your search terms or <a href="products.php">view all products</a></p>
        <?php endif; ?>
    </div>
<?php endif; ?>

</div>




</body>
</html>
