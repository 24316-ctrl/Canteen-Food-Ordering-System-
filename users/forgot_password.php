<?php
session_start();
include("../db.php");

/* Step 2 : Reset password */
if(isset($_POST['reset']))
{
    $email = trim($_POST['email']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn, "UPDATE users SET password=? WHERE email=?");
    mysqli_stmt_bind_param($stmt, "ss", $new_password, $email);

    if(mysqli_stmt_execute($stmt))
    {
        echo "<script>
                alert('Password Reset Successful! Please Login.');
                window.location='login.php';
              </script>";
        exit();
    }
}

/* Step 1 : Verify email + register number */
$verified_email = "";

if(isset($_POST['verify']))
{
    $email = trim($_POST['email']);
    $reg   = trim($_POST['reg']);

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email=? AND reg_no=?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $reg);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0)
    {
        $verified_email = $email;
    }
    else
    {
        echo "<script>alert('Email and Register Number do not match!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>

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
    width:400px;
    background:white;
    margin:60px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 15px gray;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
    font-size:16px;
}

input[type=submit]{
    background:green;
    color:white;
    border:none;
    cursor:pointer;
    font-size:18px;
}

input[type=submit]:hover{
    background:darkgreen;
}

.note{
    text-align:center;
    color:gray;
    font-size:14px;
}

.back{
    text-align:center;
    margin-top:15px;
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

<?php if($verified_email == "") { ?>

<h2>Forgot Password</h2>

<p class="note">Verify your identity to reset your password</p>

<form method="POST">

<input type="email" name="email" placeholder="Enter Registered Email" required>

<input type="text" name="reg" placeholder="Enter Register Number / Employee ID" required>

<input type="submit" name="verify" value="Verify">

</form>

<?php } else { ?>

<h2>Set New Password</h2>

<p class="note">Identity verified for: <b><?php echo htmlspecialchars($verified_email); ?></b></p>

<form method="POST">

<input type="hidden" name="email" value="<?php echo htmlspecialchars($verified_email); ?>">

<input type="password" name="new_password" minlength="5"
placeholder="Enter New Password (min 5 characters)" required>

<input type="submit" name="reset" value="Reset Password">

</form>

<?php } ?>

<div class="back">
<a href="login.php"> Back to Login</a>
</div>

</div>

</body>
</html>
