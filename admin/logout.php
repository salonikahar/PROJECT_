<?php

session_start();

if (isset($_GET['logout'])) {
    if (isset($_SESSION['admin_logged_in'])) {
       
        unset($_SESSION['admin_logged_in']);
        unset($_SESSION['admin_email']);
        unset($_SESSION['admin_name']);
        
        
        session_destroy();
        
       
        header('Location: login.php');
        exit;
    }
}

?>
	