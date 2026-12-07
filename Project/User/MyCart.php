
<?php
session_start();
include("../Assets/Connection/Connection.php");

if (isset($_POST["btn_checkout"])) {

    $amt = $_POST["carttotalamt"];

    $sel = "select * from tbl_booking where user_id='" . $_SESSION["uid"] . "' and booking_status='0'";
    $res = $Con->query($sel);

    if ($row = $res->fetch_assoc()) {

        $_SESSION["bid"] = $row["booking_id"];

        $upQry = "update tbl_booking set booking_date=curdate(), booking_amount='" . $amt . "', booking_status='1' where booking_id='" . $row["booking_id"] . "'";
        $Con->query($upQry);

        $upQry = "update tbl_cart set cart_status='1' where booking_id='" . $row["booking_id"] . "'";
        
        if ($Con->query($upQry)) {
            ?>
            <script>
                window.location = "Payment.php";
            </script>
            <?php
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
</head>

<body>

    <h1 align="center">Cart</h1>

    <form method="post">

        <table border="1" width="100%" cellpadding="10">

            <tr>
                <th>SlNo</th>
                <th>Product Name</th>
                <th>Photo</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            <?php

            $i = 0;
            $grandtotal = 0;

            $sel = "select * from tbl_booking b inner join tbl_cart c on c.booking_id=b.booking_id where b.user_id='" . $_SESSION["uid"] . "' and b.booking_status='0' and c.cart_status='0'";
            $res = $Con->query($sel);

            while ($row = $res->fetch_assoc()) {

                $selPr = "select * from tbl_product where product_id='" . $row["product_id"] . "'";
                $respr = $Con->query($selPr);

                if ($rowpr = $respr->fetch_assoc()) {

                    $i++;

                    $price = $rowpr["product_price"];
                    $qty = $row["cart_qty"];
                    $total = $price * $qty;

                    $grandtotal = $grandtotal + $total;

            ?>

                <tr id="row<?php echo $row["cart_id"]; ?>">

                    <td><?php echo $i; ?></td>

                    <td>
                        <?php echo $rowpr["product_name"]; ?>
                    </td>

                    <td>
                        <img src="../Assets/Files/User/Photo/<?php echo $rowpr["product_photo"]; ?>" width="80">
                    </td>

                    <td class="price">
                        <?php echo $price; ?>
                    </td>

                    <td>
                        <input type="number"
                            id="<?php echo $row["cart_id"]; ?>"
                            class="qty"
                            value="<?php echo $qty; ?>"
                            min="1">
                    </td>

                    <td class="total">
                        <?php echo number_format($total, 2, '.', ''); ?>
                    </td>

                    <td>
                        <button type="button" onclick="deleteCart(<?php echo $row["cart_id"]; ?>)">
                            Remove
                        </button>
                    </td>

                </tr>

            <?php
                }
            }
            ?>

            <tr>
                <th colspan="5" align="right">Grand Total</th>

                <th>
                    <span id="grandtotal">0.00</span>
                    <input type="hidden" name="carttotalamt" id="carttotalamt">
                </th>

                <th>
                    <button type="submit" name="btn_checkout" id="checkout">
                        Checkout
                    </button>
                </th>
            </tr>

        </table>

    </form>

    <script src="../Assets/JQ/jQuery.js"></script>

    <script>

        function calculateTotal() {

            var grandtotal = 0;

            document.querySelectorAll(".total").forEach(function(item) {

                grandtotal = grandtotal + parseFloat(item.innerHTML);

            });

            document.getElementById("grandtotal").innerHTML = grandtotal.toFixed(2);

            document.getElementById("carttotalamt").value = grandtotal.toFixed(2);

            document.getElementById("checkout").style.display =
                grandtotal == 0 ? "none" : "block";

        }

        document.querySelectorAll(".qty").forEach(function(item) {

            item.addEventListener("change", function() {

                var id = this.id;
                var qty = parseInt(this.value);

                if (isNaN(qty) || qty < 1) {
                    qty = 1;
                    this.value = 1;
                }

                var row = this.closest("tr");

                var price = parseFloat(row.querySelector(".price").innerHTML);

                var total = price * qty;

                row.querySelector(".total").innerHTML = total.toFixed(2);

                calculateTotal();

                var ajax = new XMLHttpRequest();

                ajax.open("GET", "../Assets/AjaxPages/AjaxCart.php?action=Update&id=" + id + "&qty=" + qty, true);

                ajax.send();

            });

        });

        function deleteCart(id) {

            var ajax = new XMLHttpRequest();

            ajax.open("GET", "../Assets/AjaxPages/AjaxCart.php?action=Delete&id=" + id, true);

            ajax.onload = function() {

                document.getElementById("row" + id).remove();

                calculateTotal();

            };

            ajax.send();

        }

        calculateTotal();

    </script>

</body>
</html>
