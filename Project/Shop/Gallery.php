<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_add"])) {
    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/Product/Gallery/" . $photo);

    $insQry = "INSERT INTO tbl_gallery(gallery_image, product_id) VALUES ('" . $photo . "','" . $_GET["pid"] . "')";
    if ($Con->query($insQry)) {
?>
        <script>
            alert('Image Added to Gallery');
            window.location = 'Gallery.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
    <?php
    }
}

if (isset($_GET["did"])) {
    $delQry = "DELETE FROM tbl_gallery WHERE gallery_id='" . $_GET["did"] . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert('Image Removed from Gallery');
            window.location = 'Gallery.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
<?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Manage Gallery</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
  <h3 align="center">Manage Product Gallery</h3>
  <table border="1" align="center" cellpadding="5">
    <tr>
      <td>Image</td>
      <td><input type="file" name="file_photo" id="file_photo" required /></td>
    </tr>
    <tr>
      <td align="center" colspan="2">
        <input type="submit" name="btn_add" id="btn_add" value="Add Image" />
      </td>
    </tr>
  </table>
  <br />
  <h3 align="center">Product Images</h3>
  <table border="1" align="center" cellpadding="5">
    <tr>
      <th>Sl no</th>
      <th>Image</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selQry = "SELECT * FROM tbl_gallery WHERE product_id='" . $_GET["pid"] . "'";
    $res = $Con->query($selQry);
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $i++;
    ?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><img src="../Assets/Files/Product/Gallery/<?php echo $row["gallery_image"]; ?>" width="120" /></td>
      <td><a href="Gallery.php?did=<?php echo $row["gallery_id"]; ?>&pid=<?php echo $_GET["pid"]; ?>" onclick="return confirm('Are you sure you want to delete this image?');">Delete</a></td>
    </tr>
    <?php
        }
    } else {
    ?>
    <tr>
        <td colspan="3" align="center">No Images Found in Gallery</td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
