
<?php

include("../Assets/Connection/Connection.php");
session_start();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
</head>

<body>

    <h3 align="center">Product List</h3>

    <table border="1" align="center">

        <tr>
            <th>SlNo</th>
            <th>Product Name</th>
            <th>Photo</th>
            <th>Price</th>
            <th>Category</th>
            <th>Subcategory</th>
            <th>Action</th>
        </tr>

        <?php

        $i = 0;

        $sel = "select * from tbl_product p
                inner join tbl_subcategory s on p.subcategory_id=s.subcategory_id
                inner join tbl_category c on s.category_id=c.category_id";

        $res = $Con->query($sel);

        if ($res->num_rows > 0) {

            while ($row = $res->fetch_assoc()) {

                $i++;

                // Get Total Stock

                $selstock = "select sum(stock_qty) as stock from tbl_stock where product_id='" . $row["product_id"] . "'";

                $resstock = $Con->query($selstock);

                $rowstock = $resstock->fetch_assoc();


                // Get Sold Quantity

                $selsold = "select sum(cart_qty) as sold from tbl_cart where product_id='" . $row["product_id"] . "' and cart_status>0";

                $ressold = $Con->query($selsold);

                $rowsold = $ressold->fetch_assoc();


                // Calculate Available Stock

                $stock = (int)$rowstock["stock"] - (int)$rowsold["sold"];

                ?>

                <tr>

                    <td>
                        <?php echo $i; ?>
                    </td>

                    <td>
                        <?php echo $row["product_name"]; ?>
                    </td>

                    <td align="center">
                        <img src="../Assets/Files/Product/Photo/<?php echo $row["product_photo"]; ?>" width="80" height="80">
                    </td>

                    <td>
                        <?php echo $row["product_price"]; ?> ₹
                    </td>

                    <td>
                        <?php echo $row["category_name"]; ?>
                    </td>

                    <td>
                        <?php echo $row["subcategory_name"]; ?>
                    </td>

                    <td align="center">

                        <?php

                        if ($stock > 0) {

                        ?>

                            <button type="button" onclick="AddtoCart(<?php echo $row["product_id"]; ?>)">
                                Add To Cart
                            </button>

                        <?php

                        }
                        else {

                        ?>

                            <button type="button" disabled>
                                Out Of Stock
                            </button>

                        <?php

                        }

                        ?>

                    </td>

                </tr>

                <?php

            }

        }
        else {

            ?>

            <tr>
                <td colspan="7" align="center">
                    No Products Found
                </td>
            </tr>

            <?php

        }

        ?>

    </table>


    <script src="../Assets/JQ/jQuery.js"></script>

    <script>

        function AddtoCart(pid) {

            $.ajax({

                url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,

                success: function(response) {

                    alert(response);

                }

            });

        }

    </script>

</body>
</html>
