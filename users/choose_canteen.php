<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM canteens ORDER BY canteen_id");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Choose Canteen</title>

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

.container{
    width:500px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:green;
}

.hint{
    text-align:center;
    color:#666;
    font-size:14px;
    margin-top:8px;
}

select{
    width:100%;
    padding:12px;
    margin:20px 0;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:16px;
}

input[type=submit]{
    width:100%;
    padding:12px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    font-size:18px;
    cursor:pointer;
}

input[type=submit]:hover{
    background:darkgreen;
}

.cart-link{
    text-align:center;
    margin-top:20px;
}

.cart-link a{
    text-decoration:none;
    color:blue;
    font-weight:bold;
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

<div class="container">

<h2>Choose Your Canteen</h2>

<p class="hint">You can add food from multiple canteens to your cart and pay each canteen separately.</p>

<form action="food_menu.php" method="GET">

<select name="canteen_id" required>

<option value="">Select Canteen</option>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<option value="<?php echo $row['canteen_id']; ?>">
<?php echo htmlspecialchars($row['canteen_name']); ?> (<?php echo htmlspecialchars($row['location']); ?>)
</option>

<?php } ?>

</select>

<input type="submit" value="Continue">

</form>

<div class="cart-link">
<a href="view_cart.php"> Go to My Cart / Orders</a>
</div>

</div>

</body>
</html>
