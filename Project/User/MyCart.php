
<?php

session_start();
include("../Assets/Connection/Connection.php");

if (isset($_POST["btn_checkout"])) {

    $amt = $_POST["carttotalamt"];

    $selC = "select * from tbl_booking where user_id='" . $_SESSION["uid"] . "' and booking_status='0'";

    $rs = $Con->query($selC);

    $row = $rs->fetch_assoc();

    if ($row) {

        $_SESSION["bid"] = $row["booking_id"];

        $upQry1 = "update tbl_booking set booking_date=curdate(),booking_amount='" . $amt . "',booking_status='1' where user_id='" . $_SESSION["uid"] . "' and booking_status=0";

        $Con->query($upQry1);

        $upQry1 = "update tbl_cart set cart_status='1' where booking_id='" . $row["booking_id"] . "'";

        if ($Con->query($upQry1)) {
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

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

</head>

<body>

    <br><br><br>

    <div align="center">

        <h1>Cart</h1>

        <br>

        <form method="post">

            <table border="1" width="100%" cellpadding="10" cellspacing="2">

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

                $sel = "select * from tbl_booking b inner join tbl_cart c on c.booking_id=b.booking_id where b.user_id='" . $_SESSION["uid"] . "' and booking_status='0' and cart_status=0";

                $res = $Con->query($sel);

                while ($row = $res->fetch_assoc()) {

                    $selPr = "select * from tbl_product where product_id='" . $row["product_id"] . "'";

                    $respr = $Con->query($selPr);

                    if ($rowpr = $respr->fetch_assoc()) {

                        $selstock = "select sum(stock_qty) as stock from tbl_stock where product_id='" . $rowpr["product_id"] . "'";

                        $selstock1 = "select sum(cart_qty) as quantity from tbl_cart where product_id='" . $rowpr["product_id"] . "' and cart_status > '0'";

                        $chk = $Con->query($selstock1)->fetch_assoc();

                        $resst = $Con->query($selstock);

                        if ($rowst = $resst->fetch_assoc()) {

                            $i++;

                            $pr = $rowpr["product_price"];

                            $qty = $row["cart_qty"];

                            $tot = (float)$pr * (int)$qty;

                            $available_stock = (int)$rowst["stock"] - (int)$chk["quantity"];

                            if ($available_stock < $qty) {
                                $available_stock = $qty;
                            }

                ?>

                            <tr class="product">

                                <td>

                                    <?php echo $i; ?>

                                </td>

                                <td class="product-details">

                                    <b>
                                        <?php echo $rowpr["product_name"]; ?>
                                    </b>

                                    <p>
                                        <?php echo $rowpr["product_description"]; ?>
                                    </p>

                                </td>

                                <td class="product-image">

                                    <img src="../Assets/Files/User/Photo/<?php echo $rowpr["product_photo"]; ?>" width="80">

                                </td>

                                <td class="product-price">

                                    <?php echo $pr; ?>

                                </td>

                                <td class="product-quantity">

                                    <input
                                        type="number"
                                        id="<?php echo $row["cart_id"]; ?>"
                                        value="<?php echo $qty; ?>"
                                        min="1"
                                        max="<?php echo $available_stock; ?>"
                                    >

                                </td>

                                <td class="product-line-price">

                                    <?php echo number_format($tot, 2, '.', ''); ?>

                                </td>

                                <td class="product-removal">

                                    <button type="button" class="remove-product" value="<?php echo $row["cart_id"]; ?>">

                                        Remove

                                    </button>

                                </td>

                            </tr>

                <?php

                        }
                    }
                }

                ?>

                <tr>

                    <th colspan="5" align="right">

                        Grand Total

                    </th>

                    <th>

                        <span id="cart-total">0.00</span>

                        <input type="hidden" id="cart-totalamt" name="carttotalamt" value="0">

                    </th>

                    <th>

                        <button type="submit" name="btn_checkout" class="checkout">

                            Checkout

                        </button>

                    </th>

                </tr>

            </table>

        </form>

    </div>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

    <script>

        var fadeTime = 300;


        // Calculate Grand Total

        function recalculateCart() {

            var subtotal = 0;

            $(".product").each(function() {

                var linePrice = parseFloat(
                    $(this).children(".product-line-price").text()
                );

                if (!isNaN(linePrice)) {

                    subtotal = subtotal + linePrice;

                }

            });

            $("#cart-total").text(subtotal.toFixed(2));

            $("#cart-totalamt").val(subtotal.toFixed(2));

            if (subtotal == 0) {

                $(".checkout").hide();

            }
            else {

                $(".checkout").show();

            }

        }


        // Quantity Update

        $(".product-quantity input").change(function() {

            var max = parseInt($(this).attr("max"));

            var min = parseInt($(this).attr("min"));

            var qty = parseInt(this.value);

            if (isNaN(qty) || qty < min) {

                qty = min;

                this.value = min;

            }

            if (qty > max) {

                qty = max;

                this.value = max;

            }

            $.ajax({

                url: "../Assets/AjaxPages/AjaxCart.php?action=Update&id=" + this.id + "&qty=" + qty

            });

            updateQuantity(this);

        });


        // Update Quantity and Product Total

        function updateQuantity(quantityInput) {

            var productRow = $(quantityInput).closest(".product");

            var price = parseFloat(
                productRow.children(".product-price").text()
            );

            var quantity = parseInt($(quantityInput).val());

            var linePrice = price * quantity;

            productRow.children(".product-line-price").text(linePrice.toFixed(2));

            recalculateCart();

        }


        // Remove Product

        $(".product-removal button").click(function() {

            var button = this;

            $.ajax({

                url: "../Assets/AjaxPages/AjaxCart.php?action=Delete&id=" + button.value,

                success: function() {

                    removeItem(button);

                }

            });

        });


        // Remove Item From Table

        function removeItem(removeButton) {

            var productRow = $(removeButton).closest(".product");

            productRow.remove();

            recalculateCart();

        }


        // Calculate Total When Page Loads

        $(document).ready(function() {

            recalculateCart();

        });

    </script>

</body>

</html>
