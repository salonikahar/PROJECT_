<?php
session_start();
include('server/connection.php');


if (!isset($_SESSION['logged_in'])) {
  header('location: login.php');
  exit;
}


if (isset($_GET['logout'])) {
  $user_id = $_SESSION['user_id'];


  $stmt = $conn->prepare("UPDATE users SET status = 'inactive' WHERE user_id = ?");
  $stmt->bind_param('i', $user_id);
  $stmt->execute();


  session_unset();
  session_destroy();
  header('location: login.php');
  exit;
}


if (isset($_POST['change_password'])) {
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirmPassword'];
  $user_email = $_SESSION['user_email'];

  // Password validation
  if ($password !== $confirmPassword) {
    header('location: account.php?error=Passwords do not match');
    exit;
  } else if (strlen($password) < 6) {
    header('location: account.php?error=Password must be at least 6 characters');
    exit;
  } else {
    // Hash password securely
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare('UPDATE users SET user_password=? WHERE user_email=?');
    $stmt->bind_param('ss', $hashedPassword, $user_email);

    if ($stmt->execute()) {
      header('location: account.php?message=Password has been updated successfully');
      exit;
    } else {
      header('location: account.php?error=Could not update password');
      exit;
    }
  }
}



if (isset($_SESSION['logged_in'])) {
  $user_id = $_SESSION['user_id'];
  $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=?");
  $stmt->bind_param('i', $user_id);
  $stmt->execute();
  $orders = $stmt->get_result();
}
?>

<?php include('header.php'); ?>

<style>
:root,
[data-bs-theme="light"] {
  --my-button-bg: #0dcaf0;
  --my-text-color: #000;
}

[data-bs-theme="dark"] {
  --my-button-bg: #31d2f2;
  --my-text-color: #fff;
}

.btn-custom {
  background-color: var(--my-button-bg);
  color: var(--my-text-color);
}

</style>

<!-- Account Info -->
<section class="my-5 py-5">
  <div class="row container mx-auto mt-5 " style="color:black; font-family:revert-layer;">
    <?php if (isset($_GET['payment_message'])) { ?>
      <p class="mt-5 text-center" style="color:green;"><?php echo $_GET['payment_message']; ?></p>
    <?php } ?>
    <div class="text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12" id="account-info"
      style=" border-radius: 10px;  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);">
      <h3 class="font-weight-bold">account info</h3>
      <div class="account-info mt-5">
        <p><span style="color:dodgerblue; font-family: new Amsterdam;">Name</span> <span
            style="font-family:sans-serif;"> -
            <?php if (isset($_SESSION['user_name'])) {
              echo $_SESSION['user_name'];
            } ?></span></p>
        <p><span style="color:dodgerblue; font-family: new Amsterdam;">E-mail</span> <span
            style="font-family:sans-serif;"> -
            <?php if (isset($_SESSION['user_email'])) {
              echo $_SESSION['user_email'];
            } ?></span></p>
        <p><a href="account.php?logout=1" id="logout-btn">Logout</a></p>
        <p class="mt-4" style="font-family:sans-serif;">Welcome to your account dashboard ! Here you can view and<br>
          manage your orders, update your personal information, and track your order status. Stay connected with us for
          the latest updates <br><br>note - you can download invoice of your order from order detils section</p>

      </div>
    </div>
    <div class="col-lg-6 col-md-12 col-sm-12 mt-4" style="color:black; font-family:revert-layer;">
      <form id="account-form" method="POST" action="account.php" style=" ">
        <p class="text-center" style="color:red;"><?php if (isset($_GET['error'])) {
          echo $_GET['error'];
        } ?></p>
        <p class="text-center" style="color:green;"><?php if (isset($_GET['message'])) {
          echo $_GET['message'];
        } ?></p>
        <h3>change password</h3>
        <hr class="mx-auto">
        <div class="form-group">
          <label></label>
          <input type="password" class="form-control" id="account-password" name="password" placeholder="new password"
            required>
        </div>
        <label></label>
        <div class="form-group">
          <input type="password" class="form-control" id="account-password-confirm" name="confirmPassword"
            placeholder="confirm password" required>
        </div>
        <div class="form-group"><br>
          <input type="submit" style="background-color: skyblue; font-family: monospace; color: black;"
            value="Change Password" name="change_password" class="btn" id="change-pass-btn">
        </div>
      </form>
    </div>
  </div>
</section>

<!-- Orders Section -->

<section class="order container mx-auto">
  <div class="container" style="color:black;">
    <h2 style="font-family:revert;" align="center">Your Orders</h2>

  </div>

 <style>
  /* Add margin around the whole table */
  .custom-table {
    margin: 20px auto;        /* top-bottom 20px, center horizontally */
    border-collapse: collapse;
    width: 90%;               /* responsive width */
    max-width: 1000px;
  }

  /* Padding inside table cells */
  .custom-table th,
  .custom-table td {
    padding: 12px 15px;       /* vertical 12px, horizontal 15px */
    border: 1px solid #414141ff;   /* light border for clarity */
    text-align: center;
  }

  /* Optional: Header background and bold text */
  .custom-table thead th {
    font-family: monospace;
    font-weight: bold;
    background-color: #3f3e3e46;
  }
</style>

<div class="table-responsive">
  <table class="custom-table">
    <thead>
      <tr>
        <th>Order ID</th>
        <th>Order Cost</th>
        <th>Order Status</th>
        <th>Order Date</th>
        <th>Order Details</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $orders->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $row['order_id']; ?></td>
          <td>₹<?php echo number_format($row['order_cost'], 2); ?></td>
          <td><?php echo $row['order_status']; ?></td>
          <td><?php echo date("d M Y, h:i A", strtotime($row['order_date'])); ?></td>
          <td>
            <form method="POST" action="order_details.php">
              <input type="hidden" name="order_status" value="<?php echo $row['order_status']; ?>">
              <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
              <button type="submit" name="order_details_btn">DETAILS</button>
            </form>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>






</section>


<?php include('footer.php'); ?>