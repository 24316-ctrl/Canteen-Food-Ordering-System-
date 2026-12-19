<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$admin_canteen = $_SESSION['admin_canteen'];

include("../razorpay_config.php");

/* Orders are kept so users can see their full history,
   including cancelled orders with refund status. */

/* Update Order Status */
if(isset($_POST['update_status']))
{
    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    $allowed = ['Order Received', 'Preparing', 'Ready', 'Completed', 'Cancelled'];

    if(in_array($status, $allowed))
    {
        /* Fetch order details */
        $stmt = mysqli_prepare($conn,
            "SELECT id, payment_status, razorpay_payment_id, total_amount
             FROM orders WHERE order_id=? AND canteen_id=?");
        mysqli_stmt_bind_param($stmt, "ss", $order_id, $admin_canteen);
        mysqli_stmt_execute($stmt);
        $order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if($order)
        {
            /* If cancelling a PAID order -> process refund */
            if($status === 'Cancelled' && $order['payment_status'] === 'Paid'
               && !empty($order['razorpay_payment_id']))
            {
                $refund_amount = round($order['total_amount'] * 100); /* paise */

                $ch = curl_init("https://api.razorpay.com/v1/payments/".$order['razorpay_payment_id']."/refund");
                curl_setopt_array($ch, [
                    CURLOPT_USERPWD        => RAZORPAY_KEY_ID . ":" . RAZORPAY_KEY_SECRET,
                    CURLOPT_HTTPHEADER     => ["Content-Type: application/json"],
                    CURLOPT_POST           => true,
                    CURLOPT_POSTFIELDS     => json_encode([
                        "amount"  => $refund_amount,
                        "notes"   => ["reason" => "Order cancelled by canteen"]
                    ]),
                    CURLOPT_RETURNTRANSFER => true
                ]);
                $response = curl_exec($ch);
                curl_close($ch);
                $refund_data = json_decode($response, true);

                if(isset($refund_data['id']))
                {
                    /* Refund successful */
                    $refund_id = $refund_data['id'];
                    $stmt = mysqli_prepare($conn,
                        "UPDATE orders SET status=?, payment_status='Refunded', refund_id=?
                         WHERE order_id=? AND canteen_id=?");
                    mysqli_stmt_bind_param($stmt, "ssss", $status, $refund_id, $order_id, $admin_canteen);
                    mysqli_stmt_execute($stmt);

                    echo "<script>alert('Order Cancelled. Refund processed successfully!');</script>";
                }
                else
                {
                    /* Refund failed - still cancel order but mark as Refund Failed */
                    $stmt = mysqli_prepare($conn,
                        "UPDATE orders SET status=?, payment_status='Refund Failed'
                         WHERE order_id=? AND canteen_id=?");
                    mysqli_stmt_bind_param($stmt, "sss", $status, $order_id, $admin_canteen);
                    mysqli_stmt_execute($stmt);

                    echo "<script>alert('Order Cancelled but refund failed. Please process manually.');</script>";
                }
            }
            else
            {
                /* Completed: save to sales_history, keep user order history, remove from orders */
                if($status === 'Completed' && $order['payment_status'] === 'Paid')
                {
                    /* Save to sales history */
                    $stmt = mysqli_prepare($conn,
                        "INSERT INTO sales_history (order_id, canteen_id, total_amount, sale_type)
                         VALUES (?, ?, ?, 'Completed')
                         ON DUPLICATE KEY UPDATE total_amount=VALUES(total_amount)");
                    mysqli_stmt_bind_param($stmt, "ssd", $order_id, $admin_canteen, $order['total_amount']);
                    mysqli_stmt_execute($stmt);

                    /* Remove from orders view (user order history kept via a flag? No - mark completed)
                       We keep the row but exclude from admin listing. */
                    $stmt = mysqli_prepare($conn,
                        "UPDATE orders SET status=? WHERE order_id=? AND canteen_id=?");
                    mysqli_stmt_bind_param($stmt, "sss", $status, $order_id, $admin_canteen);
                    mysqli_stmt_execute($stmt);
                }
                else
                {
                    /* Normal status update (not a paid completion) */
                    $stmt = mysqli_prepare($conn,
                        "UPDATE orders SET status=? WHERE order_id=? AND canteen_id=?");
                    mysqli_stmt_bind_param($stmt, "sss", $status, $order_id, $admin_canteen);
                    mysqli_stmt_execute($stmt);
                }

                /* NOTE: order row is kept - user must still see it.
                   Cancelled/Completed are hidden from admin list below. */
            }
        }
    }

    header("Location: view_orders.php");
    exit();
}

/* Fetch orders of this canteen - only ACTIVE ones, hide Completed/Cancelled */
$stmt = mysqli_prepare($conn,
    "SELECT o.*, u.name AS user_name
     FROM orders o
     LEFT JOIN users u ON o.user_id = u.id
     WHERE o.canteen_id=?
       AND o.status NOT IN ('Completed','Cancelled')
     ORDER BY o.order_date DESC");
mysqli_stmt_bind_param($stmt, "s", $admin_canteen);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$order_count = mysqli_num_rows($result);

$statuses = ['Order Received', 'Preparing', 'Ready', 'Completed', 'Cancelled'];
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Orders</title>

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
    width:95%;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:green;
}

table{
    width:100%;
    border-collapse:collapse;
}

table,th,td{
    border:1px solid #ccc;
}

th{
    background:green;
    color:white;
    padding:12px;
}

td{
    text-align:center;
    padding:10px;
}

select{
    padding:8px;
    border-radius:5px;
    border:1px solid #ccc;
}

input[type=submit]{
    background:#1a5fb4;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:5px;
    cursor:pointer;
}

input[type=submit]:hover{
    background:#124a8e;
}

.no-data{
    text-align:center;
    padding:30px;
    color:gray;
    font-size:18px;
}

.back{
    margin-top:20px;
    text-align:center;
}

.back a{
    text-decoration:none;
    color:blue;
    font-weight:bold;
}

</style>


<link rel="stylesheet" href="../responsive.css">




<body>

<div class="header">
CANTEEN FOOD ORDERING SYSTEM
</div>

<div class="container">

<h2>Orders  <?php echo htmlspecialchars($admin_canteen); ?></h2>

<?php if($order_count == 0) { ?>

<p class="no-data">No orders yet for your canteen.</p>

<?php } else { ?>

<div class="table-wrap"><table>

<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Items</th>
<th>Total Amount</th>
<th>Order Status</th>
<th>Payment</th>
<th>Date &amp; Time</th>
<th>Update Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) {
    /* Fetch food items of this order */
    $ist = mysqli_prepare($conn,
        "SELECT food_name, quantity, price, total_price
         FROM order_items WHERE order_id=? ORDER BY id");
    mysqli_stmt_bind_param($ist, "s", $row['order_id']);
    mysqli_stmt_execute($ist);
    $items_res = mysqli_stmt_get_result($ist);
?>

<tr>

<td><?php echo htmlspecialchars($row['order_id']); ?></td>

<td><?php echo htmlspecialchars($row['user_name'] ?? 'Unknown'); ?></td>

<td>
<?php
$item_rows = 0;
while($it = mysqli_fetch_assoc($items_res)) {
    $item_rows++;
    echo '<div style="padding:3px 0; border-bottom:1px dashed #ddd; font-size:13px;">';
    echo htmlspecialchars($it['food_name']);
    echo ' <b>&#215;'.$it['quantity'].'</b>';
    echo ' <span style="color:#666;">&#8377;'.number_format($it['total_price'],2).'</span>';
    echo '</div>';
}
if($item_rows == 0) { echo '<span style="color:#999;">-</span>'; }
?>
</td>

<td>&#8377;<?php echo number_format($row['total_amount'], 2); ?></td>

<td><?php echo htmlspecialchars($row['status']); ?></td>

<td style="color:<?php
    if($row['payment_status']=='Paid') echo '#008000';
    elseif($row['payment_status']=='Refunded') echo '#1a5fb4';
    elseif($row['payment_status']=='Refund Failed') echo '#cc6600';
    else echo '#cc0000';
?>; font-weight:bold;">
<?php echo htmlspecialchars($row['payment_status']); ?>
<?php if(!empty($row['refund_id'])) { ?>
<br><small style="color:gray;font-weight:normal;"><?php echo htmlspecialchars($row['refund_id']); ?></small>
<?php } ?>
</td>

<td><?php echo $row['order_date']; ?></td>

<td>
<form method="POST">
<input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
<select name="status">

<?php foreach($statuses as $s) { ?>
<option value="<?php echo $s; ?>" <?php if($row['status']==$s) echo "selected"; ?>>
<?php echo $s; ?>
</option>
<?php } ?>

</select>
<input type="submit" name="update_status" value="Update">
</form>
</td>

</tr>

<?php } ?>

</table></div>

<?php } ?>

<div class="back">
<a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>

</body>
</html>
