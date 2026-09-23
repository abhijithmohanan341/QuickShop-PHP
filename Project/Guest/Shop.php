<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    $place = $_POST['sel_place'];
    $password = $_POST['txt_password'];
    $re_password = $_POST['txt_repass'];

    $logo = $_FILES["file_logo"]["name"];
    $path_logo = $_FILES["file_logo"]["tmp_name"];
    move_uploaded_file($path_logo, "../Assets/Files/Shop/Logo/" . $logo);

    $proof = $_FILES["file_proof"]["name"];
    $path_proof = $_FILES["file_proof"]["tmp_name"];
    move_uploaded_file($path_proof, "../Assets/Files/Shop/Proof/" . $proof);

    if ($password == $re_password) {
        $selQry = "SELECT * FROM tbl_shop WHERE shop_email = '" . $email . "'";
        $res = $Con->query($selQry);
        if ($res->num_rows > 0) {
?>
            <script>
                alert("This email address is already registered.");
            </script>
        <?php
        } else {
            $insQry = "INSERT INTO tbl_shop(shop_name, shop_email, shop_contact, shop_address, place_id, shop_password, shop_logo, shop_proof) 
                       VALUES ('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $place . "','" . $password . "','" . $logo . "','" . $proof . "')";
            if ($Con->query($insQry)) {
        ?>
                <script>
                    alert("Registration Successful. Please wait for admin verification.");
                    window.location = "Shop.php";
                </script>
            <?php
            }
        }
    } else {
        ?>
        <script>
            alert("Passwords do not match.");
        </script>
<?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Shop Registration</title>
</head>
<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table border="1" cellpadding="5">
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" id="txt_name" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="email" name="txt_email" id="txt_email" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" id="txt_contact" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txt_address" id="txt_address" cols="30" rows="4" required></textarea></td>
    </tr>
    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required>
          <option value="">--Select District--</option>
          <?php
          $selQryDist = "SELECT * FROM tbl_district";
          $rowDist = $Con->query($selQryDist);
          while ($dataDist = $rowDist->fetch_assoc()) {
          ?>
            <option value="<?php echo $dataDist['district_id'] ?>"><?php echo $dataDist['district_name'] ?></option>
          <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Place</td>
      <td>
        <select name="sel_place" id="sel_place" required>
          <option value="">--Select Place--</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>Logo</td>
      <td><input type="file" name="file_logo" id="file_logo" required /></td>
    </tr>
    <tr>
      <td>Proof</td>
      <td><input type="file" name="file_proof" id="file_proof" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="txt_password" id="txt_password" required /></td>
    </tr>
    <tr>
      <td>Confirm Password</td>
      <td><input type="password" name="txt_repass" id="txt_repass" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" name="btn_reset" id="btn_reset" value="Cancel" />
      </td>
    </tr>
  </table>
</form>
</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function getPlace(did) {
        $.ajax({
            url: "../Assets/Ajaxpages/AjaxPlace.php?did=" + did,
            success: function(html) {
                $("#sel_place").html(html);
            }
        });
    }
</script>
</html>
