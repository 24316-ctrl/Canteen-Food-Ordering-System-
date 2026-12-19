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
$user_name = $_SESSION['user_name'];

$canteen_id = trim($_GET['canteen_id'] ?? '');

/* Require a canteen to checkout */
if($canteen_id == "")
{
    header("Location: view_cart.php");
    exit();
}

/* Get user email & mobile for prefill */
$stmt_u = mysqli_prepare($conn, "SELECT email, mobile FROM users WHERE id=?");
mysqli_stmt_bind_param($stmt_u, "i", $user_id);
mysqli_stmt_execute($stmt_u);
$user_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_u));

/* Get cart items of this canteen and calculate total */
$stmt = mysqli_prepare($conn,
    "SELECT canteen_id, food_id, quantity, total_price
     FROM cart WHERE user_id=? AND canteen_id=?");
mysqli_stmt_bind_param($stmt, "is", $user_id, $canteen_id);
mysqli_stmt_execute($stmt);
$cart_items = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

/* Get canteen name for display */
$stmt_c = mysqli_prepare($conn, "SELECT canteen_name FROM canteens WHERE canteen_id=?");
mysqli_stmt_bind_param($stmt_c, "s", $canteen_id);
mysqli_stmt_execute($stmt_c);
$canteen_row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_c));
$canteen_name = $canteen_row['canteen_name'] ?? $canteen_id;

if(!$cart_items)
{
    echo "<script>
            alert('Your cart is empty for this canteen! Add food items first.');
            window.location='view_cart.php';
          </script>";
    exit();
}

$grand       = 0;
$food_items  = [];

$stmt = mysqli_prepare($conn,
    "SELECT cart.*, food_menu.food_name, food_menu.price
     FROM cart
     JOIN food_menu ON cart.food_id = food_menu.id
     WHERE cart.user_id=? AND cart.canteen_id=?");
mysqli_stmt_bind_param($stmt, "is", $user_id, $canteen_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while($row = mysqli_fetch_assoc($result))
{
    $grand += $row['total_price'];
    $food_items[] = $row;
}

$amount_in_paise = round($grand * 100);

/* Create Razorpay Order via API */
$receipt = "RCPT_" . $user_id . "_" . rand(1000, 9999);

$api_data = json_encode([
    "amount"   => $amount_in_paise,
    "currency" => RAZORPAY_CURRENCY,
    "receipt"  => $receipt
]);

$ch = curl_init("https://api.razorpay.com/v1/orders");
curl_setopt_array($ch, [
    CURLOPT_USERPWD        => RAZORPAY_KEY_ID . ":" . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPHEADER     => ["Content-Type: application/json"],
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $api_data,
    CURLOPT_RETURNTRANSFER => true
]);
$response = curl_exec($ch);
curl_close($ch);

$order_data = json_decode($response, true);

if(!isset($order_data['id']))
{
    echo "<script>
            alert('Payment system error. Please try again.');
            window.location='view_cart.php';
          </script>";
    exit();
}

$razorpay_order_id = $order_data['id'];

/* Store in session for verification later */
$_SESSION['checkout'] = [
    "canteen_id"       => $canteen_id,
    "grand"            => $grand,
    "razorpay_order_id"=> $razorpay_order_id
];
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Payment</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f2f2f2;
}

.header{
    background:green;
    color:white;
    text-align:center;
    padding:20px;
    font-size:30px;
    font-weight:bold;
}

.container{
    max-width:850px;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:green;
}

.checkout-canteen{
    text-align:center;
    font-size:18px;
    font-weight:bold;
    color:#1e8449;
    background:rgba(17,153,142,0.12);
    display:inline-block;
    width:100%;
    padding:8px;
    border-radius:8px;
    box-sizing:border-box;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:green;
    color:white;
}

.total-row{
    font-size:20px;
    font-weight:bold;
    color:green;
}

#pay-btn{
    display:block;
    width:250px;
    margin:25px auto;
    padding:16px;
    background:#1a5fb4;
    color:white;
    border:none;
    border-radius:8px;
    font-size:20px;
    cursor:pointer;
}

#pay-btn:hover{
    background:#124a8e;
}

.cancel-link{
    text-align:center;
    margin-top:15px;
}

.cancel-link a{
    text-decoration:none;
    color:red;
    font-weight:bold;
}

.info{
    text-align:center;
    color:gray;
    font-size:14px;
    margin-top:10px;
}

</style>


<link rel="stylesheet" href="../responsive.css">




<body>

<div class="header">
CANTEEN FOOD ORDERING SYSTEM - CHECKOUT
</div>

<div class="container">

<h2>Order Summary</h2>

<p class="checkout-canteen"><?php echo htmlspecialchars($canteen_name); ?></p>

<div class="table-wrap"><table>

<tr>
<th>Food Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
</tr>

<?php foreach($food_items as $item) { ?>
<tr>
<td><?php echo htmlspecialchars($item['food_name']); ?></td>
<td>&#8377;<?php echo number_format($item['price'], 2); ?></td>
<td><?php echo $item['quantity']; ?></td>
<td>&#8377;<?php echo number_format($item['total_price'], 2); ?></td>
</tr>
<?php } ?>

<tr>
<td colspan="3"><b>Grand Total</b></td>
<td class="total-row">&#8377;<?php echo number_format($grand, 2); ?></td>
</tr>

</table></div>

<button id="pay-btn" onclick="openPayment()">
Pay <?php echo number_format($grand, 2); ?> &amp; Place Order
</button>

<div class="cancel-link">
<a href="view_cart.php">Cancel</a>
</div>

<p class="info">Powered by Razorpay | Test Mode</p>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>

function openPayment()
{
    var options = {
        key:        "<?php echo RAZORPAY_KEY_ID; ?>",
        amount:     "<?php echo $amount_in_paise; ?>",
        currency:   "<?php echo RAZORPAY_CURRENCY; ?>",
        name:       "CANTEEN FOOD Ordering System",
        description:"Order Payment",
        order_id:   "<?php echo $razorpay_order_id; ?>",
        handler:    function (response) {
            /* Payment success  send to verify page */
            var form = document.createElement("form");
            form.method = "POST";
            form.action = "payment_verify.php";

            var f1 = document.createElement("input");
            f1.type  = "hidden"; f1.name = "razorpay_payment_id";
            f1.value = response.razorpay_payment_id;
            form.appendChild(f1);

            var f2 = document.createElement("input");
            f2.type  = "hidden"; f2.name = "razorpay_order_id";
            f2.value = response.razorpay_order_id;
            form.appendChild(f2);

            var f3 = document.createElement("input");
            f3.type  = "hidden"; f3.name = "razorpay_signature";
            f3.value = response.razorpay_signature;
            form.appendChild(f3);

            document.body.appendChild(form);
            form.submit();
        },
        prefill: {
            name: "<?php echo htmlspecialchars($user_name, ENT_QUOTES); ?>",
            email: "<?php echo htmlspecialchars($user_data['email'] ?? '', ENT_QUOTES); ?>",
            contact: "<?php echo htmlspecialchars($user_data['mobile'] ?? '', ENT_QUOTES); ?>"
        },
        theme: {
            color: "#008000"
        },
        modal: {
            ondismiss: function () {
                alert("Payment cancelled. Your order was not placed.");
            }
        }
    };

    var rzp = new Razorpay(options);
    rzp.open();
}

</script>

</body>
</html>
