<?php
include("../Assets/Connection/Connection.php");

$subcategoryId = "";
$subcategoryName = "";
$categoryId = "";

if (isset($_POST['btn_submit'])) {
    $category = $_POST['sel_category'];
    $subcategory = $_POST['txt_subcategory'];
    $hiddenId = $_POST['txt_hidden'];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_subcategory SET subcategory_name='" . $subcategory . "', category_id='" . $category . "' WHERE subcategory_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("Subcategory Updated Successfully");
                window.location = "Subcategory.php";
            </script>
<?php
        }
    } else {
        $insQry = "INSERT INTO tbl_subcategory(subcategory_name, category_id) VALUES ('" . $subcategory . "','" . $category . "')";
        if ($Con->query($insQry)) {
?>
            <script>
                alert("Subcategory Inserted Successfully");
                window.location = "Subcategory.php";
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_subcategory WHERE subcategory_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("Subcategory Deleted Successfully");
            window.location = "Subcategory.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_subcategory WHERE subcategory_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $subcategoryId = $data['subcategory_id'];
    $subcategoryName = $data['subcategory_name'];
    $categoryId = $data['category_id'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Subcategory Management</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>Category</td>
      <td>
        <select name="sel_category" id="sel_category" required>
          <option value="">--Select Category--</option>
          <?php
          $selQryCat = "SELECT * FROM tbl_category";
          $rowCat = $Con->query($selQryCat);
          while ($dataCat = $rowCat->fetch_assoc()) {
          ?>
            <option <?php if ($categoryId == $dataCat['category_id']) { echo "selected"; } ?> value="<?php echo $dataCat['category_id'] ?>">
              <?php echo $dataCat['category_name'] ?>
            </option>
          <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Subcategory</td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $subcategoryId ?>" />
        <input type="text" name="txt_subcategory" id="txt_subcategory" value="<?php echo $subcategoryName ?>" required />
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
  <br />
  <table border="1" cellpadding="5">
    <tr>
      <th>SI.no</th>
      <th>Category</th>
      <th>Subcategory</th>
      <th>Action</th>
    </tr>
    <?php
    $selQry = "SELECT * FROM tbl_subcategory s INNER JOIN tbl_category c ON s.category_id=c.category_id";
    $i = 0;
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['category_name'] ?></td>
      <td><?php echo $data['subcategory_name'] ?></td>
      <td>
        <a href="Subcategory.php?did=<?php echo $data['subcategory_id'] ?>" onclick="return confirm('Are you sure you want to delete this subcategory?');">Delete</a> |
        <a href="Subcategory.php?eid=<?php echo $data['subcategory_id'] ?>">Edit</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
