<?php
include("../Assets/Connection/Connection.php");

$placeId = "";
$placeName = "";
$districtId = "";

if (isset($_POST['btn_submit'])) {
    $district = $_POST["sel_district"];
    $placename = $_POST["txt_place"];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_place SET place_name='" . $placename . "', district_id='" . $district . "' WHERE place_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("Place Updated Successfully");
                window.location = "Place.php";
            </script>
<?php
        }
    } else {
        $insQry = "INSERT INTO tbl_place(place_name, district_id) VALUES ('" . $placename . "','" . $district . "')";
        if ($Con->query($insQry)) {
?>
            <script>
                alert("Place Inserted Successfully");
                window.location = "Place.php";
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("Deleted Successfully");
            window.location = "Place.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_place WHERE place_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $placeId = $data['place_id'];
    $placeName = $data['place_name'];
    $districtId = $data['district_id'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Place Management</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district" required>
          <option value="">--Select District--</option>
          <?php
          $selQryDist = "SELECT * FROM tbl_district";
          $rowDist = $Con->query($selQryDist);
          while ($dataDist = $rowDist->fetch_assoc()) {
          ?>
            <option <?php if ($districtId == $dataDist['district_id']) { echo "selected"; } ?> value="<?php echo $dataDist['district_id'] ?>">
              <?php echo $dataDist['district_name'] ?>
            </option>
          <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Place</td>
      <td>
        <input type="hidden" name="txt_hidden" value="<?php echo $placeId ?>" />
        <input type="text" name="txt_place" id="txt_place" value="<?php echo $placeName ?>" required />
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
      <th>SI.NO</th>
      <th>PLACE NAME</th>
      <th>DISTRICT NAME</th>
      <th>ACTION</th>
    </tr>
    <?php
    $selQry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id=d.district_id";
    $i = 0;
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['place_name'] ?></td>
      <td><?php echo $data['district_name'] ?></td>
      <td>
        <a href="Place.php?did=<?php echo $data['place_id'] ?>" onclick="return confirm('Are you sure you want to delete this place?');">Delete</a> |
        <a href="Place.php?eid=<?php echo $data['place_id'] ?>">Edit</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
