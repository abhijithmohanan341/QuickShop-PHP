<?php
session_start();

include("../Assets/Connection/Connection.php");
include("../Assets/AjaxPages/AjaxMail.php");

$booking_id = $_SESSION['bid'];

$selBookingQuery = "SELECT * FROM tbl_booking WHERE booking_id='" . $booking_id . "'";
$bookingResult = $Con->query($selBookingQuery);
$bookingData = $bookingResult->fetch_assoc();
$bookingAmount = $bookingData["booking_amount"];

if (isset($_POST["btn_pay"])) {

    $updateBookingStatusQuery = "UPDATE tbl_booking SET booking_status='2' WHERE booking_id='" . $booking_id . "'";

    if ($Con->query($updateBookingStatusQuery)) {
        ?>
        <script>
           window.location = "Loader.php?amt=<?php echo $bookingAmount ?>";
        </script>
        <?php
    } else {
        ?>
        <script>
            alert('Payment Failed. Please try again.');
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Secure Payment</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">


</head>


<body>

<form action="" method="post">
    <br><br><br>

    <table border="1" align="center">
            <tr>
                <td>Card Number</td>
                <td><input type="text" name="txt_cardno" id="" placeholder="1234 5678 2342 1334"
                pattern="[0-9]{19}" title="Enter Vaild 16 digit card number"></td>
            </tr>
            <tr>
                <td>CardHolder Name</td>
                <td>
                    <input type="text" name="txt_cardname" id=""
                    placeholder="Aswanth G Pillai" title="Enter your name in correct format"
                    pattern="[a-zA-z]{3-30}" autocomplete="off"
                    maxlength="30" minlength="3">
                </td>
            </tr>
            <tr>
                <td>Expiry Date</td>
                <td><input type="text" name="txt_date" id="" required
                                autocomplete="off"
                                placeholder="MM/YY"
                                pattern="[0-9/]{5}"
                                minlength="5"
                                maxlength="5"
                                title="Enter expiration date in MM/YY format"
                                inputmode="numeric"></td>
            </tr>
            <tr>
                <td>CVV</td>
                <td><input type="text" name="txt_cvv" id="" autocomplete="off"
                                placeholder="123"
                                pattern="[0-9]{3}"
                                minlength="3"
                                maxlength="3"
                                title="Enter 3-digit CVV"
                                inputmode="numeric"></td>
            </tr>
            <tr>
                <td>Price</td>
                <td> ₹<?php echo $bookingAmount; ?></td>
            </tr>
            <tr>
                <td align="center" colspan="2">
                    <input type="submit" value="Pay Securely" name="btn_pay">
                </td>
            </tr>
    </table>

</form>

</body>

</html>


