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

    <style>

        /* ==============================
           BASIC RESET
        ============================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f4f6f9;
            color: #202124;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }


        /* ==============================
           MAIN WRAPPER
        ============================== */

        .payment-wrapper {
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;

            display: grid;
            grid-template-columns: 300px 1fr;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.07);

            animation: pageShow 0.45s ease;
        }


        /* ==============================
           LEFT SIDE
        ============================== */

        .payment-sidebar {
            background: #111827;
            color: #ffffff;

            padding: 35px 28px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;

            background: #ffffff;
            color: #111827;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 17px;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }


        /* ==============================
           SIDEBAR CONTENT
        ============================== */

        .secure-icon {
            width: 58px;
            height: 58px;

            border-radius: 50%;

            background: rgba(255, 255, 255, 0.08);

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 20px;
        }

        .secure-icon i {
            font-size: 24px;
        }

        .sidebar-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .sidebar-text {
            color: #cbd5e1;
            font-size: 13px;
            line-height: 1.7;
        }


        /* ==============================
           SECURITY ITEMS
        ============================== */

        .security-list {
            margin-top: 35px;

            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .security-item {
            display: flex;
            align-items: center;
            gap: 11px;

            padding: 11px 12px;

            background: rgba(255, 255, 255, 0.06);

            border: 1px solid rgba(255, 255, 255, 0.08);

            border-radius: 8px;

            font-size: 11px;
            color: #e5e7eb;
        }

        .security-item i {
            font-size: 14px;
            color: #ffffff;
        }


        /* ==============================
           RIGHT SIDE
        ============================== */

        .payment-content {
            padding: 35px 42px;
            background: #ffffff;
        }


        /* ==============================
           HEADER
        ============================== */

        .payment-header {
            margin-bottom: 24px;
        }

        .payment-header h1 {
            font-size: 23px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 5px;
        }

        .payment-header p {
            font-size: 12px;
            color: #6b7280;
        }


        /* ==============================
           PAYMENT CARD
        ============================== */

        .payment-card {
            width: 100%;
            max-width: 500px;

            border: 1px solid #e5e7eb;
            border-radius: 11px;

            padding: 22px;

            background: #ffffff;

            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        }


        /* ==============================
           FORM GROUP
        ============================== */

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;

            font-size: 11px;
            font-weight: 600;

            color: #374151;

            margin-bottom: 6px;
        }


        /* ==============================
           INPUT
        ============================== */

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;

            height: 42px;

            padding: 0 40px 0 12px;

            border: 1px solid #d1d5db;

            border-radius: 7px;

            background: #ffffff;

            color: #111827;

            font-family: 'Inter', sans-serif;

            font-size: 12px;

            outline: none;

            transition: 0.2s ease;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control:focus {
            border-color: #111827;

            box-shadow:
                0 0 0 3px rgba(17, 24, 39, 0.07);
        }

        .input-icon {
            position: absolute;

            right: 13px;
            top: 50%;

            transform: translateY(-50%);

            color: #9ca3af;

            font-size: 14px;
        }


        /* ==============================
           TWO COLUMN INPUT
        ============================== */

        .form-row {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 14px;
        }


        /* ==============================
           AMOUNT BOX
        ============================== */

        .amount-box {
            margin-top: 5px;
            margin-bottom: 17px;

            padding: 13px 14px;

            background: #f8fafc;

            border: 1px solid #e5e7eb;

            border-radius: 8px;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }

        .amount-label {
            font-size: 11px;
            color: #6b7280;
        }

        .amount-value {
            font-size: 20px;

            font-weight: 700;

            color: #111827;
        }

        .currency {
            font-size: 12px;
            font-weight: 500;
            margin-left: 3px;
            color: #6b7280;
        }


        /* ==============================
           PAY BUTTON
        ============================== */

        .btn-pay {
            width: 100%;

            height: 43px;

            border: none;

            border-radius: 7px;

            background: #111827;

            color: #ffffff;

            font-family: 'Inter', sans-serif;

            font-size: 12px;

            font-weight: 600;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            transition: all 0.2s ease;
        }

        .btn-pay:hover {
            background: #1f2937;

            transform: translateY(-1px);

            box-shadow:
                0 5px 12px rgba(17, 24, 39, 0.15);
        }

        .btn-pay:active {
            transform: translateY(0);
        }

        .btn-pay i {
            font-size: 12px;
        }


        /* ==============================
           PAYMENT METHODS
        ============================== */

        .payment-methods {
            margin-top: 20px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 14px;
        }

        .payment-method {
            font-size: 22px;
            color: #6b7280;

            transition: 0.2s ease;
        }

        .payment-method:hover {
            color: #111827;
            transform: translateY(-2px);
        }


        /* ==============================
           SECURE TEXT
        ============================== */

        .secure-badge {
            margin-top: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

            color: #6b7280;

            font-size: 9px;
        }

        .secure-badge i {
            color: #16a34a;
            font-size: 11px;
        }


        /* ==============================
           EXPIRY ERROR
        ============================== */

        #datecheck {
            display: block;
            font-size: 10px;
            margin-top: 4px;
        }


        /* ==============================
           ANIMATION
        ============================== */

        @keyframes pageShow {

            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        /* ==============================
           TABLET
        ============================== */

        @media (max-width: 800px) {

            .payment-wrapper {
                max-width: 620px;

                grid-template-columns: 1fr;
            }

            .payment-sidebar {
                padding: 25px;
            }

            .security-list {
                display: grid;

                grid-template-columns: 1fr 1fr;

                margin-top: 22px;
            }

            .payment-content {
                padding: 30px;
            }

            .payment-card {
                max-width: 100%;
            }

        }


        /* ==============================
           MOBILE
        ============================== */

        @media (max-width: 520px) {

            body {
                padding: 12px;
            }

            .payment-wrapper {
                border-radius: 10px;
            }

            .payment-sidebar {
                padding: 22px;
            }

            .brand {
                margin-bottom: 22px;
            }

            .sidebar-title {
                font-size: 19px;
            }

            .sidebar-text {
                font-size: 12px;
            }

            .security-list {
                grid-template-columns: 1fr;
            }

            .payment-content {
                padding: 22px 18px;
            }

            .payment-header h1 {
                font-size: 20px;
            }

            .payment-card {
                padding: 18px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

        }

    </style>

</head>


<body>

<form action="" method="post">

    <div class="payment-wrapper">


        <!-- =====================================
             LEFT SIDEBAR
        ====================================== -->

        <div class="payment-sidebar">

            <div>

                <!-- Brand -->

                <div class="brand">

                    <div class="brand-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div class="brand-name">
                        SecurePay
                    </div>

                </div>


                <!-- Main Message -->

                <div class="secure-icon">

                    <i class="fas fa-shield-halved"></i>

                </div>

                <h2 class="sidebar-title">
                    Secure Payment
                </h2>

                <p class="sidebar-text">
                    Your payment details are protected using
                    industry-standard security technology.
                </p>


                <!-- Security Features -->

                <div class="security-list">

                    <div class="security-item">

                        <i class="fas fa-lock"></i>

                        <span>
                            256-bit SSL Encryption
                        </span>

                    </div>


                    <div class="security-item">

                        <i class="fas fa-shield-halved"></i>

                        <span>
                            Secure Transaction
                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================
             PAYMENT CONTENT
        ====================================== -->

        <div class="payment-content">


            <!-- Header -->

            <div class="payment-header">

                <h1>
                    Payment Details
                </h1>

                <p>
                    Enter your card details to complete the payment.
                </p>

            </div>


            <!-- Payment Card -->

            <div class="payment-card">


                <!-- Card Number -->

                <div class="form-group">

                    <label for="credit-card">
                        Card Number
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="text"
                            id="credit-card"
                            name="txtacno"
                            class="form-control"
                            required
                            autocomplete="off"
                            placeholder="1234 5678 9012 3456"
                            maxlength="19"
                            inputmode="numeric"
                            pattern="[0-9 ]{19}"
                            title="Enter a valid 16-digit card number"
                        >

                        <i class="far fa-credit-card input-icon"></i>

                    </div>

                </div>


                <!-- Cardholder -->

                <div class="form-group">

                    <label for="txtname">
                        Cardholder Name
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="text"
                            id="txtname"
                            name="txtname"
                            class="form-control"
                            required
                            autocomplete="off"
                            placeholder="John Doe"
                            pattern="[a-zA-Z ]{3,30}"
                            minlength="3"
                            maxlength="30"
                            title="Enter a valid cardholder name"
                        >

                        <i class="far fa-user input-icon"></i>

                    </div>

                </div>


                <!-- Expiry + CVV -->

                <div class="form-row">


                    <!-- Expiry -->

                    <div class="form-group">

                        <label for="credit-card-exp">
                            Expiration Date
                        </label>

                        <div class="input-wrapper">

                            <input
                                id="credit-card-exp"
                                type="text"
                                name="txtexpdate"
                                class="form-control"
                                required
                                autocomplete="off"
                                placeholder="MM/YY"
                                pattern="[0-9/]{5}"
                                minlength="5"
                                maxlength="5"
                                title="Enter expiration date in MM/YY format"
                                inputmode="numeric"
                            >

                            <i class="far fa-calendar input-icon"></i>

                        </div>

                        <span id="datecheck"></span>

                    </div>


                    <!-- CVV -->

                    <div class="form-group">

                        <label for="credit-card-ccv">
                            CVV
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="text"
                                id="credit-card-ccv"
                                name="txtccv"
                                class="form-control"
                                required
                                autocomplete="off"
                                placeholder="123"
                                pattern="[0-9]{3}"
                                minlength="3"
                                maxlength="3"
                                title="Enter 3-digit CVV"
                                inputmode="numeric"
                            >

                            <i
                                class="fas fa-circle-question input-icon"
                                title="3-digit security code on the back of your card">
                            </i>

                        </div>

                    </div>

                </div>


                <!-- Amount -->

                <div class="amount-box">

                    <span class="amount-label">
                        Total Amount
                    </span>

                    <div class="amount-value">

                        ₹<?php echo $bookingAmount; ?>

                    </div>

                </div>


                <!-- Pay Button -->

                <button
                    type="submit"
                    class="btn-pay"
                    name="btn_pay"
                >

                    <i class="fas fa-lock"></i>

                    Pay Securely

                </button>


            </div>


            <!-- Payment Methods -->

            <div class="payment-methods">

                <i class="fab fa-cc-visa payment-method"></i>

                <i class="fab fa-cc-mastercard payment-method"></i>

                <i class="fab fa-cc-paypal payment-method"></i>

                <i class="fab fa-cc-amex payment-method"></i>

            </div>


            <!-- Security Message -->

            <div class="secure-badge">

                <i class="fas fa-circle-check"></i>

                <span>
                    Secured payment · 256-bit encryption
                </span>

            </div>


        </div>

    </div>

</form>


<script>

document.addEventListener("DOMContentLoaded", function () {


    const creditCardInput =
        document.getElementById("credit-card");

    const creditCardExp =
        document.getElementById("credit-card-exp");

    const creditCardCcv =
        document.getElementById("credit-card-ccv");


    /* =====================================
       CARD NUMBER FORMAT
    ====================================== */

    creditCardInput.addEventListener("input", function () {

        let value = this.value.replace(/\D/g, '');

        value = value.substring(0, 16);

        let formattedValue = '';

        for (let i = 0; i < value.length; i++) {

            if (i > 0 && i % 4 === 0) {
                formattedValue += ' ';
            }

            formattedValue += value[i];

        }

        this.value = formattedValue;

    });


    /* =====================================
       EXPIRATION DATE FORMAT
    ====================================== */

    creditCardExp.addEventListener("input", function () {

        let value = this.value.replace(/\D/g, '');

        value = value.substring(0, 4);

        if (value.length >= 3) {

            this.value =
                value.substring(0, 2) +
                '/' +
                value.substring(2);

        } else {

            this.value = value;

        }

    });


    /* =====================================
       CVV FORMAT
    ====================================== */

    creditCardCcv.addEventListener("input", function () {

        let value =
            this.value.replace(/\D/g, '');

        this.value =
            value.substring(0, 3);

    });


    /* =====================================
       EXPIRATION DATE VALIDATION
    ====================================== */

    creditCardExp.addEventListener("change", function () {

        const value =
            this.value.replace(/\D/g, '');

        if (value.length !== 4) {

            alert("Please enter a valid expiration date.");

            this.value = '';

            return;

        }


        const month =
            parseInt(value.substring(0, 2), 10);

        const year =
            parseInt(value.substring(2, 4), 10);


        const currentDate = new Date();

        const currentYear =
            currentDate.getFullYear() % 100;

        const currentMonth =
            currentDate.getMonth() + 1;


        /* Check Month */

        if (month < 1 || month > 12) {

            alert("Invalid expiration month.");

            this.value = '';

            return;

        }


        /* Check Year */

        if (year < currentYear) {

            alert("Card has expired.");

            this.value = '';

            return;

        }


        /* Same year */

        if (
            year === currentYear &&
            month < currentMonth
        ) {

            alert("Card has expired.");

            this.value = '';

            return;

        }

    });


    /* =====================================
       FORM VALIDATION
    ====================================== */

    document.querySelector("form").addEventListener("submit", function (event) {


        const cardNumber =
            creditCardInput.value.replace(/\s/g, '');


        const cvv =
            creditCardCcv.value;


        const expiry =
            creditCardExp.value;


        /* Card Number */

        if (cardNumber.length !== 16) {

            alert("Please enter a valid 16-digit card number.");

            event.preventDefault();

            return;

        }


        /* CVV */

        if (!/^\d{3}$/.test(cvv)) {

            alert("Please enter a valid 3-digit CVV.");

            event.preventDefault();

            return;

        }


        /* Expiry */

        if (!/^\d{2}\/\d{2}$/.test(expiry)) {

            alert("Please enter expiration date in MM/YY format.");

            event.preventDefault();

            return;

        }

    });

});

</script>

</body>

</html>