<?php
include("../Assets/Connection/Connection.php");
session_start();
$shop_id = $_SESSION['sid'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Sales Report</title>
</head>
<body>
<h3>Sales Report</h3>
<form method="post" action="">
    <table border="1" cellpadding="5">
        <tr>
            <td>From Date:</td>
            <td><input type="date" name="from_date" value="<?php echo isset($_POST['from_date']) ? $_POST['from_date'] : '' ?>" max="<?php echo date('Y-m-d')?>"></td>
            <td>To Date:</td>
            <td><input type="date" name="to_date" value="<?php echo isset($_POST['to_date']) ? $_POST['to_date'] : '' ?>" max="<?php echo date('Y-m-d')?>"></td>
            <td><input type="submit" name="btn_filter" value="Filter Report"></td>
        </tr>
    </table>
</form>
<br>
<table border="1" cellpadding="5">
    <tr>
        <th>SlNo</th>
        <th>Date</th>
        <th>Product Name</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total Amount</th>
    </tr>
    <?php
    $i = 0;
    $grand_total = 0;
    
    $selQry = "SELECT *
               FROM tbl_booking b
               INNER JOIN tbl_cart c ON b.booking_id = c.booking_id
               INNER JOIN tbl_product p ON c.product_id = p.product_id
               WHERE p.shop_id = '" . $shop_id . "' AND b.booking_status > 1";

    if (isset($_POST['btn_filter'])) {
        $from_date = $_POST['from_date'];
        $to_date = $_POST['to_date'];

        if (!empty($from_date) && !empty($to_date)) {
            $selQry .= " AND b.booking_date BETWEEN '" . $from_date . "' AND '" . $to_date . "'";
        }
    }
    
    $selQry .= " ORDER BY b.booking_date DESC";

    $result = $Con->query($selQry);
    while ($data = $result->fetch_assoc()) {
        $i++;
        $total_amount = $data['cart_qty'] * $data['product_price'];
        $grand_total += $total_amount;
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['booking_date']; ?></td>
        <td><?php echo $data['product_name']; ?></td>
        <td><?php echo $data['cart_qty']; ?></td>
        <td><?php echo $data['product_price']; ?> ₹</td>
        <td><?php echo $total_amount; ?> ₹</td>
    </tr>
    <?php
    }
    ?>
    <tr style="background-color:#f2f2f2;">
        <td colspan="5" align="right"><strong>Grand Total:</strong></td>
        <td><strong><?php echo $grand_total; ?> ₹</strong></td>
    </tr>
</table>
</body>
</html>
