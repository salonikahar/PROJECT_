<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit();
}

include('../server/connection.php');


if (isset($_POST['edit_user'])) {
    $user_id = $_POST['user_id'];
    $name = $_POST['user_name'];
    $number = $_POST['user_number'];
    $email = $_POST['user_email'];
    $password = $_POST['user_password'];

    $update_sql = "UPDATE users SET 
        user_name = ?, 
        user_number = ?, 
        user_email = ?, 
        user_password = ? 
        WHERE user_id = ?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssi", $name, $number, $email, $password, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('User updated successfully!'); window.location='users.php';</script>";
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}


if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
} elseif (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
} else {
    echo "No user ID provided.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    } else {
        echo "User not found.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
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
            <h1>Edit User</h1>
        </div>
        <form action="edit_user.php?user_id=<?php echo $user['user_id']; ?>" method="post">
          
            <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
            <div class="form-group">
                <label for="user_name">Name</label>
                <input type="text" id="user_name" name="user_name" placeholder="User Name" value="<?php echo htmlspecialchars($user['user_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="user_number">Phone Number</label>
                <input type="text" id="user_number" name="user_number" placeholder="User Number" value="<?php echo htmlspecialchars($user['user_number']); ?>" required>
            </div>
            <div class="form-group">
                <label for="user_email">Email</label>
                <input type="email" id="user_email" name="user_email" placeholder="User Email" value="<?php echo htmlspecialchars($user['user_email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="user_password">Password</label>
                <input type="password" id="user_password" name="user_password" placeholder="User Password" value="<?php echo htmlspecialchars($user['user_password']); ?>" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Save Changes" name="edit_user">
            </div>
        </form>
    </div>

</body>
</html>