<?php
session_start();

if (empty($_SESSION['cart'])) {
    echo "<script>alert('Please add products first!');window.location='index.php';</script>";
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo "<script>alert('You must be logged in to place an order!');window.location='login.php';</script>";
    exit();
}



include('header.php');

// Show validation errors (if redirected from place_order.php)
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old_data'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_data']);
?>
<style>
    /* Light Theme Placeholder */
    .form-control::placeholder {
        color: #888;
        opacity: 1;
    }

    /* Dark Theme Placeholder */
    body.dark-theme .form-control::placeholder {
        color: #fff;
    }

    .error-msg {
        color: red;
        font-size: 0.9rem;
        margin-top: 4px;
    }
</style>

<!-- Checkout Form -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 style="font-family: Protest Guerrilla;color:dodgerblue;">Place order</h2>
        <h3 style="color:black; font-family: Poppins;">Let us know where to ship your order</h3>
    </div>
    <div class="container form-container">

        <?php if (!empty($errors)): ?>
            <div class="alert alert-dark">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="checkout-form" method="POST" action="server/place_order.php">
            <div class="form-group-container">

                <!-- Name -->
                <div class="form-group checkout-small-element">
                    <input type="text" class="form-control" id="checkout-name" name="name" placeholder="Enter Name"
                        required value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>">
                    <?php if (in_array("Name must be at least 3 characters long.", $errors)): ?>
                        <div class="error-msg">Name must be at least 3 characters long.</div>
                    <?php endif; ?>
                </div>

                <!-- Email -->
                <div class="form-group checkout-small-element">
                    <input type="email" class="form-control" id="checkout-email" name="email" placeholder="Email"
                        required value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
                    <?php if (in_array("Invalid email format.", $errors)): ?>
                        <div class="error-msg">Invalid email format.</div>
                    <?php endif; ?>
                </div>

                <!-- Phone -->
                <div class="form-group checkout-small-element">
                    <input type="tel" class="form-control" id="checkout-phone" name="phone"
                        placeholder="Enter Phone Number" required
                        value="<?php echo htmlspecialchars($old['phone'] ?? ''); ?>">
                    <?php if (in_array("Phone number must be exactly 10 digits.", $errors)): ?>
                        <div class="error-msg">Phone number must be exactly 10 digits.</div>
                    <?php endif; ?>
                </div>

                <!-- City -->
                <div class="form-group checkout-small-element">
                    <input type="text" class="form-control" id="checkout-city" name="city" placeholder="City" required
                        value="<?php echo htmlspecialchars($old['city'] ?? ''); ?>">
                    <?php if (in_array("City must be at least 2 characters long.", $errors)): ?>
                        <div class="error-msg">City must be at least 2 characters long.</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Address -->
            <div class="form-group checkout-large-element">
                <input type="text" class="form-control" id="checkout-address" name="address" placeholder="Address"
                    value="<?php echo htmlspecialchars($old['address'] ?? ''); ?>">
                <?php if (in_array("Address must be at least 5 characters long.", $errors)): ?>
                    <div class="error-msg">Address must be at least 5 characters long.</div>
                <?php endif; ?>
            </div>

            <!-- Total + Submit -->
            <div class="checkout-btn-container">
                <h6 style="color:black;">Total amount payable - $<?php echo $_SESSION['total']; ?></h6>
                <input type="hidden" name="total" value="<?php echo $_SESSION['total']; ?>">
                <input type="submit" class="btn btn-primary" id="checkout-btn" name="place_order" value="Place Order">
            </div>
        </form>
    </div>
</section>

<?php include('footer.php'); ?>