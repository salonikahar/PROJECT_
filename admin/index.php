<?php
session_start();    

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
}
 
include('../server/connection.php');


$sql = "SELECT * FROM orders";
$result = $conn->query($sql);

$orders = array(); 

if ($result->num_rows > 0) {

    

    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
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
    <title>Admin Dashboard</title>
     <!-- Link to Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="path/to/your/css/style.css">
      <!-- Bootstrap CSS -->

  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/admin-dark-mode.js" defer></script>
    <style>
        /* Manual Admin Floating Theme Button */
        .manual-admin-theme-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        .manual-admin-theme-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }



     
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
    height: 50px;
    border-bottom: 1px solid #ddd;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}
.header h1 {
    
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

.header #logout-btn {
    background-color: #ff471a; 
    color: white;
    border: none;
    padding: 8px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s, transform 0.3s;
    margin-left: 857px;
    margin-top: 15px;

}

 .header #logout-btn:hover {
    background-color: red; 
    transform: scale(1.1); 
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
    padding: 7px 20px;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

.btn-primary {

    background-color: #333;
     color: white;
    border: none;
    padding: 8px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s, transform 0.3s;
}

.btn-danger {
    border: none;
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
    background-color:  #ff751a;
}


    </style>
</head>
<body>

  

        <?php include('sidemenu.php'); ?>




          
        <div class="content">
            <div class="header">
                <h1>welcome to the admin dashboard !
            </div>  
            <div>
                
            </div>
           
          <div id="dashboard">
</div>

<div id="orders">
    <h2>Orders</h2>
<table class="table table-striped table-bordered">
    <thead class="thead-dark">
        <tr>
            <th>Sr No</th>
            <!-- <th>Order ID</th> -->
            <th>Order Status</th>
            <th>User ID</th>
            <th>Order Date</th>
            <th>User Phone</th>
            <th>User Address</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $srNo = 1; // Initialize serial number
        foreach ($orders as $order) { 
        ?>
        <tr>
            <td><?php echo $srNo++; ?></td>
            <!-- <td><?php echo htmlspecialchars($order['order_id']); ?></td> -->
            <td><?php echo htmlspecialchars($order['order_status']); ?></td>
            <td><?php echo htmlspecialchars($order['user_id']); ?></td>
            <td><?php echo htmlspecialchars($order['order_date']); ?></td>
            <td><?php echo htmlspecialchars($order['user_phone']); ?></td>
            <td><?php echo htmlspecialchars($order['user_address']); ?></td>
            <td>
                <a class="btn btn-sm btn-primary" href="edit_order.php?order_id=<?php echo urlencode($order['order_id']); ?>">
                    Edit
                </a>
            </td>
            <td>
                <a class="btn btn-sm btn-danger" href="delete_order.php?order_id=<?php echo urlencode($order['order_id']); ?>" 
                   onclick="return confirm('Are you sure you want to delete this order?');">
                    Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</div>

<script>
    let adminCurrentTheme = 'light';
    
    function toggleAdminTheme() {
        adminCurrentTheme = adminCurrentTheme === 'light' ? 'dark' : 'light';
        
        // Set theme on document
        document.documentElement.setAttribute('data-theme', adminCurrentTheme);
        
        // Update button icon
        const themeBtn = document.getElementById('manualAdminThemeBtn');
        const icon = themeBtn.querySelector('i');
        
        if (adminCurrentTheme === 'dark') {
            icon.className = 'fas fa-sun';
        } else {
            icon.className = 'fas fa-moon';
        }
        
        // Save to localStorage
        localStorage.setItem('admin-theme', adminCurrentTheme);
        
        // Add animation
        themeBtn.style.transform = 'rotate(360deg) scale(1.2)';
        setTimeout(() => {
            themeBtn.style.transform = 'rotate(0deg) scale(1)';
        }, 300);
    }
    
    // Load saved theme on page load
    window.addEventListener('load', function() {
        const savedTheme = localStorage.getItem('admin-theme') || 'light';
        if (savedTheme === 'dark') {
            adminCurrentTheme = 'dark';
            document.documentElement.setAttribute('data-theme', 'dark');
            const themeBtn = document.getElementById('manualAdminThemeBtn');
            if (themeBtn) {
                const icon = themeBtn.querySelector('i');
                icon.className = 'fas fa-sun';
            }
        }
    });
    
    // Keyboard shortcut
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.shiftKey && e.key === 'J') {
            e.preventDefault();
            toggleAdminTheme();
        }
    });
</script>

</body>
</html>
