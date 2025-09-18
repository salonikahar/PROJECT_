<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sneaker Hub</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"
    integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous" />

  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets\css\style.css" />
  <!-- <link rel="stylesheet" href="assets/css/style.css" /> -->
  <link rel="stylesheet" href="assets/css/dark-mode.css" />
  <script src="assets/js/dark-mode.js" defer></script>
  <style>
    :root {
      --icon-color: #000;
      /* default: black for light theme */
      --icon-hover: #444;
      /* hover effect in light */
    }

    [data-theme="dark"] {
      --icon-color: #fff;
      /* white for dark theme */
      --icon-hover: #ccc;
      /* hover effect in dark */
    }

    .nav-link i,
    .search-button i,
    #navThemeBtn i {
      color: var(--icon-color);
      transition: color 0.3s ease;
    }

    .nav-link i:hover,
    .search-button i:hover,
    #navThemeBtn i:hover {
      color: var(--icon-hover);
    }
  </style>
</head>

<body>



  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white fixed-top navbar-light">
    <div class="container-fluid px-5 ">
      <img src="assets/imgs/sneakershub_logo_light.png" data-theme-src-light="assets/imgs/sneakershub_logo_light.png"
        data-theme-src-dark="assets/imgs/sneakershub_logo_dark.png" height="70" width="70">


      <form action="search.php" method="GET" class="topnav d-none d-lg-block mx-auto ms-5">
        <input type="text" name="query" placeholder="search...">
        <button type="submit" class="search-button">
          <i class="fas fa-search"></i>
        </button>
      </form>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mx-auto custom-nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="shop.php">Shop</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="about.php">About</a>
          </li>
        </ul>

        <a href="cart.php" class="nav-link"><i class="fa fa-shopping-bag"></i></a>
        <a style="margin-right: 10px;" href="account.php" class="nav-link"><i class="fa fa-user-circle"></i></a>

        <button class="btn btn-outline-primary p-2 pe-3" onclick="toggleTheme()" id="navThemeBtn"
          style="margin-right: 10px; ">
          <i class="fas fa-moon" class=""></i>
        </button>

  </nav>

  <script>
    function toggleTheme() {
      currentTheme = currentTheme === 'light' ? 'dark' : 'light';

      // Set theme
      document.documentElement.setAttribute('data-theme', currentTheme);

      // === Change logo based on theme ===
      const logo = document.querySelector('img[data-theme-src-light]');
      if (logo) {
        if (currentTheme === 'dark') {
          logo.src = logo.getAttribute('data-theme-src-dark');
        } else {
          logo.src = logo.getAttribute('data-theme-src-light');
        }
      }


      // Nav button update
      const navThemeBtn = document.getElementById('navThemeBtn');
      if (navThemeBtn) {
        navThemeBtn.innerHTML = currentTheme === 'dark'
          ? '<i class="fas fa-sun"></i>'
          : '<i class="fas fa-moon"></i>';
      }

      // Save theme
      localStorage.setItem('theme', currentTheme);
    }

    // === Load saved theme ===
    window.addEventListener('load', function () {
      const savedTheme = localStorage.getItem('theme') || 'light';
      currentTheme = savedTheme;
      document.documentElement.setAttribute('data-theme', savedTheme);

      // Logo on load
      const logo = document.querySelector('img[data-theme-src-light]');
      if (logo) {
        logo.src = savedTheme === 'dark'
          ? logo.getAttribute('data-theme-src-dark')
          : logo.getAttribute('data-theme-src-light');
      }
    });



  </script>