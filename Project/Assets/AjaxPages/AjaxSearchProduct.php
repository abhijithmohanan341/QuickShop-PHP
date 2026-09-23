<?php
include("../Connection/Connection.php");
session_start();

$selQry = "SELECT *
           FROM tbl_product p 
           INNER JOIN tbl_subcategory s ON p.subcategory_id=s.subcategory_id 
           INNER JOIN tbl_category c ON c.category_id=s.category_id
           WHERE 1=1";

if (!empty($_GET['search'])) {
    $selQry .= " AND p.product_name LIKE '%" . $_GET['search'] . "%'";
}
if (!empty($_GET['category'])) {
    $selQry .= " AND c.category_id = '" . $_GET['category'] . "'";
}
if (!empty($_GET['subcategory'])) {
    $selQry .= " AND s.subcategory_id = '" . $_GET['subcategory'] . "'";
}
if (!empty($_GET['price'])) {
    $selQry .= " AND p.product_price <= '" . $_GET['price'] . "'";
}

if (isset($_GET['sort'])) {
    if ($_GET['sort'] == "az") {
        $selQry .= " ORDER BY p.product_name ASC";
    } else if ($_GET['sort'] == "za") {
        $selQry .= " ORDER BY p.product_name DESC";
    }
}

$ro = $Con->query($selQry);
$products = array();
while($data = $ro->fetch_assoc()){
    $products[] = $data;
}

if (isset($_POST['sort']) && $_POST['sort'] == "most_sold") {
    foreach ($products as $key => $row) {
        $selstock1 = "SELECT sum(cart_qty) as cart_qty FROM tbl_cart WHERE product_id='" . $row["product_id"] . "' AND cart_status > 0";
        $cartRes = $Con->query($selstock1)->fetch_assoc();
        $products[$key]['total_sold'] = $cartRes['cart_qty'] ? $cartRes['cart_qty'] : 0;
    }
    
    usort($products, function($a, $b) {
        return $b['total_sold'] <=> $a['total_sold'];
    });
}


if (count($products) > 0) {
?>
<table border="1" cellpadding="5">
    <tr>
      <th>SlNo</th>
      <th>Product Name</th>
      <th>Photo</th>
      <th>Price</th>
      <th>Category</th>
      <th>Subcategory</th>
      <th>Rating</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    foreach ($products as $data) {
        $i++;
        
        $selstock = "SELECT sum(stock_qty) as stock FROM tbl_stock WHERE product_id='" . $data["product_id"] . "'";
        $selstock1 = "SELECT sum(cart_qty) as cart_qty FROM tbl_cart WHERE product_id='" . $data["product_id"] . "' AND cart_status > 0";
        $stockRes = $Con->query($selstock)->fetch_assoc();
        $cartRes = $Con->query($selstock1)->fetch_assoc();

        $totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
        $totalCart = $cartRes['cart_qty'] ? $cartRes['cart_qty'] : 0;
        $remaining = $totalStock - $totalCart;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['product_name'] ?></td>
      <td><img src="../Assets/Files/Product/Photo/<?php echo $data['product_photo'] ?>" width="50" height="50"/></td>
      <td><?php echo $data['product_price'] ?> ₹</td>
      <td><?php echo $data['category_name'] ?></td>
      <td><?php echo $data['subcategory_name'] ?></td>
      <td>
        <?php
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE product_id = '" . $data["product_id"] . "'";
        $result = $Con->query($query)->fetch_assoc();
        if($result['count_rate']>0)
        {
            $average_rating = $result['avg_rate'];
            $total_review = $result['count_rate'];
        }
        ?>
        <p align="center" style="color:#F96; font-size:20px; margin: 0;">
          <?php
            $full_stars = floor($average_rating);
            $decimal_part = $average_rating - $full_stars;
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) { echo '<i class="fas fa-star" style="color:#FC3"></i>'; }
                else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { echo '<i class="fas fa-star-half-alt" style="color:#FC3"></i>'; }
                else { echo '<i class="far fa-star" style="color:#999"></i>'; }
            }
          ?>
        </p>
        <div style="text-align:center; font-size:12px; color:#555;">
            <?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?>
        </div>
      </td>
      <td align="center">
        <a href="ViewMore.php?pid=<?php echo $data['product_id'] ?>">View Details</a><br>
        <?php if ($remaining > 0) { ?>
          <a href="#" onclick="AddtoCart(<?php echo $data['product_id'] ?>)">Add To Cart</a>
        <?php } else { ?>
          <span style="color:red;">Out of Stock</span>
        <?php } ?>
      </td>
    </tr>
    <?php
    }
    ?>
</table>
<?php
} else {
    echo "<h4 align='center'>No Products Found</h4>";
}
?>
