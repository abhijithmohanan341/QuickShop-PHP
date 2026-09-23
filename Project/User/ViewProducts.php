<?php
include("../Assets/Connection/Connection.php");
session_start();

// Get the maximum price from the database to set the slider's range
$maxPriceQry = "SELECT MAX(product_price) as max_price FROM tbl_product";
$maxPriceRes = $Con->query($maxPriceQry);
$maxPriceData = $maxPriceRes->fetch_assoc();
$maxPrice = $maxPriceData['max_price'] ? $maxPriceData['max_price'] : 100000; // Default to 100000 if no products exist
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Product List</title>
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    xintegrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
</head>
<body>
<h3>Product List</h3>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
        <td>
            <input type="text" name="txt_search" id="txt_search" placeholder="Search by Product Name" 
                   onkeyup="ajaxSearch()">
        </td>
        <td>
            <select name="sel_category" id="sel_category" 
                    onchange="getSubcategory(this.value); ajaxSearch()">
                <option value="">--Select Category--</option>
                <?php
                $catQry = "SELECT * FROM tbl_category";
                $catRes = $Con->query($catQry);
                while ($catData = $catRes->fetch_assoc()) {
                    echo "<option value='" . $catData['category_id'] . "'>" . $catData['category_name'] . "</option>";
                }
                ?>
            </select>
        </td>
        <td>
            <select name="sel_subcategory" id="sel_subcategory" 
                    onchange="ajaxSearch()">
                <option value="">--Select Subcategory--</option>
            </select>
        </td>
        <td>
            Price up to: <span id="price_range_value"><?php echo $maxPrice; ?></span> ₹<br>
            <input type="range" name="price_range" id="price_range" min="0" max="<?php echo $maxPrice; ?>" step="500" value="<?php echo $maxPrice; ?>" 
                   oninput="updatePriceValue(this.value); ajaxSearch()">
        </td>
        <td>
            <select name="sel_sort" id="sel_sort" 
                    onchange="ajaxSearch()">
                <option value="">--Sort By--</option>
                <option value="az">Name (A-Z)</option>
                <option value="za">Name (Z-A)</option>
                <option value="most_sold">Most Sold</option>
            </select>
        </td>
    </tr>
  </table>
  <br>
  <div id="product_list">
      <!-- Product data will be loaded here by AJAX -->
  </div>
</form>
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

  function getSubcategory(did) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxSubcategory.php?did=" + did,
        success: function(html) {
            $("#sel_subcategory").html(html);
        }
    });
  }

  function updatePriceValue(value) {
    document.getElementById('price_range_value').innerText = value;
  }

  function ajaxSearch() {

    var search=document.getElementById("txt_search").value
    var category=document.getElementById("sel_category").value
    var subcategory=document.getElementById("sel_subcategory").value
    var price=document.getElementById("price_range").value
    var sort=document.getElementById("sel_sort").value


    $.ajax({
        url: "../Assets/AjaxPages/AjaxSearchProduct.php",
        data: {
            search: search,
            category: category,
            subcategory: subcategory,
            price: price,
            sort: sort
        },
        success: function(response) {
            $("#product_list").html(response);
        }
    });
  }

  // Initial load of all products when the page is ready
  document.addEventListener('DOMContentLoaded', function() {
    ajaxSearch('', '', '', '<?php echo $maxPrice; ?>', '');
  });
</script>
</body>
</html>
