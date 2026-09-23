<?php
include("../Assets/Connection/Connection.php");

$categoryName = "";
$categoryId = "";

if (isset($_POST['btn_submit'])) {
    $category = $_POST['txt_category'];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_category SET category_name='" . $category . "' WHERE category_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("Category Updated Successfully");
                window.location = "Category.php";
            </script>
<?php
        }
    } else {
        $inQry = "INSERT INTO tbl_category(category_name) VALUES ('" . $category . "')";
        if ($Con->query($inQry)) {
?>
            <script>
                alert("Category Inserted Successfully");
                window.location = "Category.php";
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_category WHERE category_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("Category Deleted");
            window.location = "Category.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_category WHERE category_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $categoryName = $data['category_name'];
    $categoryId = $data['category_id'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Category Management</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>Category</td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $categoryId ?>" />
        <input type="text" name="txt_category" id="txt_category" value="<?php echo $categoryName ?>" required />
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" name="btn_clear" id="btn_clear" value="Clear" />
      </td>
    </tr>
  </table>
  <br />
  <table border="1" cellpadding="5">
    <tr>
      <th>SI.no</th>
      <th>Category</th>
      <th>Action</th>
    </tr>
    <?php
    $selQry = "SELECT * FROM tbl_category";
    $i = 0;
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['category_name'] ?></td>
      <td>
        <a href="Category.php?did=<?php echo $data['category_id'] ?>" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a> |
        <a href="Category.php?eid=<?php echo $data['category_id'] ?>">Edit</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
