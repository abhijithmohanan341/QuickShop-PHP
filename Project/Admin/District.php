<?php
include("../Assets/Connection/Connection.php");

$districtName = "";
$districtId = "";

if (isset($_POST['btn_submit'])) {
    $distName = $_POST['txt_districname'];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_district SET district_name='" . $distName . "' WHERE district_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("Update Successful");
                window.location = "District.php";
            </script>
<?php
        }
    } else {
        $inQry = "INSERT INTO tbl_district(district_name) VALUES ('" . $distName . "')";
        if ($Con->query($inQry)) {
?>
            <script>
                alert("District Inserted Successfully");
                window.location = "District.php";
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("District Deleted");
            window.location = "District.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_district WHERE district_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $districtName = $data["district_name"];
    $districtId = $data["district_id"];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>District Management</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>District Name</td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $districtId ?>">
        <input type="text" name="txt_districname" id="txt_districname" value="<?php echo $districtName ?>" required />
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
      <th>District</th>
      <th>Action</th>
    </tr>
    <?php
    $selQry = "SELECT * FROM tbl_district";
    $i = 0;
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['district_name'] ?></td>
      <td>
        <a href="District.php?did=<?php echo $data['district_id'] ?>" onclick="return confirm('Are you sure you want to delete this district?');">Delete</a> |
        <a href="District.php?eid=<?php echo $data['district_id'] ?>">Edit</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
