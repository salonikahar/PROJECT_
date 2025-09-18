<?php

session_start();

include('server/connection.php');

if (isset($_SESSION['logged_in'])) {
    header('Location: account.php');
    exit;
}

if (isset($_POST['login_btn'])) {

    $email = $_POST['email'];
    $password = md5($_POST['password']);  


    $stmt = $conn->prepare("SELECT user_id, user_name, user_email FROM users WHERE user_email=? AND user_password=? LIMIT 1");
    $stmt->bind_param('ss', $email, $password);

    if ($stmt->execute()) {
        $stmt->bind_result($user_id, $user_name, $user_email);
        $stmt->store_result();

        if ($stmt->num_rows() == 1) {
            $stmt->fetch();
            
      
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $user_name;
            $_SESSION['user_email'] = $user_email;
            $_SESSION['logged_in'] = true;

          
            $update_stmt = $conn->prepare("UPDATE users SET login_time = NOW(), status = 'active' WHERE user_email = ?");
            $update_stmt->bind_param('s', $email);
            $update_stmt->execute();

            echo "<script>alert('Logged in successfully!'); window.location='account.php';</script>";
            exit;
        } else {
            header('Location: login.php?message=' . urlencode('Could not verify your account'));
            exit;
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
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous"/>
    <link rel="stylesheet" href="assets/css/style.css"/>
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
            <h3 class="font-weight-bold mt-3" style="color:black; font-family: monospace;">LOGIN</h3><hr>
            <div class="form-group">
             
                <input type="text"  style="font-family: Poppins;" class="form-control" id="login-email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group mt-4">
                <input type="password"  style="font-family: Poppins;" class="form-control" id="login-password" name="password" placeholder="Password" required>
            </div>
            <div class="form-group mt-3">
                <button type="submit" class="btn login-btn" name="login_btn" id="login-btn" value="Login">login</button>
            </div>
            <div class="form-group mt-2">
                <a id="register-url" class="btn register-url" href="register.php">Don't have an account ? Register instead</a>
            </div>
        </form>
    </div>
</section>



 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>    