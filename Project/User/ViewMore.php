<?php
include("../Assets/Connection/Connection.php");
session_start();

if (!isset($_GET['pid'])) {
    echo "Product Not Found";
    exit();
}

$pid = $_GET['pid'];

$selProduct = "SELECT * FROM tbl_product p 
               INNER JOIN tbl_subcategory s ON p.subcategory_id=s.subcategory_id 
               INNER JOIN tbl_category c ON c.category_id=s.category_id
               INNER JOIN tbl_shop sh ON p.shop_id=sh.shop_id
               INNER JOIN tbl_place pl ON sh.place_id=pl.place_id
               INNER JOIN tbl_district d ON pl.district_id=d.district_id
               WHERE p.product_id='" . $pid . "'";
$resProduct = $Con->query($selProduct);
$dataProduct = $resProduct->fetch_assoc();

$selstock = "SELECT sum(stock_qty) as stock FROM tbl_stock WHERE product_id='" . $pid . "'";
$selstock1 = "SELECT sum(cart_qty) as cart_qty FROM tbl_cart WHERE product_id='" . $pid . "' AND cart_status > 0";
$stockRes = $Con->query($selstock)->fetch_assoc();
$cartRes = $Con->query($selstock1)->fetch_assoc();

$totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
$totalCart = $cartRes['cart_qty'] ? $cartRes['cart_qty'] : 0;
$remaining = $totalStock - $totalCart;

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Product Details</title>
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    xintegrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
</head>
<body>
<h3><?php echo $dataProduct['product_name']; ?></h3>
<table border="1" cellpadding="10">
    <tr>
        <td valign="top">
            <img src="../Assets/Files/Product/Photo/<?php echo $dataProduct['product_photo']; ?>" width="300" id="main_image" /><br />
            <h4>Gallery</h4>
            <?php
            $selGallery = "SELECT * FROM tbl_gallery WHERE product_id='" . $pid . "'";
            $resGallery = $Con->query($selGallery);
            while ($dataGallery = $resGallery->fetch_assoc()) {
            ?>
                <img src="../Assets/Files/Product/Gallery/<?php echo $dataGallery['gallery_image']; ?>" width="80" style="cursor:pointer;" onclick="changeImage(this.src)" />
            <?php } ?>
        </td>
        <td valign="top">
            <h4>Description</h4>
            <p><?php echo $dataProduct['product_description']; ?></p>
            <h4>Price: <?php echo $dataProduct['product_price']; ?> ₹</h4>
            <h4>Category: <?php echo $dataProduct['category_name']; ?> -> <?php echo $dataProduct['subcategory_name']; ?></h4>
            <hr>
            <h4>Sold By:</h4>
            <p>
                <strong><?php echo $dataProduct['shop_name']; ?></strong><br>
                <?php echo $dataProduct['place_name']; ?>, <?php echo $dataProduct['district_name']; ?><br>
                Contact: <?php echo $dataProduct['shop_contact']; ?>
            </p>
            <hr>
            <?php if ($remaining > 0) { ?>
                <a href="#" onclick="AddtoCart(<?php echo $dataProduct['product_id'] ?>)">Add To Cart</a>
            <?php } else { ?>
                <span style="color:red;">Out of Stock</span>
            <?php } ?>
        </td>
    </tr>
</table>

<h3>Ratings and Reviews</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>User</th>
        <th>Rating</th>
        <th>Review</th>
        <th>Date</th>
    </tr>
    <?php
    $selRating = "SELECT * FROM tbl_rating r INNER JOIN tbl_user u ON r.user_id=u.user_id WHERE r.product_id='" . $pid . "'";
    $resRating = $Con->query($selRating);
    if($resRating->num_rows>0)
    {
    while ($dataRating = $resRating->fetch_assoc()) {
    ?>
    <tr>
        <td><?php echo $dataRating['user_name']; ?></td>
        <td>
            <?php
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $dataRating['rating_data']) {
                    echo '<i class="fas fa-star" style="color:#FC3"></i>';
                } else {
                    echo '<i class="fas fa-star" style="color:#999"></i>';
                }
            }
            ?>
        </td>
        <td><?php echo $dataRating['rating_content']; ?></td>
        <td><?php echo $dataRating['rating_datetime']; ?></td>
    </tr>
    <?php
    }
    }
    else{
        echo "<tr><td colspan='4' align='center'>No Reviews Yet</td></tr>";
    }
    ?>
</table>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function AddtoCart(pid) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,
            success: function(result) {
                alert(result);
            }
        });
    }
    function changeImage(src) {
        document.getElementById('main_image').src = src;
    }
</script>
</body>
</html>
