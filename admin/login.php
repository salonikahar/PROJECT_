<?php

session_start();

include('../server/connection.php');

if (isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

if (isset($_POST['login_btn'])) {

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $stmt = $conn->prepare("SELECT admin_id, admin_name, admin_email, admin_password FROM admins WHERE admin_email=? AND admin_password = ? LIMIT 1");
    $stmt->bind_param('ss', $email,$password);

    if ($stmt->execute()) {

        $stmt->bind_result($admin_id, $admin_name, $admin_email, $admin_password);
        $stmt->store_result();

        if ($stmt->num_rows() == 1) {
            $stmt->fetch();

            
                $_SESSION['admin_id'] = $admin_id;
                $_SESSION['admin_name'] = $admin_name;
                $_SESSION['admin_email'] = $admin_email;
                $_SESSION['admin_logged_in'] = true;
                
                echo "<script>alert('Admin Logged in successfully!'); window.location='index.php';</script>";
               

             }else {

                header('Location: login.php?message=' . urlencode('Could not verify your account'));
               
        }

    } else {

        header('Location: login.php?error=' . urlencode('Something went wrong'));
        exit;
    }
}


?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous"/>
    <link rel="stylesheet" href="assets/css/style.css"/>

    <style>

    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=New+Amsterdam&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100..900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Sevillana&display=swap');    
 

        
     .login-section {
    background-image: url('../assets/imgs/j28.jpg'); /* Replace with your image path */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh; /* Covers the full height of the section */
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0; /* Removes default margins */
}



#login-form {
    margin-right:10px ;
    background-color: rgba(255, 255, 255, 0.8); /* Slightly transparent background for the form */
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    width: 100%;
    max-width: 400px; /* Adjust the form width */
}



    .login-btn{
        background-color: black;
        padding: 5px;
        height: 40px;
        width: 100px;
        color: gold;
    }
    .login-btn:hover{
        
        background-color: black;
        color:gold;
         
    }            
    .register-url:hover{
        color: black;
        transform: scale(1.0.5);
        text-shadow : 0 5px 10px rgba(0,0,0,0.3);
    }
    



    </style>
</head>
<body>



<!-- Login Section -->
<section class="login-section my-5 py-5">
    <div class="container text-center mt-3 pt-5" style="color:black;">
        <br><h2 style="font-family: sans-serif; color: dodgerblue;"></h2><br><br>

    </div>
    <div class="mx-auto container">
        <form id="login-form" action="login.php" method="POST">
            <p style="color:red;" class="text-center"><?php if (isset($_GET['error'])) { echo $_GET['error']; } ?></p>
            <h3 class="font-weight-bold mt-3" style="color:black; font-family: monospace;">ADMIN LOGIN</h3><hr>
            <div class="form-group">
              <label></label>
                <input type="text"  style="font-family: Poppins;" class="form-control" id="login-email" name="email" placeholder="Admin Email" required>
            </div>
            <div class="form-group">
              <label></label>
                <input type="password"  style="font-family: Poppins;" class="form-control" id="login-password" name="password" placeholder="Admin Password" required>
            </div>
            <div class="form-group"><br>
                <button type="submit" class="btn login-btn" name="login_btn" id="login-btn" value="Login">LOGIN</button>
            </div>
        </form>
    </div>
</section>


     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
    </html>    	