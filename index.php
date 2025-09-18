<?php
session_start();
include('header.php');

?>

<!--home-->

<section class="mb-5 mt-4 pt-5"> 
  <div id="carouselExampleIndicators" class="carousel slide mt-5" data-bs-ride="carousel">
    <!-- Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
        aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
        aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
        aria-label="Slide 3"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="assets/imgs/slider/nike-5126389_1280.jpg" class="d-block w-100" alt="Nike 1"
          style="height: 70vh; object-fit: cover; filter: brightness(70%);">

        <div class="carousel-caption d-none d-md-block">
          <h1 class="fw-bold text-light " style="color:white;">Exclusive Nike Sneakers</h1>
          <p class="text-light">Step into style with our latest sneaker collection</p>
          <a href="shop.php" style="background-color: #000; color: #fff;" class="btn btn-outline-light px-4 py-2">Shop
            Now</a> <a href="Contact.php" style="background-color: #000; color: #fff;"
            class="btn btn-outline-light px-4 py-2">Contact Us</a>
        </div>
      </div>

      <div class="carousel-item">
        <img src="assets/imgs/slider/nike-5128118_1280.jpg" class="d-block w-100 carousel-img" alt="Nike 2"
          style="height: 70vh; object-fit: cover; filter: brightness(70%);">

        <div class="carousel-caption d-none d-md-block fixed-caption">
          <h1 class="fw-bold text-light" style="color:white;">Comfort Meets Performance</h1>
          <p class="text-light">Find sneakers designed for your lifestyle</p>
          <a href="shop.php" style="background-color: #000; color: #fff;" class="btn btn-outline-light px-4 py-2">Shop
            Now</a> <a href="Contact.php" style="background-color: #000; color: #fff;"
            class="btn btn-outline-light px-4 py-2">Contact Us</a>
        </div>
      </div>

      <div class="carousel-item">
        <img src="assets/imgs/slider/sneakers-8001394_1280.jpg" class="d-block w-100 carousel-img" alt="Sneakers"
          style="height: 70vh; object-fit: cover; filter: brightness(70%);">

        <div class="carousel-caption d-none d-md-block fixed-caption">
          <h1 class="fw-bold text-light">Sneakers Hub Collection</h1>
          <p class="text-light">Limited edition releases, only here!</p>
          <a href="shop.php" style="background-color: #000; color: #fff;" class="btn btn-outline-light px-4 py-2">Shop
            Now</a> <a href="Contact.php" style="background-color: #000; color: #fff;"
            class="btn btn-outline-light px-4 py-2">Contact Us</a>
        </div>
      </div>
    </div>


    <!-- Controls -->
    <button class="carousel-control-prev" style="color:white;" type="button" data-bs-target="#carouselExampleIndicators"
      data-bs-slide="prev"
      style="background-color: transparent;"
        onmouseover="this.style.backgroundColor='transparent'" 
        onmouseout="this.style.backgroundColor='transparent'">
      <span class="carousel-control-prev-icon " aria-hidden="true" ></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
      data-bs-slide="next"
      style="background-color: transparent;"
        onmouseover="this.style.backgroundColor='transparent'" 
        onmouseout="this.style.backgroundColor='transparent'">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>


</section>



<!--featured-->

<section id="featured" class="" style="color: black; font-family: 'Baskervville SC',sans-serif; margin-left:" 60px;>
  <div class="container text-center">
    <h2 style="color:darkgoldenrod;">step into style with the iconic air jordan four collection</h2><br><br>
  </div>
  <div class="row mx-auto container-fluid">



    <!--jordan mids-->

    <?php include('server/jordan_4.php'); ?>

    <?php while ($row = $jordan_4->fetch_assoc()) { ?>

      <div class="product text-center col-lg-3 col-md-4 col-sm-12 mb-5">
        <img class="img-f mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" height="250" width="250">
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">$ <?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn">get
            yours</button></a>
      </div>

    <?php } ?>
  </div>
</section>



<!--banner2-->



<section id="banner2" class="my-5 py-5" style="color: black; font-family: Poppins;"></section>


<section id="featured" class="" style="color: black; font-family: 'Baskervville SC',sans-serif; margin-left:" 60px;>
  <div class="container text-center">
    <h2 style="color:darkblue;">hall of fame - best rated air max articles of the year</h2><br><br>
  </div>
  <div class="row mx-auto container-fluid">


    <!--airmax-->

    <?php include('server/get_featured_products.php'); ?>

    <?php while ($row = $featured_products->fetch_assoc()) { ?>

      <div class="product text-center col-lg-3 col-md-4 col-sm-12 mb-5">
        <img class="img-f mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" height="250" width="250">
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">$ <?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn">buy
            now</button></a>
      </div>

    <?php } ?>

  </div>
</section>


<!--banner3-->

<section id="banner3" class="my-5 py-5" style="color: black;"></section>

<section id="featured" class="" style="color: black; font-family: 'Baskervville SC',sans-serif; margin-left:" 60px;>
  <div class="container text-center">
    <h2>the ogs never fade - here are the best picks of air jordan mids</h2><br><br>
  </div>
  <div class="row mx-auto container-fluid">



    <!--jodan mids-->

    <?php include('server/watches.php'); ?>

    <?php while ($row = $watches->fetch_assoc()) { ?>

      <div class="product text-center col-lg-3 col-md-4 col-sm-12 mb-5">
        <img class="img-f mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" height="250" width="250">
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">$ <?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn">shop
            now</button></a>
      </div>

    <?php } ?>

  </div>
</section>


<!--banner4-->



<section id="banner4" class="my-5 py-5" style="color: black; font-family: Poppins;"></section>


<section id="featured" class="" style="color: black; font-family: 'Baskervville SC',sans-serif; margin-left:" 60px;>
  <div class="container text-center">
    <h2>nike air force 1 - timeless classic with modern flair</h2><br><br>
  </div>
  <div class="row mx-auto container-fluid">


    <!--airforce 1-->

    <?php include('server/air_force1.php'); ?>

    <?php while ($row = $air_force->fetch_assoc()) { ?>

      <div class="product text-center col-lg-3 col-md-4 col-sm-12 mb-5">
        <img class="img-f mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" height="250" width="250">
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">$ <?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn">buy
            yours</button></a>
      </div>

    <?php } ?>

  </div>
</section>

<?php include('footer.php'); ?>