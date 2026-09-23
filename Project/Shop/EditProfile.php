<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $upQry = "UPDATE tbl_shop SET shop_name='" . $name . "', shop_email='" . $email . "', shop_contact='" . $contact . "', shop_address='" . $address . "' 
              WHERE shop_id='" . $_SESSION['sid'] . "'";

    if ($Con->query($upQry)) {
?>
        <script>
            alert("Profile Updated Successfully");
            window.location = "MyProfile.php";
        </script>
<?php
    }
}

$selQry = "SELECT * FROM tbl_shop WHERE shop_id='" . $_SESSION["sid"] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
</head>
<body>
<h3>Edit Profile</h3>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" id="txt_name" value="<?php echo $data['shop_name'] ?>" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="email" name="txt_email" id="txt_email" value="<?php echo $data['shop_email'] ?>" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['shop_contact'] ?>" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txt_address" id="txt_address" cols="30" rows="4" required><?php echo $data['shop_address'] ?></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Update" />
        <input name="btn_reset" type="reset" id="btn_reset" value="Reset" />
      </td>
    </tr>
  </table>
  
</form>
</body>
</html>
