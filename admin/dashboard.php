<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$admin_canteen = $_SESSION['admin_canteen'];

$stmt = mysqli_prepare($conn, "SELECT canteen_name, location FROM canteens WHERE canteen_id=?");
mysqli_stmt_bind_param($stmt, "s", $admin_canteen);
mysqli_stmt_execute($stmt);
$canteen = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>

*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI', Arial, sans-serif;
    background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);
    min-height:100vh;
}

.header{
    background:linear-gradient(135deg,#1e3c72 0%,#2a5298 100%);
    color:white;
    padding:20px;
    text-align:center;
    font-size:28px;
    font-weight:bold;
    position:relative;
    box-shadow:0 4px 20px rgba(0,0,0,0.2);
}

.logout{
    position:absolute;
    right:20px;
    top:20px;
}

.logout a{
    color:white;
    background:rgba(255,255,255,0.25);
    padding:10px 18px;
    text-decoration:none;
    border-radius:8px;
    font-weight:600;
    transition:background 0.2s;
}

.logout a:hover{
    background:rgba(255,255,255,0.4);
}

.canteen-info{
    text-align:center;
    margin-top:35px;
}

.canteen-info h1{
    color:#1e3c72;
    font-size:30px;
}

.canteen-info h2{
    color:#11998e;
    margin-top:10px;
}

.canteen-info p{
    color:#555;
    margin-top:5px;
}

.cards{
    width:90%;
    margin:40px auto;
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
}

.card{
    width:250px;
    background:white;
    margin:20px;
    padding:30px 25px;
    text-align:center;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,0.12);
    transition:transform 0.3s, box-shadow 0.3s;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 35px rgba(0,0,0,0.2);
}

.card h3{
    color:#1e3c72;
    font-size:20px;
    margin-bottom:18px;
}

.card a{
    display:inline-block;
    margin-top:5px;
    background:linear-gradient(135deg,#43e97b,#11998e);
    color:white;
    text-decoration:none;
    padding:11px 28px;
    border-radius:8px;
    font-weight:600;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    transition:transform 0.2s;
}

.card a:hover{
    transform:translateY(-2px);
}

.orders-btn{
    background:linear-gradient(135deg,#1e3c72,#2a5298) !important;
}

.sales-btn{
    background:linear-gradient(135deg,#f7971e,#ffd200) !important;
    color:#333 !important;
}

.canteen-btn{
    background:linear-gradient(135deg,#e91e63,#f44336) !important;
}

@media (max-width:600px){
    .header{ font-size:20px; }
    .logout{ position:static; text-align:center; margin-top:12px; }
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

<div class="canteen-info">

<h1>Welcome <?php echo htmlspecialchars($_SESSION['admin_user']); ?></h1>

<h2><?php echo htmlspecialchars($canteen['canteen_name']); ?> (<?php echo $admin_canteen; ?>)</h2>

<p>Location: <?php echo htmlspecialchars($canteen['location']); ?></p>

<p>You can manage only your canteen's food menu and orders.</p>

</div>

<div class="cards">

<div class="card">
<h3>Add Food Menu</h3>
<a href="add_food.php">Open</a>
</div>

<div class="card">
<h3>View Food Menu</h3>
<a href="view_food.php">Open</a>
</div>

<div class="card">
<h3>View Orders</h3>
<a class="orders-btn" href="view_orders.php">Open</a>
</div>

<div class="card">
<h3>Sales Report</h3>
<a class="sales-btn" href="view_sales.php">Open</a>
</div>

</div>

</body>
</html>
