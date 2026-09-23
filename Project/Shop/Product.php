<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $description = $_POST['txt_description'];
    $price = $_POST['txt_price'];
    $subcategory = $_POST['sel_subcategory'];
    $shop_id = $_SESSION['sid'];

    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/Product/Photo/" . $photo);

    $insQry = "INSERT INTO tbl_product(product_name, product_description, product_price, subcategory_id, product_photo, shop_id) 
               VALUES ('" . $name . "','" . $description . "','" . $price . "','" . $subcategory . "','" . $photo . "','" . $shop_id . "')";

    if ($Con->query($insQry)) {
?>
        <script>
            alert("Product Added Successfully");
            window.location = "Product.php";
        </script>
    <?php
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_product WHERE product_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert("Product Deleted Successfully");
            window.location = "Product.php";
        </script>
<?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Product</title>
</head>
<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <h3>Add New Product</h3>
  <table border="1" cellpadding="5">
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" id="txt_name" required /></td>
    </tr>
    <tr>
      <td>Description</td>
      <td><textarea name="txt_description" id="txt_description" cols="30" rows="4" required></textarea></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><input type="file" name="file_photo" id="file_photo" required /></td>
    </tr>
    <tr>
      <td>Price</td>
      <td><input type="text" name="txt_price" id="txt_price" required pattern="[0-9]+(\.[0-9]{1,2})?" title="Enter a valid price" /></td>
    </tr>
    <tr>
      <td>Category</td>
      <td>
        <select name="sel_category" id="sel_category" onchange="getSubcategory(this.value)" required>
          <option value="">--Select Category--</option>
          <?php
          $selCatQry = "SELECT * FROM tbl_category";
          $rowCat = $Con->query($selCatQry);
          while ($dataCat = $rowCat->fetch_assoc()) {
          ?>
            <option value="<?php echo $dataCat['category_id'] ?>"><?php echo $dataCat['category_name'] ?></option>
          <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Subcategory</td>
      <td>
        <select name="sel_subcategory" id="sel_subcategory" required>
          <option value="">--Select Subcategory--</option>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Add Product" />
      </td>
    </tr>
  </table>
  <br />
  <h3>My Products</h3>
  <table border="1" cellpadding="5">
    <tr>
      <th>SI.NO</th>
      <th>Name</th>
      <th>Description</th>
      <th>Price</th>
      <th>Category</th>
      <th>Subcategory</th>
      <th>Photo</th>
      <th>Action</th>
    </tr>
    <?php
    $selQry = "SELECT * FROM tbl_product p
               INNER JOIN tbl_subcategory s ON p.subcategory_id=s.subcategory_id 
               INNER JOIN tbl_category c ON s.category_id=c.category_id 
               WHERE p.shop_id='" . $_SESSION['sid'] . "'";
    $i = 0;
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['product_name'] ?></td>
      <td><?php echo $data['product_description'] ?></td>
      <td><?php echo $data['product_price'] ?></td>
      <td><?php echo $data['category_name'] ?></td>
      <td><?php echo $data['subcategory_name'] ?></td>
      <td><img src="../Assets/Files/Product/Photo/<?php echo $data['product_photo'] ?>" width="100" /></td>
      <td>
        <a href="Product.php?did=<?php echo $data['product_id'] ?>" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a><br>
        <a href="Stock.php?pid=<?php echo $data['product_id'] ?>">Manage Stock</a><br>
        <a href="Gallery.php?pid=<?php echo $data['product_id'] ?>">Manage Gallery</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function getSubcategory(did) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxSubcategory.php?did=" + did,
            success: function(html) {
                $("#sel_subcategory").html(html);
            }
        });
    }
</script>
</html>
