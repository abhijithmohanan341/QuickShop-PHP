<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['booking_id']) && isset($_GET['status'])) {
    $bid = $_GET['booking_id'];
    $newStatus = $_GET['status'];

    $updateQry = "UPDATE tbl_booking SET booking_status = '" . $newStatus . "' WHERE booking_id = '" . $bid . "'";
    
    if ($Con->query($updateQry)) {
        header("Location: ViewBooking.php");
       
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>View Bookings</title>
</head>
<body>
    <h3>RECEIVED ORDERS</h3>
    <?php
    $selBookings = "SELECT *  FROM tbl_booking b 
                    INNER JOIN tbl_cart c ON c.booking_id = b.booking_id
                    INNER JOIN tbl_product p ON p.product_id = c.product_id
                    INNER JOIN tbl_user u ON u.user_id = b.user_id
                    WHERE p.shop_id = '" . $_SESSION['sid'] . "' 
                    GROUP BY b.booking_id
                    ORDER BY b.booking_id DESC";
    
    $bookingResult = $Con->query($selBookings);

    while ($bookingData = $bookingResult->fetch_assoc()) {
    ?>
        <table border="1" cellpadding="8" style="width:100%; border-collapse: collapse;">
            <tr>
                <td colspan="6" style="background-color:#f8f9fa;">
                    <h4>Booking ID: #<?php echo $bookingData['booking_id']; ?></h4>
                    <p>
                        <b>Customer:</b> <?php echo $bookingData['user_name']; ?><br>
                        <b>Email:</b> <?php echo $bookingData['user_email']; ?><br>
                        <b>Date:</b> <?php echo $bookingData['booking_date']; ?>
                    </p>
                </td>
            </tr>
            <tr style="background-color: #f2f2f2;">
                <th>SlNo</th>
                <th>ProductName</th>
                <th>Photo</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Item Total</th>
            </tr>
            <?php
            $selCartItems = "SELECT * FROM tbl_cart c 
                            INNER JOIN tbl_product p ON p.product_id = c.product_id 
                            WHERE c.booking_id = '" . $bookingData['booking_id'] . "' AND p.shop_id = '" . $_SESSION['sid'] . "'";
            
            $cartResult = $Con->query($selCartItems);
            $i = 0;
            $shopTotal = 0;
            while ($cartData = $cartResult->fetch_assoc()) {
                $i++;
                $itemTotal = $cartData['product_price'] * $cartData['cart_qty'];
                $shopTotal += $itemTotal;
            ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $cartData['product_name']; ?></td>
                    <td><img src="../Assets/Files/Product/photo/<?php echo $cartData['product_photo']; ?>" width="60" height="60" /></td>
                    <td><b><?php echo $cartData['product_price']; ?> ₹</b></td>
                    <td><?php echo $cartData['cart_qty']; ?></td>
                    <td><?php echo round($itemTotal, 2); ?> ₹</td>
                </tr>
            <?php
            }
            ?>
            <tr style="background-color: #f2f2f2;">
                <td colspan="5" style="text-align: right;"><strong>Your Subtotal:</strong></td>
                <td><strong><?php echo round($shopTotal, 2); ?> ₹</strong></td>
            </tr>
            <tr>
                <td colspan="6">
                    <strong>Order Status:</strong>
                    <?php
                    $status = $bookingData['booking_status'];
                    if ($status == 1) {
                        echo "Payment Pending";
                    } else if ($status == 2) {
                        echo "Payment Completed <br>";
                        echo '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=3" style="color:green;">Pack Order</a>';
                    } else if ($status == 3) {
                        echo "Order Packed <br>";
                        echo '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=4" style="color:green;">Ship Order</a>';
                    } else if ($status == 4) {
                        echo "Order Shipped <br>";
                        echo '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=5" style="color:green;">Out for Delivery</a>';
                    } else if ($status == 5) {
                        echo "Out for Delivery <br>";
                        echo '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=6" style="color:green;">Mark as Delivered</a>';
                    } else if ($status == 6) {
                        echo "Delivered";
                    } else {
                        echo "Unknown Status";
                    }
                    ?>
                </td>
            </tr>
        </table>
        <br />
    <?php
    }
    ?>
</body>
</html>
