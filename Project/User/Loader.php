<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Processing Payment</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

        /* ==============================
           RESET
        ============================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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


        /* ==============================
           MAIN CARD
        ============================== */

        .processing-card {

            width: 100%;
            max-width: 430px;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 12px;

            padding: 30px;

            text-align: center;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.06);

            animation: cardShow 0.4s ease;
        }


        /* ==============================
           TOP ICON
        ============================== */

        .processing-icon {

            width: 62px;
            height: 62px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #f3f4f6;

            display: flex;
            align-items: center;
            justify-content: center;

            position: relative;
        }

        .processing-icon i {

            font-size: 24px;

            color: #111827;

            animation: rotateLock 2s linear infinite;
        }


        /* ==============================
           LOADER RING
        ============================== */

        .processing-icon::before {

            content: "";

            position: absolute;

            inset: -5px;

            border-radius: 50%;

            border: 2px solid #e5e7eb;

            border-top-color: #111827;

            animation: spin 1.1s linear infinite;
        }


        /* ==============================
           TITLE
        ============================== */

        .processing-title {

            font-size: 21px;

            font-weight: 600;

            color: #111827;

            margin-bottom: 7px;
        }


        /* ==============================
           SUBTITLE
        ============================== */

        .processing-subtitle {

            font-size: 12px;

            line-height: 1.6;

            color: #6b7280;

            margin-bottom: 22px;
        }


        /* ==============================
           AMOUNT
        ============================== */

        .amount-box {

            background: #f8fafc;

            border: 1px solid #e5e7eb;

            border-radius: 8px;

            padding: 13px 15px;

            margin-bottom: 17px;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }

        .amount-label {

            font-size: 11px;

            color: #6b7280;

            text-transform: uppercase;

            letter-spacing: 0.5px;
        }

        .amount-value {

            font-size: 19px;

            font-weight: 700;

            color: #111827;
        }


        /* ==============================
           STATUS
        ============================== */

        .status-box {

            display: flex;

            align-items: center;

            gap: 10px;

            text-align: left;

            padding: 12px 13px;

            border: 1px solid #e5e7eb;

            border-radius: 8px;

            background: #ffffff;

            margin-bottom: 20px;
        }

        .status-icon {

            width: 30px;
            height: 30px;

            flex-shrink: 0;

            border-radius: 50%;

            background: #f3f4f6;

            display: flex;

            align-items: center;

            justify-content: center;
        }

        .status-icon i {

            font-size: 12px;

            color: #111827;
        }

        .status-text strong {

            display: block;

            font-size: 11px;

            font-weight: 600;

            color: #111827;

            margin-bottom: 2px;
        }

        .status-text span {

            display: block;

            font-size: 10px;

            color: #6b7280;

            line-height: 1.4;
        }


        /* ==============================
           PROGRESS
        ============================== */

        .progress-container {

            width: 100%;

            height: 4px;

            background: #e5e7eb;

            border-radius: 10px;

            overflow: hidden;

            margin-bottom: 18px;
        }

        .progress-bar {

            height: 100%;

            width: 0%;

            background: #111827;

            border-radius: 10px;

            animation: progress 3s linear forwards;
        }


        /* ==============================
           SECURITY
        ============================== */

        .security {

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 6px;

            color: #6b7280;

            font-size: 9px;
        }

        .security i {

            font-size: 10px;

            color: #16a34a;
        }


        /* ==============================
           PAYMENT ICONS
        ============================== */

        .payment-methods {

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 14px;

            margin-top: 18px;
        }

        .payment-methods i {

            font-size: 19px;

            color: #9ca3af;

            animation: iconFloat 2.5s ease-in-out infinite;
        }

        .payment-methods i:nth-child(2) {
            animation-delay: 0.2s;
        }

        .payment-methods i:nth-child(3) {
            animation-delay: 0.4s;
        }


        /* ==============================
           ANIMATIONS
        ============================== */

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


        @keyframes spin {

            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }

        }


        @keyframes rotateLock {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(0.88);
            }

        }


        @keyframes progress {

            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }

        }


        @keyframes iconFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-3px);
            }

        }


        /* ==============================
           MOBILE
        ============================== */

        @media (max-width: 500px) {

            body {
                padding: 15px;
            }

            .processing-card {
                padding: 25px 20px;
                border-radius: 10px;
            }

            .processing-title {
                font-size: 19px;
            }

            .processing-subtitle {
                font-size: 11px;
            }

            .amount-value {
                font-size: 18px;
            }

        }

    </style>


    <script>

        /*
         * Redirect after payment processing.
         * The amount is passed to Successor.php.
         */

        setTimeout(function () {

            window.location =
                "Successor.php?amt=<?php echo urlencode($_GET['amt'] ?? '0'); ?>";

        }, 3000);

    </script>

</head>


<body>


    <!-- =====================================
         PROCESSING CARD
    ====================================== -->

    <div class="processing-card">


        <!-- Processing Icon -->

        <div class="processing-icon">

            <i class="fas fa-lock"></i>

        </div>


        <!-- Title -->

        <h1 class="processing-title">
            Processing Payment
        </h1>


        <!-- Description -->

        <p class="processing-subtitle">

            Please wait while we securely process
            your payment. Do not close this page.

        </p>


        <!-- Amount -->

        <div class="amount-box">

            <span class="amount-label">
                Payment Amount
            </span>

            <span class="amount-value">

                ₹<?php echo htmlspecialchars($_GET['amt'] ?? '0'); ?>

            </span>

        </div>


        <!-- Status -->

        <div class="status-box">

            <div class="status-icon">

                <i class="fas fa-shield-halved"></i>

            </div>

            <div class="status-text">

                <strong>
                    Secure transaction in progress
                </strong>

                <span>
                    Your payment information is being
                    securely processed.
                </span>

            </div>

        </div>


        <!-- Progress -->

        <div class="progress-container">

            <div class="progress-bar"></div>

        </div>


        <!-- Security -->

        <div class="security">

            <i class="fas fa-lock"></i>

            <span>
                256-bit SSL secure connection
            </span>

        </div>


        <!-- Payment Icons -->

        <div class="payment-methods">

            <i class="fas fa-credit-card"></i>

            <i class="fas fa-shield-halved"></i>

            <i class="fas fa-check-circle"></i>

        </div>


    </div>


</body>

</html>