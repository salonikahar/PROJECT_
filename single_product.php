<?php 
  include('server/connection.php');

  if(isset($_GET['product_id'])){
    $product_id = $_GET['product_id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result();
  } else {
    header('location: index.php');
  }
  
?>

  <?php  include('header.php'); ?>

<!-- Single Product Section -->
<section class="container single-product my-5 pt-5">
  <div class="row mt-5">
    <?php while($row = $product->fetch_assoc()){ ?>
      <div class="col-lg-5 col-md-6 col-sm-12">
        <img class="img pb-1 mt-5" src="assets/imgs/<?php echo $row['product_image']; ?>" height="380" width="380">
      </div>
      <div class="col-lg-6 col-md-12 col-sm-12 mt-5" style="color:black;">
        <h1  class="py-4" style="font-family:Baskervville SC;"><?php echo $row['product_name']; ?></h1>
        <h3 style="font-family:Roboto Slab;">$<?php echo $row['product_price']; ?></h3><br>
      

        <form method="POST" action="cart.php">
          <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>"/>
          <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>"/>
          <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>"/>
          <input type="hidden" name="product_price" value="<?php echo $row['product_price']; ?>"/>


          <input type="number" name="product_quantity" value="1">
          <button class="buy-btn" type="submit" name="add_to_cart">Add to Cart</button>
        </form>

        <h4 class="mt-4" style="font-family: monospace;">Product Details</h4>
        <span style="font-family: sans-serif;"><?php echo $row['product_description']; ?></span>
      </div>
    <?php } ?>
  </div>
</section>


<?php  include('footer.php'); ?>