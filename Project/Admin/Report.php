<?php
include("../Assets/Connection/Connection.php");
session_start();

// --- Overall Statistics ---
$total_users = $Con->query("SELECT count(*) as count FROM tbl_user")->fetch_assoc()['count'];
$total_shops = $Con->query("SELECT count(*) as count FROM tbl_shop WHERE shop_status=1")->fetch_assoc()['count'];
$total_delivery_boys = $Con->query("SELECT count(*) as count FROM tbl_deliveryboy WHERE deliveryboy_status=1")->fetch_assoc()['count'];
$total_products = $Con->query("SELECT count(*) as count FROM tbl_product")->fetch_assoc()['count'];
$total_bookings = $Con->query("SELECT count(*) as count FROM tbl_booking WHERE booking_status > 1")->fetch_assoc()['count'];
$total_sales = $Con->query("SELECT SUM(booking_amount) as total FROM tbl_booking WHERE booking_status > 1")->fetch_assoc()['total'];

// --- Chart Data ---
$salesData = array();
$registrationData = array();
$categoryData = array();

$selSales = "SELECT booking_date, SUM(booking_amount) as daily_total FROM tbl_booking WHERE booking_status > 1";

// Updated Registration Query - Counts totals instead of grouping by date
$selReg = "SELECT 'Shops' as type, COUNT(shop_id) as count FROM tbl_shop
           UNION ALL
           SELECT 'Users' as type, COUNT(user_id) as count FROM tbl_user
           UNION ALL
           SELECT 'Delivery Boys' as type, COUNT(deliveryboy_id) as count FROM tbl_deliveryboy";

$selCat = "SELECT c.category_name, COUNT(p.product_id) as count FROM tbl_product p 
           INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
           INNER JOIN tbl_category c ON s.category_id = c.category_id
           GROUP BY c.category_id";

if (isset($_POST['btn_filter'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];

    if (!empty($from_date) && !empty($to_date)) {
        $date_filter = " AND booking_date BETWEEN '" . $from_date . "' AND '" . $to_date . "'";
        $selSales .= $date_filter;
    }
}

$selSales .= " GROUP BY booking_date ORDER BY booking_date ASC";

$salesResult = $Con->query($selSales);
while($data = $salesResult->fetch_assoc()) {
    $salesData[$data['booking_date']] = $data['daily_total'];
}

$regResult = $Con->query($selReg);
while($data = $regResult->fetch_assoc()) {
    $registrationData[$data['type']] = $data['count'];
}

$catResult = $Con->query($selCat);
while($data = $catResult->fetch_assoc()) {
    $categoryData[$data['category_name']] = $data['count'];
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h3>Admin Dashboard</h3>

<table border="1" cellpadding="10" width="100%">
    <tr align="center">
        <td><strong>Total Users</strong><br><?php echo $total_users; ?></td>
        <td><strong>Active Shops</strong><br><?php echo $total_shops; ?></td>
        <td><strong>Active Delivery Boys</strong><br><?php echo $total_delivery_boys; ?></td>
        <td><strong>Listed Products</strong><br><?php echo $total_products; ?></td>
        <td><strong>Completed Bookings</strong><br><?php echo $total_bookings; ?></td>
        <td><strong>Total Sales</strong><br>₹ <?php echo number_format($total_sales, 2); ?></td>
    </tr>
</table>
<br>
<hr>

<h4>Sales Overview</h4>
<form method="post" action="">
    <table border="1" cellpadding="5">
        <tr>
            <td>From:</td>
            <td><input type="date" name="from_date" value="<?php echo isset($_POST['from_date']) ? $_POST['from_date'] : '' ?>"></td>
            <td>To:</td>
            <td><input type="date" name="to_date" value="<?php echo isset($_POST['to_date']) ? $_POST['to_date'] : '' ?>"></td>
            <td><input type="submit" name="btn_filter" value="Filter"></td>
        </tr>
    </table>
</form>
<canvas id="salesChart" width="400" height="100"></canvas>
<hr>

<table border="0" width="100%">
    <tr>
        <td width="50%" valign="top">
            <h4>User Registrations</h4>
            <canvas id="registrationChart"></canvas>
        </td>
        <td width="50%" valign="top">
            <h4>Product Distribution by Category</h4>
            <canvas id="categoryChart"></canvas>
        </td>
    </tr>
</table>

<script>
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_keys($salesData)); ?>,
            datasets: [{
                label: 'Daily Sales Revenue',
                data: <?php echo json_encode(array_values($salesData)); ?>,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
                tension: 0.1
            }]
        }
    });

    const regCtx = document.getElementById('registrationChart').getContext('2d');
    new Chart(regCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($registrationData)); ?>,
            datasets: [{
                label: 'Total Registrations',
                data: <?php echo json_encode(array_values($registrationData)); ?>,
                backgroundColor: ['rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 255, 0.6)', 'rgba(255, 206, 86, 0.6)']
            }]
        }
    });

    const catCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(catCtx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode(array_keys($categoryData)); ?>,
            datasets: [{
                data: <?php echo json_encode(array_values($categoryData)); ?>,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
            }]
        }
    });
</script>

</body>
</html>
