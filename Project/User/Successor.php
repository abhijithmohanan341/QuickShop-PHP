<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Successful</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

        /* =====================================
           RESET
        ===================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* =====================================
           BODY
        ===================================== */

        body {

            font-family: "Segoe UI", Arial, sans-serif;

            min-height: 100vh;

            background: #f5f6f8;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

            color: #111827;
        }


        /* =====================================
           SUCCESS CARD
        ===================================== */

        .success-card {

            width: 100%;

            max-width: 430px;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 12px;

            padding: 30px;

            text-align: center;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.06);

            animation: cardShow 0.45s ease;
        }


        /* =====================================
           SUCCESS ICON
        ===================================== */

        .success-icon {

            width: 68px;

            height: 68px;

            margin: 0 auto 18px;

            border-radius: 50%;

            background: #f0fdf4;

            border: 2px solid #22c55e;

            display: flex;

            align-items: center;

            justify-content: center;

            animation: successPop 0.5s ease;
        }

        .success-icon i {

            font-size: 29px;

            color: #16a34a;

            animation: checkShow 0.5s ease 0.2s both;
        }


        /* =====================================
           TITLE
        ===================================== */

        .success-title {

            font-size: 22px;

            font-weight: 600;

            color: #111827;

            margin-bottom: 6px;
        }


        /* =====================================
           MESSAGE
        ===================================== */

        .success-message {

            font-size: 12px;

            line-height: 1.6;

            color: #6b7280;

            margin-bottom: 22px;
        }


        /* =====================================
           AMOUNT
        ===================================== */

        .amount-box {

            background: #f8fafc;

            border: 1px solid #e5e7eb;

            border-radius: 8px;

            padding: 14px 16px;

            margin-bottom: 16px;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }

        .amount-label {

            font-size: 10px;

            color: #6b7280;

            text-transform: uppercase;

            letter-spacing: 0.5px;
        }

        .amount-value {

            font-size: 20px;

            font-weight: 700;

            color: #111827;
        }


        /* =====================================
           TRANSACTION DETAILS
        ===================================== */

        .transaction-box {

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 8px;

            padding: 13px 14px;

            margin-bottom: 14px;

            text-align: left;
        }

        .transaction-label {

            font-size: 9px;

            color: #9ca3af;

            text-transform: uppercase;

            letter-spacing: 0.5px;

            margin-bottom: 5px;
        }

        .transaction-id {

            font-family: "Courier New", monospace;

            font-size: 11px;

            font-weight: 600;

            color: #374151;

            word-break: break-all;
        }


        /* =====================================
           RECEIPT
        ===================================== */

        .receipt-box {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 11px 13px;

            background: #f0fdf4;

            border: 1px solid #dcfce7;

            border-radius: 8px;

            text-align: left;

            margin-bottom: 18px;
        }

        .receipt-icon {

            width: 29px;

            height: 29px;

            flex-shrink: 0;

            border-radius: 50%;

            background: #dcfce7;

            display: flex;

            align-items: center;

            justify-content: center;
        }

        .receipt-icon i {

            font-size: 12px;

            color: #16a34a;
        }

        .receipt-text {

            font-size: 10px;

            color: #166534;

            line-height: 1.4;
        }


        /* =====================================
           PAYMENT METHODS
        ===================================== */

        .payment-methods {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 14px;

            margin-bottom: 17px;
        }

        .payment-method {

            font-size: 20px;

            color: #9ca3af;
        }


        /* =====================================
           THANK YOU
        ===================================== */

        .thank-you {

            font-size: 12px;

            color: #374151;

            font-weight: 500;

            margin-bottom: 17px;
        }


        /* =====================================
           REDIRECT
        ===================================== */

        .redirect-box {

            padding-top: 14px;

            border-top: 1px solid #f0f0f0;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            font-size: 9px;

            color: #9ca3af;
        }

        .redirect-box i {

            font-size: 10px;

            color: #6b7280;
        }


        /* =====================================
           PROGRESS
        ===================================== */

        .redirect-progress {

            width: 100%;

            height: 3px;

            background: #e5e7eb;

            border-radius: 10px;

            overflow: hidden;

            margin-top: 10px;
        }

        .redirect-progress span {

            display: block;

            width: 0%;

            height: 100%;

            background: #16a34a;

            animation: redirectProgress 5s linear forwards;
        }


        /* =====================================
           ANIMATIONS
        ===================================== */

        @keyframes cardShow {

            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        @keyframes successPop {

            0% {
                transform: scale(0.6);
                opacity: 0;
            }

            70% {
                transform: scale(1.08);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }

        }


        @keyframes checkShow {

            from {
                transform: scale(0);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }

        }


        @keyframes redirectProgress {

            from {
                width: 0%;
            }

            to {
                width: 100%;
            }

        }


        /* =====================================
           MOBILE
        ===================================== */

        @media (max-width: 500px) {

            body {
                padding: 15px;
            }

            .success-card {
                padding: 25px 20px;
                border-radius: 10px;
            }

            .success-title {
                font-size: 20px;
            }

            .success-message {
                font-size: 11px;
            }

            .amount-value {
                font-size: 18px;
            }

        }

    </style>


    <script>

        /* =====================================
           TRANSACTION ID
        ===================================== */

        function generateTransactionId() {

            const chars =
                'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

            let result = '';

            for (let i = 0; i < 12; i++) {

                result +=
                    chars.charAt(
                        Math.floor(
                            Math.random() * chars.length
                        )
                    );

                if (
                    (i + 1) % 4 === 0 &&
                    i !== 11
                ) {

                    result += '-';

                }

            }

            return result;
        }


        /* =====================================
           PAGE LOAD
        ===================================== */

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const transactionId =
                    document.getElementById(
                        'transactionId'
                    );

                transactionId.textContent =
                    generateTransactionId();

            }
        );


        /* =====================================
           REDIRECT
        ===================================== */

        setTimeout(function () {

            window.location = "Homepage.php";

        }, 5000);

    </script>

</head>


<body>


    <!-- =====================================
         SUCCESS CARD
    ====================================== -->

    <div class="success-card">


        <!-- Success Icon -->

        <div class="success-icon">

            <i class="fas fa-check"></i>

        </div>


        <!-- Title -->

        <h1 class="success-title">
            Payment Successful
        </h1>


        <!-- Message -->

        <p class="success-message">

            Your payment has been processed successfully.
            Your transaction is now complete.

        </p>


        <!-- Amount -->

        <div class="amount-box">

            <span class="amount-label">
                Amount Paid
            </span>

            <span class="amount-value">

                ₹<?php echo htmlspecialchars($_GET['amt'] ?? '0'); ?>

            </span>

        </div>


        <!-- Transaction -->

        <div class="transaction-box">

            <div class="transaction-label">
                Transaction ID
            </div>

            <div
                class="transaction-id"
                id="transactionId">
            </div>

        </div>


        <!-- Receipt -->

        <div class="receipt-box">

            <div class="receipt-icon">

                <i class="fas fa-receipt"></i>

            </div>

            <div class="receipt-text">

                Payment receipt has been
                successfully generated.

            </div>

        </div>


        <!-- Payment Methods -->

        <div class="payment-methods">

            <i class="fab fa-cc-visa payment-method"></i>

            <i class="fab fa-cc-mastercard payment-method"></i>

            <i class="fab fa-cc-amex payment-method"></i>

        </div>


        <!-- Thank You -->

        <div class="thank-you">

            Thank you for your payment.

        </div>


        <!-- Redirect -->

        <div class="redirect-box">

            <i class="fas fa-spinner fa-spin"></i>

            <span>
                Redirecting to your account...
            </span>

        </div>


        <!-- Redirect Progress -->

        <div class="redirect-progress">

            <span></span>

        </div>


    </div>


</body>

</html>