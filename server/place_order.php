// ✅ If validation passes → Insert into DB
include('../server/connection.php');

// Assuming user_id is stored in session after login
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    // user not logged in — redirect or show error
    echo "<script>alert('User not logged in.'); window.location='../login.php';</script>";
    exit();
}

$stmt = $conn->prepare("INSERT INTO orders (order_cost, user_id, user_phone, user_city, user_address) 
                        VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("disss", 
    $old['total'],     // order_cost
    $user_id,          // user_id
    $old['phone'],     // user_phone
    $old['city'],      // user_city
    $old['address']    // user_address
);

if ($stmt->execute()) {
    // ✅ Inserted successfully
    unset($_SESSION['cart']);
    unset($_SESSION['total']);

    echo "<script>alert('Order placed successfully!');window.location='../index.php';</script>";
} else {
    echo "<script>alert('Something went wrong, please try again.');window.location='../checkout.php';</script>";
}

$stmt->close();
$conn->close();
