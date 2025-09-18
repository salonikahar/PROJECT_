
<?php
session_start();


if (isset($_POST['add_to_cart'])) {

    
    if (isset($_SESSION['cart'])) {

        $products_array_ids = array_column($_SESSION['cart'], "product_id");

        
        if (!in_array($_POST['product_id'], $products_array_ids)) {

            $product_array = array(
                'product_id' => $_POST['product_id'],
                'product_name' => $_POST['product_name'],
                'product_price' => $_POST['product_price'],
                'product_image' => $_POST['product_image'],
                'product_quantity' => $_POST['product_quantity']
            );

            $_SESSION['cart'][$_POST['product_id']] = $product_array;

        } else {
            echo '<script>alert("Product is already added")</script>';
        }

    } else {

        $product_array = array(
            'product_id' => $_POST['product_id'],
            'product_name' => $_POST['product_name'],
            'product_price' => $_POST['product_price'],
            'product_image' => $_POST['product_image'],
            'product_quantity' => $_POST['product_quantity']
        );

        $_SESSION['cart'][$_POST['product_id']] = $product_array;
    }

    
    calculateTotalcart();

} else if (isset($_POST['remove_product'])) {

    $product_id = $_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);

    
    calculateTotalcart();

} else if (isset($_POST['edit_quantity'])) {

    
    $product_id = $_POST['product_id'];
    $product_quantity = $_POST['product_quantity'];


    $product_array = $_SESSION['cart'][$product_id];

   
    $product_array['product_quantity'] = $product_quantity;

    
    $_SESSION['cart'][$product_id] = $product_array;

   
    calculateTotalcart();

} else if (isset($_POST['checkout'])) {

    if (!empty($_SESSION['cart'])) {
    
        $_SESSION['cart'] = [];
        $_SESSION['total'] = 0;

        header('Location: checkout.php');
        exit();
    } else {
        echo '<script>alert("Please add products first")</script>';
    }
}

function calculateTotalcart() {
    $total = 0;

    foreach ($_SESSION['cart'] as $key => $value) {
        $price = $value['product_price'];
        $quantity = $value['product_quantity'];
        $total += ($price * $quantity);
    }

    $_SESSION['total'] = $total;
}

?>

  <?php  include('header.php'); ?>

<section class="cart container mt-5">
    <div class="container" style="color:black;"><br><br><br><br><br><br>
        <h2 style="font-family:revert;">YOUR CART</h2>
        <hr width="1105">
    </div>

   
    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) { ?>
        <table class="ml-6" style="color:black;">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
            </tr>

            
            <?php foreach ($_SESSION['cart'] as $key => $value) { 
                $product_name = isset($value['product_name']) ? $value['product_name'] : 'Unknown';
                $product_price = isset($value['product_price']) ? $value['product_price'] : 0;
                $product_image = isset($value['product_image']) ? $value['product_image'] : 'default.png';
                $product_quantity = isset($value['product_quantity']) ? $value['product_quantity'] : 1;
            ?>

            <tr>
                <td>
                    <div class="product-info">
                        <img src="assets/imgs/<?php echo $product_image; ?>" alt="<?php echo $product_name; ?>">      
                        <div>
                            <p class="mt-2"><?php echo $product_name; ?></p>
                            <small><span>$</span><?php echo $product_price; ?></small>
                            <br>
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $key; ?>">
                                <input type="submit" name="remove_product" class="remove-btn" value="remove">
                            </form>
                        </div>
                    </div>
                </td>

                <td>
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="product_id" value="<?php echo $key; ?>">
                        <input type="number" name="product_quantity" value="<?php echo $product_quantity; ?>" min="1">
                        <input type="submit" class="edit-btn" value="Edit" name="edit_quantity">
                    </form>
                </td>

                <td>
                    <span>$</span>
                    <span class="product-price"><?php echo $product_price * $product_quantity; ?></span>
                </td>
            </tr>

            <?php } ?>

        </table>

        <div class="cart-total" style="color:black;">
            <table>
            <tr>
                <td style="color:black;">Total - $<?php echo $_SESSION['total']; ?></td>
            </tr>
            </table>
        </div>

        <div class="checkout-container">
            <form method="POST" action="checkout.php">
                <input type="submit" class="btn checkout-btn" value="Checkout" name="checkout"> 
            </form>
        </div> 

    <?php } else { ?>
           <h5 class="mx-auto" style="color:black;"> - the cart is empty </h5>
    <?php } ?>

</section>


  <?php  include('footer.php'); ?>