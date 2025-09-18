<?php

session_start();

include('server/connection.php');


if (isset($_SESSION['logged_in'])) {
    header('Location: account.php');
    exit;
}   


if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $number = $_POST['number'];
    $email = $_POST['email'];
    $password = $_POST['password'];


    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters!');window.location='register.php';</script>";
        exit();
    } else {
       
        $stmt1 = $conn->prepare('SELECT count(*) FROM users WHERE user_email=?');
        $stmt1->bind_param('s', $email);
        $stmt1->execute();
        $stmt1->bind_result($num_rows);
        $stmt1->store_result();
        $stmt1->fetch();
       
        if ($num_rows != 0) {
            echo "<script>alert('This email is already registered!');window.location='register.php';</script>";
            exit();
        } else {
      
            $stmt = $conn->prepare("INSERT INTO users (user_name, user_number, user_email, user_password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $name, $number, $email, md5($password));

            if ($stmt->execute()) {
        
                echo "<script>alert('Registered successfully ! Please log in to explore further ');window.location='login.php';</script>";
                exit();
            } else {
                echo "<script>alert('Could not create account at the moment!');window.location='register.php';</script>";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>



<!-- Register Section -->
<section class="register-section my-5 py-5">
    <div class="container text-center mt-3 pt-5" style="color:black;">
        <h2 style="font-family: sans-serif; color: dodgerblue;"></h2><br>
    
    </div>
    <div class="mx-auto container">
        <form id="register-form" method="POST" action="register.php">
            <p style="color: red;">
                <?php if (isset($_GET['error'])) { echo $_GET['error']; } ?>
            </p>
            <div class="form-group">
                <h3 class="font-weight-bold" style="color:black; font-family: monospace;">REGISTER</h3>
                <hr>
                <input type="text" style="font-family: Poppins;" class="form-control" id="register-name" name="name" placeholder="Enter name" required>
            </div>
            <div class="form-group mt-4">
              
                <input type="text" style="font-family: Poppins;" class="form-control" id="register-number" name="number" placeholder="Enter number" required>
            </div>
            <div class="form-group mt-4">
            
                <input type="email" style="font-family: Poppins;" class="form-control" id="register-email" name="email" placeholder="Email" required>
            </div>
            
            <div class="form-group mt-4">
                <input type="password" style="font-family: Poppins;" class="form-control" id="register-password" name="password" placeholder="Create password" required>
            </div>
            <div class="form-group mt-3">
                <button type="submit" class="btn register-btn" id="register-btn" name="register" value="Register">Register
            </div>
            <div class="form-group mt-2">
                <a id="login-url" class="btn login-url" href="login.php">Already have an account ? Login</a>
            </div>
        </form>
    </div>
</section>






 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html> 

