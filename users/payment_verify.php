<?php
session_start();
include("../db.php");
include("../razorpay_config.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Make sure a checkout was started */
if(!isset($_SESSION['checkout']))
{
    header("Location: view_cart.php");
    exit();
}

$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';
$razorpay_order_id   = $_POST['razorpay_order_id'] ?? '';
$razorpay_signature  = $_POST['razorpay_signature'] ?? '';

$expected_order_id = $_SESSION['checkout']['razorpay_order_id'];

if($razorpay_order_id !== $expected_order_id)
{
    die("Payment verification failed: order mismatch.");
}

/* Verify signature to confirm payment is REAL */
$generated = hash_hmac('sha256',
    $razorpay_order_id . "|" . $razorpay_payment_id,
    RAZORPAY_KEY_SECRET);

if($generated === $razorpay_signature)
{
    /* ---------- PAYMENT VERIFIED ---------- */

    $canteen_id = $_SESSION['checkout']['canteen_id'];
    $grand      = $_SESSION['checkout']['grand'];

    /* Check cart still has items from this canteen */
    $stmt = mysqli_prepare($conn,
        "SELECT SUM(total_price) AS tot
         FROM cart WHERE user_id=? AND canteen_id=?");
    mysqli_stmt_bind_param($stmt, "is", $user_id, $canteen_id);
    mysqli_stmt_execute($stmt);
    $cart_summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if(!$cart_summary || !$cart_summary['tot'])
    {
        die("Cart error. Please try again from cart page.");
    }

    /* Fetch cart items (with food names) for order_items snapshot */
    $stmt = mysqli_prepare($conn,
        "SELECT cart.food_id, cart.quantity, cart.total_price,
                food_menu.food_name, food_menu.price
         FROM cart
         JOIN food_menu ON cart.food_id = food_menu.id
         WHERE cart.user_id=? AND cart.canteen_id=?");
    mysqli_stmt_bind_param($stmt, "is", $user_id, $canteen_id);
    mysqli_stmt_execute($stmt);
    $item_result = mysqli_stmt_get_result($stmt);
    $order_items = [];
    while($it = mysqli_fetch_assoc($item_result))
    {
        $order_items[] = $it;
    }

    if(empty($order_items))
    {
        die("Cart empty. Add items and try again.");
    }

    /* Generate unique order id */
    do {
        $orderid = "ORD" . rand(100000, 999999);
        $check = mysqli_prepare($conn, "SELECT id FROM orders WHERE order_id=?");
        mysqli_stmt_bind_param($check, "s", $orderid);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
    } while(mysqli_stmt_num_rows($check) > 0);

    /* Insert order with paid status */
    $stmt = mysqli_prepare($conn,
        "INSERT INTO orders
          (order_id, user_id, canteen_id, total_amount, status,
           payment_status, razorpay_order_id, razorpay_payment_id)
         VALUES
          (?, ?, ?, ?, 'Order Received',
           'Paid', ?, ?)");
    mysqli_stmt_bind_param($stmt, "sisdss",
        $orderid, $user_id, $canteen_id, $grand, $razorpay_order_id, $razorpay_payment_id);

    if(mysqli_stmt_execute($stmt))
    {
        /* Save order items snapshot */
        $ok_items = true;
        foreach($order_items as $oi)
        {
            $ist = mysqli_prepare($conn,
                "INSERT INTO order_items (order_id, food_name, quantity, price, total_price)
                 VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($ist, "ssidd",
                $orderid, $oi['food_name'], $oi['quantity'],
                $oi['price'], $oi['total_price']);
            if(!mysqli_stmt_execute($ist)) { $ok_items = false; }
        }

        /* Clear only this canteen's items from cart */
        $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id=? AND canteen_id=?");
        mysqli_stmt_bind_param($stmt, "is", $user_id, $canteen_id);
        mysqli_stmt_execute($stmt);

        unset($_SESSION['checkout']);

        echo "<script>
                alert('Payment Successful! Order Placed. Order ID: $orderid');
                window.location='my_orders.php';
              </script>";
        exit();
    }
    else
    {
        die("Order insert failed: " . mysqli_error($conn));
    }
}
else
{
    /* Signature mismatch = fake payment */
    echo "<script>
            alert('Payment verification failed! Contact support.');
            window.location='view_cart.php';
          </script>";
    exit();
}
?>
