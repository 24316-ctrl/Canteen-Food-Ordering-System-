<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$admin_canteen = $_SESSION['admin_canteen'];

$msg = '';

if(isset($_POST['add_canteen']))
{
    $canteen_name = trim($_POST['canteen_name']);
    $location     = trim($_POST['location']);
    $username     = trim($_POST['username']);
    $password     = $_POST['password'];

    if($canteen_name === '' || $location === '' || $username === '' || $password === '')
    {
        $msg = '<div class="alert error">All fields are required!</div>';
    }
    else
    {
        /* Generate next canteen_id (C003, C004, ...) */
        $res = $conn->query("SELECT MAX(CAST(SUBSTRING(canteen_id,2) AS UNSIGNED)) AS mx FROM canteens");
        $mx  = (int)$res->fetch_assoc()['mx'];
        $new_id = 'C' . str_pad($mx + 1, 3, '0', STR_PAD_LEFT);

        /* Check username not taken */
        $stmt = mysqli_prepare($conn, "SELECT id FROM admins WHERE username=?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) > 0)
        {
            $msg = '<div class="alert error">Admin username already exists! Choose another.</div>';
        }
        else
        {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn,
                "INSERT INTO canteens (canteen_id, canteen_name, location)
                 VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $new_id, $canteen_name, $location);

            if(mysqli_stmt_execute($stmt))
            {
                $stmt = mysqli_prepare($conn,
                    "INSERT INTO admins (username, password, canteen_id)
                     VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $new_id);
                mysqli_stmt_execute($stmt);

                $msg = '<div class="alert success">Canteen "<b>'.htmlspecialchars($canteen_name).'</b>" added successfully! ID: <b>'.$new_id.'</b> | Login: <b>'.htmlspecialchars($username).'</b></div>';
            }
            else
            {
                $msg = '<div class="alert error">Failed to add canteen. Try again.</div>';
            }
        }
    }
}

/* Fetch all canteens */
$all_canteens = $conn->query(
    "SELECT c.canteen_id, c.canteen_name, c.location,
            a.username
     FROM canteens c
     LEFT JOIN admins a ON a.canteen_id = c.canteen_id
     ORDER BY c.canteen_id");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Canteens</title>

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

.container{
    width:92%;
    margin:30px auto 50px;
    max-width:950px;
}

.panel{
    background:white;
    padding:28px;
    border-radius:14px;
    box-shadow:0 6px 24px rgba(0,0,0,0.12);
    margin-bottom:30px;
}

.panel h2{
    color:#1e3c72;
    font-size:22px;
    margin-bottom:6px;
}

.panel .sub{
    color:#777;
    font-size:13px;
    margin-bottom:20px;
}

.alert{
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:18px;
    font-size:14px;
}

.alert.success{
    background:#d4edda;
    color:#155724;
}

.alert.error{
    background:#f8d7da;
    color:#721c24;
}

label{
    display:block;
    font-size:14px;
    color:#333;
    font-weight:600;
    margin:10px 0 4px;
}

input[type=text], input[type=password]{
    width:100%;
    padding:12px 14px;
    border:1.5px solid #ddd;
    border-radius:8px;
    font-size:15px;
    box-sizing:border-box;
    transition:border 0.2s;
}

input[type=text]:focus, input[type=password]:focus{
    outline:none;
    border-color:#11998e;
}

input[type=submit]{
    width:100%;
    margin-top:20px;
    background:linear-gradient(135deg,#43e97b,#11998e);
    color:white;
    border:none;
    padding:14px;
    font-size:17px;
    font-weight:700;
    border-radius:8px;
    cursor:pointer;
    box-shadow:0 6px 18px rgba(67,233,123,0.4);
    transition:transform 0.2s;
}

input[type=submit]:hover{
    transform:translateY(-2px);
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

th{
    background:linear-gradient(135deg,#11998e,#38ef7d);
    color:white;
    padding:12px 10px;
    text-align:left;
    font-size:15px;
}

td{
    padding:11px 10px;
    border-bottom:1px solid #eee;
    font-size:14px;
    color:#333;
}

tr:hover td{
    background:#f0fff4;
}

.no-data{
    text-align:center;
    color:#999;
    padding:20px;
    font-size:16px;
}

.links{
    text-align:center;
    margin-top:15px;
}

.links a{
    display:inline-block;
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    text-decoration:none;
    padding:12px 30px;
    border-radius:8px;
    font-weight:600;
    margin:5px;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    transition:transform 0.2s;
}

.links a:hover{
    transform:translateY(-2px);
}

@media (max-width:600px){
    .header{ font-size:20px; }
    .logout{ position:static; text-align:center; margin-top:12px; }
    .table-wrap{ overflow-x:auto; }
}

</style>

<link rel="stylesheet" href="../responsive.css">

</head>
<body>

<div class="header">
Manage Canteens

<div class="logout">
<a href="dashboard.php">Dashboard</a>
</div>

</div>

<div class="container">

<!-- ADD NEW CANTEEN -->
<div class="panel">

<h2>Add New Canteen</h2>
<p class="sub">Fill the form - canteen + admin login will be created automatically</p>

<?php echo $msg; ?>

<form method="POST">

<label>Canteen Name</label>
<input type="text" name="canteen_name" placeholder="e.g. Saraswathi Canteen" required>

<label>Location</label>
<input type="text" name="location" placeholder="e.g. Second Floor" required>

<label>Admin Username</label>
<input type="text" name="username" placeholder="e.g. canteen3" required>

<label>Admin Password</label>
<input type="password" name="password" placeholder="Choose a password" required>

<input type="submit" name="add_canteen" value="Add Canteen">

</form>

</div>

<!-- ALL CANTEENS -->
<div class="panel">

<h2>All Canteens</h2>
<p class="sub">Canteens with their admin login accounts</p>

<?php if(mysqli_num_rows($all_canteens) == 0) { ?>

<p class="no-data">No canteens found.</p>

<?php } else { ?>

<div class="table-wrap"><table>
<tr>
<th>ID</th>
<th>Canteen Name</th>
<th>Location</th>
<th>Admin Login</th>
</tr>

<?php while($c = mysqli_fetch_assoc($all_canteens)) { ?>
<tr>
<td><?php echo htmlspecialchars($c['canteen_id']); ?></td>
<td><?php echo htmlspecialchars($c['canteen_name']); ?></td>
<td><?php echo htmlspecialchars($c['location']); ?></td>
<td><?php echo $c['username'] ? htmlspecialchars($c['username']) : '-'; ?></td>
</tr>
<?php } ?>

</table></div>

<?php } ?>

</div>

<div class="links">
<a href="dashboard.php">Back to Dashboard</a>
</div>

</div>

</body>
</html>