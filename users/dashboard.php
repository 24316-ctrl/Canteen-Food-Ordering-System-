<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>

<style>

*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI', Arial, sans-serif;
    background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);
    min-height:100vh;
}

.header{
    background:linear-gradient(135deg,#11998e 0%,#38ef7d 100%);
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
    background:rgba(255,255,255,0.25);
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:8px;
    font-size:15px;
    font-weight:600;
    transition:background 0.2s;
}

.logout a:hover{
    background:rgba(255,255,255,0.4);
}

.welcome{
    text-align:center;
    margin-top:40px;
}

.welcome h1{
    color:#1e8449;
    font-size:32px;
}

.welcome p{
    color:#555;
    margin-top:8px;
}

.menu-title{
    text-align:center;
    margin-top:35px;
    color:#333;
    font-size:22px;
}

.menu{
    width:90%;
    margin:25px auto;
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
}

.card{
    width:250px;
    background:white;
    margin:15px;
    padding:30px 20px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 8px 25px rgba(0,0,0,0.12);
    transition:transform 0.3s, box-shadow 0.3s;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 35px rgba(0,0,0,0.2);
}

.card-icon{
    width:64px;
    height:64px;
    margin:0 auto 15px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    color:white;
}

.icon-order{ background:linear-gradient(135deg,#ff9800,#ff5722); }
.icon-cart{ background:linear-gradient(135deg,#43e97b,#11998e); }
.icon-orders{ background:linear-gradient(135deg,#1e3c72,#2a5298); }

.card h3{
    color:#1e8449;
    font-size:20px;
    margin-bottom:8px;
}

.card p{
    font-size:15px;
    color:#666;
    margin-bottom:18px;
}

.card a{
    text-decoration:none;
}

button{
    background:linear-gradient(135deg,#43e97b,#11998e);
    color:white;
    border:none;
    padding:11px 24px;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
    font-weight:600;
    transition:transform 0.2s, box-shadow 0.2s;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(0,0,0,0.2);
}

.blue-btn{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
}

@media (max-width:600px){
    .header{ font-size:20px; }
    .logout{ position:static; text-align:center; margin-top:12px; }
    .welcome h1{ font-size:26px; }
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

<div class="welcome">

<h1>Welcome <?php echo htmlspecialchars($name); ?></h1>

<p>Select your favourite food and place your order.</p>

</div>

<h2 class="menu-title">Quick Menu</h2>

<div class="menu">

<div class="card">
<div class="card-icon icon-order">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28">
<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
</svg>
</div>
<h3>Order Food</h3>
<p>Choose a canteen and order tasty food</p>
<a href="choose_canteen.php"><button>Start Ordering</button></a>
</div>

<div class="card">
<div class="card-icon icon-cart">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28">
<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
</svg>
</div>
<h3>My Cart</h3>
<p>View the items in your cart</p>
<a href="view_cart.php"><button>Open Cart</button></a>
</div>

<div class="card">
<div class="card-icon icon-orders">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28">
<path d="M22 7 13.5 3 2.5 7"/><path d="M22 7v10l-8.5 4L5 17.5V7"/><path d="M22 7l-8.5 4L5 7"/><path d="M13.5 11v10"/>
</svg>
</div>
<h3>My Orders</h3>
<p>Track your order and payment status</p>
<a href="my_orders.php"><button class="blue-btn">View Orders</button></a>
</div>

</div>

</body>
</html>
