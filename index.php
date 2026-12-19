<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CANTEEN FOOD Ordering System</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI', Arial, sans-serif;
    background:linear-gradient(135deg, #11998e 0%, #38ef7d 50%, #2ecc71 100%);
    min-height:100vh;
    position:relative;
    overflow-x:hidden;
}

/* Subtle food pattern overlay using CSS shapes */
body::before{
    content:'';
    position:fixed;
    top:0;left:0;right:0;bottom:0;
    background-image:
        radial-gradient(circle at 20% 30%, rgba(255,255,255,0.15) 0, rgba(255,255,255,0.15) 12px, transparent 12px),
        radial-gradient(circle at 80% 70%, rgba(255,255,255,0.12) 0, rgba(255,255,255,0.12) 15px, transparent 15px),
        radial-gradient(circle at 50% 90%, rgba(255,255,255,0.1) 0, rgba(255,255,255,0.1) 10px, transparent 10px);
    pointer-events:none;
    z-index:0;
}

.welcome-card{
    position:relative;
    z-index:1;
    max-width:600px;
    margin:8vh auto;
    background:rgba(255,255,255,0.95);
    border-radius:20px;
    padding:50px 40px;
    text-align:center;
    box-shadow:0 20px 60px rgba(0,0,0,0.3);
    backdrop-filter:blur(5px);
}

.logo-icon{
    width:90px;
    height:90px;
    margin:0 auto 20px;
    background:linear-gradient(135deg,#ff9800,#ff5722);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:44px;
    font-weight:bold;
    color:white;
    box-shadow:0 8px 20px rgba(255,87,34,0.4);
}

h1{
    font-size:30px;
    color:#1e8449;
    margin-bottom:8px;
}

.tagline{
    color:#666;
    margin-bottom:30px;
    font-size:16px;
}

.btn{
    display:block;
    width:100%;
    padding:16px;
    margin:14px 0;
    font-size:18px;
    color:white;
    text-decoration:none;
    border-radius:12px;
    transition:transform 0.2s, box-shadow 0.2s;
    font-weight:600;
}

.btn:hover{
    transform:translateY(-2px);
}

.user-btn{
    background:linear-gradient(135deg,#43e97b,#38f9d7);
    color:#0b3d2e;
    box-shadow:0 6px 18px rgba(67,233,123,0.4);
}

.admin-btn{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    box-shadow:0 6px 18px rgba(30,60,114,0.4);
}

.divider{
    margin:20px 0;
    display:flex;
    align-items:center;
    color:#aaa;
    font-size:14px;
}

.divider::before,.divider::after{
    content:'';
    flex:1;
    height:1px;
    background:#ddd;
    margin:0 10px;
}

.footer-note{
    margin-top:25px;
    color:#999;
    font-size:13px;
}

@media (max-width:600px){
    .welcome-card{
        margin:4vh auto;
        padding:35px 25px;
        width:92%;
    }
    h1{ font-size:24px; }
}

</style>


<link rel="stylesheet" href="responsive.css">



<body>

<div class="welcome-card">

<div class="logo-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="42" height="42">
<path d="M7 3v18"/><path d="M7 3c-2 1-3 3-3 5s1 4 3 5"/><path d="M7 13v8"/>
<path d="M17 3c1.5 1.5 2 4 2 7v11"/><path d="M17 10h-2c0-3.5.5-6 2-7"/>
</svg>
</div>

<h1>CANTEEN FOOD ORDERING SYSTEM</h1>

<p class="tagline">Fresh Food, Fast Delivery, Easy Payment</p>

<a class="btn user-btn" href="users/login.php">User Login</a>

<a class="btn admin-btn" href="admin/login.php">Admin Login</a>

<div class="divider">Smart Canteen Solution</div>

<p class="footer-note">Powered by Razorpay | Secure Online Payment</p>

</div>

</body>

</html>
