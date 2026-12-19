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

/* Remove Item */
if(isset($_GET['remove']))
{
    $id = (int)$_GET['remove'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM cart WHERE id=? AND user_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
    mysqli_stmt_execute($stmt);

    header("Location: view_cart.php");
    exit();
}

/* Get Cart Items for display (with canteen name) */
$stmt = mysqli_prepare($conn,
    "SELECT cart.id, cart.quantity, cart.total_price, cart.canteen_id,
            food_menu.food_name, food_menu.price,
            canteens.canteen_name
     FROM cart
     JOIN food_menu ON cart.food_id = food_menu.id
     JOIN canteens ON cart.canteen_id = canteens.canteen_id
     WHERE cart.user_id=?
     ORDER BY cart.canteen_id, food_menu.food_name");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

/* Group cart items by canteen */
$groups = array();
$grand  = 0;
$items_count = 0;

while($row = mysqli_fetch_assoc($result))
{
    $cid = $row['canteen_id'];
    if(!isset($groups[$cid]))
    {
        $groups[$cid] = array(
            'canteen_name' => $row['canteen_name'],
            'items'        => array(),
            'subtotal'     => 0
        );
    }
    $groups[$cid]['items'][]    = $row;
    $groups[$cid]['subtotal']  += $row['total_price'];
    $grand += $row['total_price'];
    $items_count++;
}

$total_canteens = count($groups);
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Cart</title>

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
    width:80%;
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

.btn{
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}

.remove{
    background:red;
    color:white;
}

.order{
    background:green;
    color:white;
    border:none;
    padding:12px 30px;
    cursor:pointer;
    border-radius:5px;
    font-size:18px;
    text-decoration:none;
    display:inline-block;
}

.total{
    width:80%;
    margin:20px auto;
    text-align:right;
    font-size:20px;
    font-weight:bold;
}

.links{
    text-align:center;
    margin-top:20px;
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

.no-data{
    text-align:center;
    color:gray;
    font-size:18px;
    margin-top:40px;
}

.canteen-section{
    max-width:900px;
    margin:25px auto;
    background:white;
    border-radius:16px;
    padding:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.12);
}

.canteen-section table{
    width:100%;
    margin:auto;
    border-collapse:collapse;
}

.canteen-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:linear-gradient(135deg,#11998e,#38ef7d);
    color:white;
    padding:14px 18px;
    border-radius:12px;
    margin-bottom:12px;
    flex-wrap:wrap;
    gap:8px;
}

.canteen-name-label{
    font-size:20px;
    font-weight:bold;
    letter-spacing:0.5px;
}

.canteen-total{
    font-size:16px;
    font-weight:bold;
    background:rgba(255,255,255,0.22);
    padding:6px 14px;
    border-radius:20px;
}

.grand-total-box{
    max-width:900px;
    margin:20px auto;
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    padding:16px 20px;
    border-radius:14px;
    text-align:center;
}

.grand-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:18px;
    font-weight:bold;
    flex-wrap:wrap;
    gap:8px;
}

.grand-note{
    font-size:13px;
    color:#c9d6ea;
    margin-top:6px;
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

<h2>My Cart  <?php echo htmlspecialchars($user_name); ?></h2>

<?php if($items_count == 0) { ?>

<p class="no-data">Your cart is empty.</p>

<div class="links">
<a href="choose_canteen.php"> Choose Canteen</a>
</div>

<?php } else { ?>

<?php
$count = 0;
foreach($groups as $cid => $g)
{
    $count++;
?>

<div class="canteen-section">

<div class="canteen-head">
<span class="canteen-name-label"><?php echo htmlspecialchars($g['canteen_name']); ?></span>
<span class="canteen-total">Subtotal:
&#8377;<?php echo number_format($g['subtotal'], 2); ?></span>
</div>

<div class="table-wrap"><table>

<tr>
<th>Food Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php foreach($g['items'] as $row) { ?>

<tr>

<td><?php echo htmlspecialchars($row['food_name']); ?></td>

<td>&#8377;<?php echo number_format($row['price'], 2); ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>&#8377;<?php echo number_format($row['total_price'], 2); ?></td>

<td>
<a class="btn remove"
href="view_cart.php?remove=<?php echo $row['id']; ?>"
onclick="return confirm('Remove this item from cart?')">
Remove
</a>
</td>

</tr>

<?php } ?>

<tr>
<td colspan="3"><b><?php echo htmlspecialchars($g['canteen_name']); ?> Total</b></td>
<td colspan="2"><b>&#8377;<?php echo number_format($g['subtotal'], 2); ?></b></td>
</tr>

</table></div>

<center>
<a class="order" href="checkout.php?canteen_id=<?php echo urlencode($cid); ?>">
Pay &#8377;<?php echo number_format($g['subtotal'], 2); ?> &amp; Place Order
</a>
</center>

</div>

<?php } ?>

<?php if($total_canteens > 1) { ?>

<div class="grand-total-box">
<div class="grand-row">
<span> <?php echo $total_canteens; ?> Canteens &middot; <?php echo $items_count; ?> Items</span>
<span>Grand Total: &#8377;<?php echo number_format($grand, 2); ?></span>
</div>
<p class="grand-note">Pay each canteen separately using its own button above.</p>
</div>

<?php } ?>

<div class="links">
<a href="choose_canteen.php"> Choose Canteen</a>
<a href="my_orders.php"> My Orders</a>
</div>

<?php } ?>

</body>

</html>
