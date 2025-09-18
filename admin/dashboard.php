<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit();
}

include('../server/connection.php');

// Stats from DB
$totalOrders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #333;
            color: #fff;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #444c56;
        }

        .header {
            background: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .stats .card {
            border: none;
            border-radius: 10px;
            color: #fff;
        }

        .stats .card h2 {
            font-size: 28px;
            margin: 0;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="d-flex justify-content-center ">
                    <img src="../assets/imgs/logo_light.png" data-theme-src-light="../assets/imgs/logo_light.png"
                        data-theme-src-dark="../assets/imgs/logo_dark.png" height="100" width="100">
                </div>
                <h4 class="text-center mb-4"><i class="fa fa-user-shield me-2"></i>Admin</h4>
                <a href="dashboard.php" class="active"><i class="fa fa-home me-2"></i> Dashboard</a>
                <a href="index.php"><i class="fa fa-box me-2"></i> Orders</a>
                <a href="products.php"><i class="fa fa-tags me-2"></i> Products</a>
                <a href="add_product.php"><i class="fa fa-plus me-2"></i> Add Product</a>
                <a href="users.php"><i class="fa fa-users me-2"></i> Users</a>
                <a href="account.php"><i class="fa fa-user me-2"></i> Account</a>
                <a href="help.php"><i class="fa fa-question-circle me-2"></i> Help</a>
                <a href="logout.php?logout=1" class="text-danger"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">

                <!-- Header -->
                <div class="header d-flex justify-content-between align-items-center">
                    <h5 class="m-0"><i class="fa fa-tachometer-alt me-2"></i> Dashboard</h5>
                    <a href="logout.php?logout=1" class="btn btn-danger btn-sm">
                        <i class="fa fa-sign-out-alt"></i> Logout
                    </a>
                </div>

                <!-- Stats -->
                <div class="row stats g-4">
                    <div class="col-md-4">
                        <div class="card bg-primary p-4 text-center">
                            <i class="fa fa-box fa-2x mb-2"></i>
                            <h6>Total Orders</h6>
                            <h2><?= $totalOrders; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success p-4 text-center">
                            <i class="fa fa-tags fa-2x mb-2"></i>
                            <h6>Total Products</h6>
                            <h2><?= $totalProducts; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-warning p-4 text-center text-dark">
                            <i class="fa fa-users fa-2x mb-2"></i>
                            <h6>Total Users</h6>
                            <h2><?= $totalUsers; ?></h2>
                        </div>
                    </div>
                </div>

                <!-- Latest Orders -->
                <div class="card mt-4 shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="m-0"><i class="fa fa-clock me-2"></i> Latest Orders</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>#</th>
                                        <th>Order ID</th>
                                        <th>Status</th>
                                        <th>User</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $latestOrders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5");
                                    $sr = 1;
                                    if ($latestOrders->num_rows > 0) {
                                        while ($order = $latestOrders->fetch_assoc()) {
                                            $statusClass = $order['order_status'] == 'Completed' ? 'bg-success' : 'bg-warning text-dark';
                                            echo "<tr>
                            <td>{$sr}</td>
                            <td>#{$order['order_id']}</td>
                            <td><span class='badge {$statusClass}'>{$order['order_status']}</span></td>
                            <td>User {$order['user_id']}</td>
                            <td>" . date("d M Y, h:i A", strtotime($order['order_date'])) . "</td>
                          </tr>";
                                            $sr++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center text-muted'>No recent orders</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>