<?php
session_start();

$total = 0;

// Set total price from order or session
if (isset($_POST['order_pay_btn'])) {
    $order_total_price = $_POST['order_total_price'];
    $total = $order_total_price;
    $_SESSION['payment_from_order'] = true;

    if (isset($_POST['order_id'])) {
        $_SESSION['order_id'] = $_POST['order_id'];
    }
}

// Check session total
if (isset($_SESSION['total']) && $_SESSION['total'] != 0 && !isset($_POST['order_pay_btn'])) {
    $total = $_SESSION['total'];
    unset($_SESSION['payment_from_order']);
}

// Get order ID
$order_id = isset($_SESSION['order_id']) ? $_SESSION['order_id'] : null;

// Redirect if there’s no valid order
if ($total <= 0 || !$order_id) {
    header("Location: index.php?error=Invalid order details.");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-image: url('assets/imgs/payment.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 15px 15px 15px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            text-align: center;
        }

        h2 {
            font-size: 36px;
            color: black;
            margin-bottom: 20px;
        }

        h4 {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
        }

        hr {
            margin: 20px 0;
            border: 1px solid #ddd;
        }

        .alert {
            background-color: #dff0d8;
            border-color: #d6e9c6;
            color: #3c763d;
            font-size: 18px;
            border-radius: 8px;
            padding: 20px;
        }

        .alert p {
            color: #555;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .paypal-button-container {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<!-- Payment Form -->
<section>
    <div class="container">
        <h2>Confirm Payment</h2>
        <hr>
        <div class="alert">
            <?php if($total > 0) { ?>
                <p>Total amount payable including shipping charge:<br>
                <h1>$<?php echo number_format($total, 2); ?></h1></p>
                <div id="paypal-button-container"></div>
            <?php } else { ?>
                <p>You don't have an order.</p>
            <?php } ?>
        </div>
    </div>
</section>

<script src="https://www.paypal.com/sdk/js?client-id=AeJoe3fqIX8glsDLGa_zdqUcEGFYGsVltqhkrXCPJ6BDAE5jInDCN-xxN106-5_etahy-YCrx7iahtYP"></script>
<script>
    paypal.Buttons({
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: '<?php echo $total; ?>'
                    }
                }]
            });
        },

        onApprove: function(data, actions) {
            return actions.order.capture().then(function(orderData) {
                console.log('Capture result', orderData, JSON.stringify(orderData, null, 2));

                var transaction = orderData.purchase_units[0].payments.captures[0];
                alert('Transaction ' + transaction.status + ': ' + transaction.id + '\n\nSee console for all available details');

                // Redirect to the server-side processing page
                window.location.href = "server/complete_payment.php?transaction_id=" + transaction.id + "&order_id=" + <?php echo json_encode($order_id); ?>;
            });
        },

        onError: function(err) {
            console.error('An error occurred during the transaction', err);
            alert('An error occurred while processing your payment. Please try again.');
        }

    }).render('#paypal-button-container');
</script>

</body>
</html>