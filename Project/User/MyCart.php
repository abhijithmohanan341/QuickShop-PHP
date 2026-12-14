<?php
session_start();
include("../Assets/Connection/Connection.php");

if (isset($_POST["btn_checkout"])) {
    $amt = $_POST["carttotalamt"];

    $sel = "select * from tbl_booking where user_id='" . $_SESSION["uid"] . "' and booking_status='0'";
    $res = $Con->query($sel);
    $row = $res->fetch_assoc();

    $_SESSION["bid"] = $row["booking_id"];

    $up = "update tbl_booking set booking_date=curdate(), booking_amount='$amt', booking_status='1' where booking_id='" . $row["booking_id"] . "'";
    $Con->query($up);

    $up = "update tbl_cart set cart_status='1' where booking_id='" . $row["booking_id"] . "'";
    $Con->query($up);

?>
    <script>
        window.location = "Payment.php";
    </script>
<?php
}
?>

<html>

<head>
    <title>Cart</title>
</head>

<body>

    <h2 align="center">My Cart</h2>

    <form method="post">

        <table border="1" width="100%">
            <tr>
                <th>Sl No</th>
                <th>Product</th>
                <th>Photo</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            <?php
            $total = 0;
            $i=0;

            $sel = "select * from tbl_booking b 
            inner join tbl_cart c on b.booking_id=c.booking_id
            inner join tbl_product p on c.product_id=p.product_id
            where b.user_id='" . $_SESSION["uid"] . "' 
            and b.booking_status='0' and c.cart_status='0'";

            $res = $Con->query($sel);

            while ($row = $res->fetch_assoc()) {
                $price = $row["product_price"];
                $qty = $row["cart_qty"];
                $subtotal = $price * $qty;
                $total = $total + $subtotal;

            $i++;
            ?>

                <tr id="row<?php echo $row["cart_id"]; ?>">

                    <td><?php echo $i ?></td>
                    <td><?php echo $row["product_name"]; ?></td>

                    <td>
                        <img src="../Assets/Files/User/Photo/<?php echo $row["product_photo"]; ?>" width="80">
                    </td>

                    <td class="price"><?php echo $price; ?></td>

                    <td>
                        <input type="number" class="qty"
                            id="<?php echo $row["cart_id"]; ?>"
                            value="<?php echo $qty; ?>" min="1">
                    </td>

                    <td class="subtotal"><?php echo $subtotal; ?></td>

                    <td>
                        <button type="button" onclick="deleteCart(<?php echo $row["cart_id"]; ?>)">
                            Remove
                        </button>
                    </td>
                </tr>

            <?php
            }
            ?>

            <tr>
                <th colspan="4">Grand Total</th>
                <th id="grandtotal"><?php echo $total; ?></th>
                <th>
                    <input type="hidden" name="carttotalamt" id="carttotalamt" value="<?php echo $total; ?>">
                    <button type="submit" name="btn_checkout">Checkout</button>
                </th>
            </tr>

        </table>
    </form>

    <script src="../Assets/JQ/jQuery.js"></script>

    <script>
        $(".qty").change(function() {
            var id = $(this).attr("id");
            var qty = $(this).val();

            var row = $(this).closest("tr");
            var price = row.find(".price").text();

            var subtotal = price * qty;

            row.find(".subtotal").text(subtotal);

            var total = 0;

            $(".subtotal").each(function() {
                total = total + Number($(this).text());
            });

            $("#grandtotal").text(total);
            $("#carttotalamt").val(total);

            $.ajax({
                url: "../Assets/AjaxPages/AjaxCart.php?action=Update&id=" + id + "&qty=" + qty,
                success: function() {}
            });
        });

        function deleteCart(id) {
            $.ajax({
                url: "../Assets/AjaxPages/AjaxCart.php?action=Delete&id=" + id,
                success: function() {
                    $("#row" + id).remove();

                    var total = 0;

                    $(".subtotal").each(function() {
                        total = total + Number($(this).text());
                    });

                    $("#grandtotal").text(total);
                    $("#carttotalamt").val(total);
                }
            });
        }
    </script>

</body>

</html>