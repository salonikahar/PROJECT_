<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
      <!-- Bootstrap CSS -->

  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            margin-bottom: 20px;
        }
        .content p {
            font-size: 18px;
            color: #555;
            line-height: 1.6;
        }
        .contact-info {
            margin-top: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .contact-info a {
            color: #333;
            text-decoration: none;
            font-size: 18px;
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            transition: color 0.3s ease;
        }
        .contact-info a:hover {
            color: #007bff;
        }
        .contact-info i {
            margin-right: 10px;
            color: #007bff;
            font-size: 20px;
        }
    </style>
</head>
<body>

    <?php include('sidemenu.php'); ?>

    <div class="content">
        <div id="help">
            <h2>Stuck in a problem? Get Help</h2>
            <p>Here you can find help related to the admin dashboard or contact us directly through:</p>
            <div class="contact-info">
                <a href="mailto:info@sneaker_hub.com"><i class="fas fa-envelope"></i> info@sneaker_hub.com</a>
                <a href="tel:+1321726773"><i class="fas fa-phone"></i> +1 321 726 773</a>
                <a href="https://facebook.com/sneaker_hub_unite" target="_blank"><i class="fab fa-facebook"></i> sneaker_hub_unite</a>
                <a href="https://instagram.com/sneaker_hub" target="_blank"><i class="fab fa-instagram"></i> sneaker_hub_34</a>
            
            </div>
        </div>
    </div>

</body>
</html>