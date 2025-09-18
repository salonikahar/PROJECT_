<?php
session_start();    

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
}

include('../server/connection.php');


$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admins WHERE admin_id = $admin_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
} else {
    echo "Admin details not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Account</title>
    <!-- Link to Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
      <!-- Bootstrap CSS -->

  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
            color: #333;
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
            font-size: 20px;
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
            background-color: #444c56;
        }
        .content {
            flex: 1;
            padding: 40px;
            background-color: #fff;
        }
        .content h2 {
            font-size: 28px;
            color: #333;
        }
        .account-info {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin-top: 20px;
        }
        .account-info p {
            font-size: 18px;
            margin-bottom: 15px;
        }
        .account-info i {
            margin-right: 10px;
            color: #333;
        }
        .account-info strong {
            font-weight: bold;
        }
        .header {
            background-color: #fff;
            padding: 15px;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header #logout-btn {
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }
        .header #logout-btn:hover {
            background-color: #575757;
        }
    </style>

</head>
<body>

    <?php include('sidemenu.php'); ?>

    <div class="content">
        <h2>Account Information</h2>
        <div class="account-info">
            <p><i class="fa fa-user-circle"></i><strong>Admin ID: </strong> <?php echo $admin['admin_id']; ?></p>
            <p><i class="fas fa-user"></i><strong>Name: </strong> <?php echo $admin['admin_name']; ?></p>
            <p><i class="fas fa-envelope"></i><strong>Email: </strong> <?php echo $admin['admin_email']; ?></p>
        </div>
    </div>

</body>
</html>