<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$stmt = mysqli_prepare($conn,
    "SELECT o.*, c.canteen_name
     FROM orders o
     LEFT JOIN canteens c ON o.canteen_id = c.canteen_id
     WHERE o.user_id=?
     ORDER BY o.order_date DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Orders</title>

<style>

body{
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
    position:relative;
}

.logout{
    position:absolute;
    right:20px;
    top:20px;
}

.logout a{
    background:red;
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:5px;
    font-size:16px;
}

h2{
    text-align:center;
    color:green;
}

table{
    width:90%;
    margin:auto;
    border-collapse:collapse;
    background:white;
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

.no-data{
    text-align:center;
    color:gray;
    font-size:18px;
    margin-top:40px;
}

.links{
    text-align:center;
    margin-top:25px;
}

.links a{
    display:inline-block;
    margin:10px;
    background:#1a5fb4;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
}

</style>


<link rel="stylesheet" href="../responsive.css">




<body>

<div class="header">
CANTEEN FOOD ORDERING SYSTEM

<div class="logout">
<a href="logout.php">Logout</a>
</div>

</div>

<h2>My Orders  <?php echo htmlspecialchars($user_name); ?></h2>

<?php if(mysqli_num_rows($result) == 0) { ?>

<p class="no-data">You have not placed any orders yet.</p>

<?php } else { ?>

<div class="table-wrap"><table>

<tr>
<th>Order ID</th>
<th>Canteen</th>
<th>Items</th>
<th>Total Amount</th>
<th>Order Status</th>
<th>Payment</th>
<th>Date &amp; Time</th>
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

<td><?php echo htmlspecialchars($row['canteen_name'] ?? $row['canteen_id']); ?></td>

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
<?php if($row['payment_status']=='Refunded' && !empty($row['refund_id'])) { ?>
<br><small style="color:#999;font-weight:normal;">
Refund: &#8377;<?php echo number_format($row['total_amount'], 2); ?> refunded
</small>
<?php } ?>
<?php if($row['payment_status']=='Refund Failed') { ?>
<br><small style="color:#cc6600;font-weight:normal;">
Contact canteen for manual refund
</small>
<?php } ?>
</td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php } ?>

</table></div>

<?php } ?>

<div class="links">
<a href="dashboard.php"> Dashboard</a>
<a href="choose_canteen.php"> Order Food</a>
</div>

</body>

</html>
