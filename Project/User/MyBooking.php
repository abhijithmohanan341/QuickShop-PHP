<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>MY BOOKINGS</title>
</head>

<body>
    <h3>MY BOOKINGS</h3>
    <?php
    $selBookings = "SELECT * FROM tbl_booking WHERE user_id = '" . $_SESSION['uid'] . "' ORDER BY booking_id DESC";
    $bookingResult = $Con->query($selBookings);

    while ($bookingData = $bookingResult->fetch_assoc()) {
    ?>
        <table border="1" cellpadding="8" style="width:100%; border-collapse: collapse;">
            <tr>
                <td colspan="8">
                    <h4>Booking ID: #<?php echo $bookingData['booking_id']; ?> | Date: <?php echo $bookingData['booking_date']; ?></h4>
                </td>
            </tr>
            <tr style="background-color: #f2f2f2;">
                <th>SlNo</th>
                <th>ProductName</th>
                <th>Photo</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Item Total</th>
                <th>Shop Details</th>
                <th>Action</th>
            </tr>
            <?php
            $selCartItems = "SELECT * FROM tbl_cart c 
                            INNER JOIN tbl_product p ON p.product_id = c.product_id 
                            INNER JOIN tbl_shop s ON s.shop_id = p.shop_id 
                            WHERE c.booking_id = '" . $bookingData['booking_id'] . "'";
            $cartResult = $Con->query($selCartItems);
            $i = 0;
            while ($cartData = $cartResult->fetch_assoc()) {
                $i++;
            ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $cartData['product_name']; ?></td>
                    <td><img src="../Assets/Files/User/photo/<?php echo $cartData['product_photo']; ?>" width="60" height="60" /></td>
                    <td>
                        <b><?php echo $cartData['product_price']; ?> ₹</b>
                    </td>
                    <td><?php echo $cartData['cart_qty']; ?></td>
                    <td><?php echo round($cartData['product_price'] * $cartData['cart_qty'], 2); ?> ₹</td>
                    <td>
                        <?php echo $cartData['shop_name'] . "<br>" . $cartData['shop_email']; ?>
                    </td>
                    <td>
                        <?php
                        if ($bookingData['booking_status'] == 6) {
                            echo '<a href="Rating.php?pid=' . $cartData['product_id'] . '">Rate Product</a>';
                        } 
                        ?>
                        <a href="Invoice.php?bid=<?php echo $bookingData['booking_id']?>">View Invoice</a>
                    </td>
                </tr>
            <?php
            }
            ?>
            <tr style="background-color: #f2f2f2;">
                <td colspan="7" style="text-align: right;"><strong>Grand Total:</strong></td>
                <td><strong><?php echo $bookingData['booking_amount']; ?> ₹</strong></td>
            </tr>
            <tr>
                <td colspan="8">
                    <strong>Order Status:</strong>
                    <?php
                    if ($bookingData['booking_status'] == 1) {
                        echo "Payment Pending";
                    } else if ($bookingData['booking_status'] == 2) {
                        echo "Payment Completed";
                    } else if ($bookingData['booking_status'] == 3) {
                        echo "Product Packed";
                    } else if ($bookingData['booking_status'] == 4) {
                        echo "Product Shipped";
                    } else if ($bookingData['booking_status'] == 5) {
                        echo "Out for Delivery";
                    } else if ($bookingData['booking_status'] == 6) {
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