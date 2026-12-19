<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$admin_canteen = $_SESSION['admin_canteen'];
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sales Report</title>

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
}

.report-box{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 24px rgba(0,0,0,0.12);
    margin-bottom:30px;
}

.report-box h2{
    color:#1e3c72;
    font-size:22px;
    margin-bottom:5px;
}

.report-box .sub{
    color:#777;
    font-size:13px;
    margin-bottom:18px;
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

.total-row td{
    background:#e8f9ef;
    font-weight:bold;
    color:#0b5d3b;
    font-size:15px;
}

.no-data{
    text-align:center;
    color:#999;
    padding:30px;
    font-size:16px;
}

.links{
    text-align:center;
    margin-top:20px;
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
Sales Report - <?php echo htmlspecialchars($admin_canteen); ?>

<div class="logout">
<a href="dashboard.php">Dashboard</a>
</div>

</div>

<div class="container">

<!-- ============ DAILY SALES REPORT ============ -->
<div class="report-box">

<h2>Daily Sales Report</h2>
<p class="sub">Date-wise total sales (Paid orders + completed sales)</p>

<?php
/* Combine: active paid orders from orders + completed sales from sales_history */
$stmt = mysqli_prepare($conn,
    "SELECT sales_date_start, sales_date_string, order_count, day_total
     FROM (
        SELECT DATE(order_date) AS sales_date_start,
               DATE_FORMAT(order_date, '%d-%b-%Y') AS sales_date_string,
               COUNT(*) AS order_count,
               COALESCE(SUM(total_amount),0) AS day_total
        FROM orders
        WHERE canteen_id=? AND payment_status='Paid'
          AND status NOT IN ('Completed','Cancelled')
        GROUP BY DATE(order_date)
        UNION ALL
        SELECT DATE(sale_date) AS sales_date_start,
               DATE_FORMAT(sale_date, '%d-%b-%Y') AS sales_date_string,
               COUNT(*) AS order_count,
               COALESCE(SUM(total_amount),0) AS day_total
        FROM sales_history
        WHERE canteen_id=?
        GROUP BY DATE(sale_date)
     ) x
     GROUP BY sales_date_start
     ORDER BY sales_date_start DESC");
mysqli_stmt_bind_param($stmt, "ss", $admin_canteen, $admin_canteen);
mysqli_stmt_execute($stmt);
$daily_result = mysqli_stmt_get_result($stmt);

$overall_total = 0;
$overall_cnt   = 0;
?>

<?php if(mysqli_num_rows($daily_result) == 0) { ?>

<p class="no-data">No paid sales yet.</p>

<?php } else { ?>

<div class="table-wrap"><table>
<tr>
<th>Date</th>
<th>Orders</th>
<th>Total Sales</th>
</tr>

<?php while($row = mysqli_fetch_assoc($daily_result)) {
    $overall_total += $row['day_total'];
    $overall_cnt   += $row['order_count'];
?>
<tr>
<td><?php echo $row['sales_date_string']; ?></td>
<td><?php echo $row['order_count']; ?></td>
<td>&#8377;<?php echo number_format($row['day_total'], 2); ?></td>
</tr>
<?php } ?>

<tr class="total-row">
<td>Total</td>
<td><?php echo $overall_cnt; ?></td>
<td>&#8377;<?php echo number_format($overall_total, 2); ?></td>
</tr>

</table></div>

<?php } ?>

</div>

<!-- ============ MONTHLY SALES REPORT ============ -->
<div class="report-box">

<h2>Monthly Sales Report</h2>
<p class="sub">Month-wise total sales (Paid orders + completed sales)</p>

<?php
$stmt = mysqli_prepare($conn,
    "SELECT month_key, month_label, order_count, month_total
     FROM (
        SELECT DATE_FORMAT(order_date, '%Y-%m') AS month_key,
               DATE_FORMAT(order_date, '%M %Y') AS month_label,
               COUNT(*) AS order_count,
               COALESCE(SUM(total_amount),0) AS month_total
        FROM orders
        WHERE canteen_id=? AND payment_status='Paid'
          AND status NOT IN ('Completed','Cancelled')
        GROUP BY month_key
        UNION ALL
        SELECT DATE_FORMAT(sale_date, '%Y-%m') AS month_key,
               DATE_FORMAT(sale_date, '%M %Y') AS month_label,
               COUNT(*) AS order_count,
               COALESCE(SUM(total_amount),0) AS month_total
        FROM sales_history
        WHERE canteen_id=?
        GROUP BY month_key
     ) x
     GROUP BY month_key
     ORDER BY month_key DESC");
mysqli_stmt_bind_param($stmt, "ss", $admin_canteen, $admin_canteen);
mysqli_stmt_execute($stmt);
$monthly_result = mysqli_stmt_get_result($stmt);

$monthly_total = 0;
$monthly_cnt   = 0;
?>

<?php if(mysqli_num_rows($monthly_result) == 0) { ?>

<p class="no-data">No paid sales yet.</p>

<?php } else { ?>

<div class="table-wrap"><table>
<tr>
<th>Month</th>
<th>Orders</th>
<th>Total Sales</th>
</tr>

<?php while($row = mysqli_fetch_assoc($monthly_result)) {
    $monthly_total += $row['month_total'];
    $monthly_cnt   += $row['order_count'];
?>
<tr>
<td><?php echo htmlspecialchars($row['month_label']); ?></td>
<td><?php echo $row['order_count']; ?></td>
<td>&#8377;<?php echo number_format($row['month_total'], 2); ?></td>
</tr>
<?php } ?>

<tr class="total-row">
<td>Total</td>
<td><?php echo $monthly_cnt; ?></td>
<td>&#8377;<?php echo number_format($monthly_total, 2); ?></td>
</tr>

</table></div>

<?php } ?>

</div>

<div class="links">
<a href="dashboard.php">Back to Dashboard</a>
<a href="view_orders.php">View Orders</a>
</div>

</div>

</body>
</html>