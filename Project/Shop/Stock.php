<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btnsave"])) {
    $quantity = $_POST["txtqty"];
    $insQry = "INSERT INTO tbl_stock(stock_date, stock_qty, product_id) VALUES (curdate(), '" . $quantity . "', '" . $_GET["pid"] . "')";
    if ($Con->query($insQry)) {
?>
        <script>
            alert('Stock Added Successfully');
            window.location = 'Stock.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
    <?php
    }
}

if (isset($_GET["did"])) {
    $id = $_GET["did"];
    $delQry = "DELETE FROM tbl_stock WHERE stock_id='" . $id . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert('Stock Entry Deleted');
            window.location = 'Stock.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
<?php
    }
}

$productId = $_GET["pid"];

$selTotalStock = "SELECT SUM(stock_qty) as total_stock FROM tbl_stock WHERE product_id='" . $productId . "'";
$resTotalStock = $Con->query($selTotalStock);
$dataTotalStock = $resTotalStock->fetch_assoc();
$totalStockAdded = $dataTotalStock['total_stock'] ? $dataTotalStock['total_stock'] : 0;

$selTotalSold = "SELECT SUM(cart_qty) as total_sold FROM tbl_cart WHERE product_id='" . $productId . "' AND cart_status > 0";
$resTotalSold = $Con->query($selTotalSold);
$dataTotalSold = $resTotalSold->fetch_assoc();
$totalStockSold = $dataTotalSold['total_sold'] ? $dataTotalSold['total_sold'] : 0;

$remainingStock = $totalStockAdded - $totalStockSold;
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Manage Stock</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <h3 align="center">Manage Stock</h3>
  <table border="1" align="center" cellpadding="5">
    <tr>
      <td>Quantity</td>
      <td><input type="number" name="txtqty" id="txtqty" required autocomplete="off" /></td>
    </tr>
    <tr>
      <td align="center" colspan="2">
        <input type="submit" name="btnsave" id="btnsubmit" value="Add Stock" />
      </td>
    </tr>
  </table>
  <br />
  <h3 align="center">Stock Summary</h3>
  <table border="1" align="center" cellpadding="5">
      <tr>
          <td><strong>Total Stock Added</strong></td>
          <td><?php echo $totalStockAdded; ?></td>
      </tr>
      <tr>
          <td><strong>Total Stock Sold</strong></td>
          <td><?php echo $totalStockSold; ?></td>
      </tr>
      <tr>
          <td><strong>Remaining Stock</strong></td>
          <td><?php echo $remainingStock; ?></td>
      </tr>
  </table>
  <br />
  <h3 align="center">Stock History</h3>
  <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_stock WHERE product_id='" . $_GET["pid"] . "' ORDER BY stock_date DESC";
    $res = $Con->query($selQry);
    if ($res->num_rows > 0) {
  ?>
  <table border="1" align="center" cellpadding="5">
    <tr>
      <th>Sl no</th>
      <th>Date</th>
      <th>Quantity</th>
      <th>Action</th>
    </tr>
    <?php
    while ($row = $res->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row["stock_date"]; ?></td>
      <td><?php echo $row["stock_qty"]; ?></td>
      <td><a href="Stock.php?did=<?php echo $row["stock_id"]; ?>&pid=<?php echo $_GET["pid"]; ?>" onclick="return confirm('Are you sure you want to delete this stock entry?');">Delete</a></td>
    </tr>
    <?php
    }
    ?>
  </table>
  <?php
    } else {
  ?>
    <h4 align='center'>No Stock History Found</h4>
  <?php
    }
  ?>
</form>
</body>
</html>
