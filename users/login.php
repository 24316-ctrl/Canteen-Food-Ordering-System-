<?php
session_start();
include("../db.php");

if(isset($_SESSION['user_id']))
{
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($row = mysqli_fetch_assoc($result))
    {
        if(password_verify($password, $row['password']))
        {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['user_name'] = $row['name'];

            echo "<script>
                    alert('Login Successful!');
                    window.location='dashboard.php';
                  </script>";
            exit();
        }
        else
        {
            echo "<script>alert('Wrong Password!');</script>";
        }
    }
    else
    {
        echo "<script>alert('User Not Found! Please Register First.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Login</title>

<style>

*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI', Arial, sans-serif;
    min-height:100vh;
    background:linear-gradient(135deg,#11998e 0%,#38ef7d 50%,#2ecc71 100%);
    position:relative;
}

body::before{
    content:'';
    position:fixed;
    top:0;left:0;right:0;bottom:0;
    background-image:
        radial-gradient(circle at 20% 30%, rgba(255,255,255,0.15) 0, rgba(255,255,255,0.15) 12px, transparent 12px),
        radial-gradient(circle at 80% 70%, rgba(255,255,255,0.12) 0, rgba(255,255,255,0.12) 15px, transparent 15px);
    pointer-events:none;
}

.card{
    position:relative;
    max-width:420px;
    margin:8vh auto;
    background:rgba(255,255,255,0.97);
    border-radius:20px;
    padding:40px 35px;
    box-shadow:0 20px 60px rgba(0,0,0,0.3);
    backdrop-filter:blur(5px);
}

.logo-row{
    text-align:center;
    margin-bottom:20px;
}

.logo-badge{
    width:70px;
    height:70px;
    margin:0 auto 12px;
    background:linear-gradient(135deg,#ff9800,#ff5722);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-weight:bold;
    font-size:32px;
    box-shadow:0 8px 20px rgba(255,87,34,0.4);
}

h2{
    text-align:center;
    color:#1e8449;
    font-size:24px;
    margin-bottom:4px;
}

.subtitle{
    text-align:center;
    color:#888;
    font-size:14px;
    margin-bottom:25px;
}

label{
    font-size:13px;
    color:#555;
    font-weight:600;
    display:block;
    margin:12px 0 4px;
}

input{
    width:100%;
    padding:13px 15px;
    margin:4px 0;
    border:1.5px solid #e0e0e0;
    border-radius:10px;
    box-sizing:border-box;
    font-size:16px;
    transition:border 0.2s;
    background:#fafafa;
}

input:focus{
    outline:none;
    border-color:#2ecc71;
    background:white;
}

input[type=submit]{
    background:linear-gradient(135deg,#43e97b,#38f9d7);
    color:#0b3d2e;
    border:none;
    cursor:pointer;
    font-size:18px;
    font-weight:700;
    margin-top:20px;
    padding:14px;
    border-radius:10px;
    box-shadow:0 6px 18px rgba(67,233,123,0.4);
    transition:transform 0.2s;
}

input[type=submit]:hover{
    transform:translateY(-2px);
}

.register,.forgot{
    text-align:center;
    margin-top:15px;
    font-size:14px;
    color:#666;
}

.register a,.forgot a{
    text-decoration:none;
    color:#11998e;
    font-weight:600;
}

.register a:hover,.forgot a:hover{
    color:#ff5722;
}

@media (max-width:480px){
    .card{ margin:3vh auto; padding:30px 22px; width:92%; }
}

</style>


<link rel="stylesheet" href="../responsive.css">



<body>

<div class="card">

<div class="logo-row">
<div class="logo-badge">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="30" height="30">
<path d="M7 3v18"/><path d="M7 3c-2 1-3 3-3 5s1 4 3 5"/><path d="M7 13v8"/>
<path d="M17 3c1.5 1.5 2 4 2 7v11"/><path d="M17 10h-2c0-3.5.5-6 2-7"/>
</svg>
</div>
<h2>User Login</h2>
<p class="subtitle">Fresh food waits for you!</p>
</div>

<form method="POST">

<label>Email</label>
<input type="email" name="email" placeholder="Enter Your Email" required>

<label>Password</label>
<input type="password" name="password" placeholder="Enter Your Password" required>

<input type="submit" name="login" value="Login">

</form>

<div class="forgot">
<a href="forgot_password.php">Forgot Password?</a>
</div>

<div class="register">
Don't have an account?
<a href="register.php">Register Here</a>
</div>

</div>

</body>
</html>
