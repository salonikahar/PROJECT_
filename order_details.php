<?php
include('server/connection.php');

if (isset($_POST['order_details_btn']) && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order_details = $stmt->get_result();

    $order_total_price = calculateTotalOrderPrice($order_details);

} else {
    header('location: account.php');
    exit;
}

function calculateTotalOrderPrice($order_details) {
    $total = 0;
    foreach ($order_details as $row) {
        $product_price = $row['product_price'];
        $product_quantity = $row['product_quantity'];
        $total += $product_price * $product_quantity;
    }
    return $total;
}
?>

<?php include('header.php'); ?>

<!-- Orders Details -->
<section class="order container mx-auto"><br><br><br><br><br><br>
    <div class="container" style="color:black;"><hr>
        <h2 style="font-family:revert;" align="center">Your Orders</h2>
        <hr class="mx-auto">
    </div>

    <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
    <thead>
        <tr>
            <th style="padding: 8px; border: 1px solid #ddd;">Product</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Price</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Quantity</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($order_details as $row) { ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    <img src="assets/imgs/<?php echo $row['product_image']; ?>" alt="Product Image" style="max-width: 100px; max-height: 100px; display: block; margin-bottom: 8px;">
                    <?php echo $row['product_name']; ?>
                </td>
                <td style="padding: 8px; border: 1px solid #ddd;">$<?php echo $row['product_price']; ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; text-align: center;"><?php echo $row['product_quantity']; ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>


    <!-- Payment and Invoice Section -->
    <?php if ($order_status == "not paid yet") { ?>
        <form style="float: right;" action="payment.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
            <input type="hidden" name="order_total_price" value="<?php echo $order_total_price; ?>">
            <input type="hidden" name="order_status" value="<?php echo $order_status; ?>">
            <input type="submit" name="order_pay_btn" value="Pay Now" class="btn btn-primary" style="background-color: skyblue; color: black;">
        </form>
    <?php } elseif ($order_status != "not paid yet") { ?>
        
        <form style="float: right;" action="generate_invoice.php" method="GET">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
            <input type="submit" name="download_invoice" value="Download Invoice" class="btn btn-primary" style="background-color: skyblue; color: black;">
        </form>
    <?php } ?>
</section><br><br>

<?php include('footer.php'); ?>