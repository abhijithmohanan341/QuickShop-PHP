<?php
include("../Assets/connection/connection.php");
session_start();

$selQry = "SELECT * FROM tbl_user u 
           INNER JOIN tbl_place p ON u.place_id=p.place_id 
           INNER JOIN tbl_district d ON p.district_id=d.district_id 
           WHERE user_id='" . $_SESSION["uid"] . "'";

$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
</head>
<body>
<h3>My Profile</h3>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table border="1" cellpadding="5">
    <tr>
      <td colspan="2" align="center">
        <img src="../Assets/Files/User/Photo/<?php echo $data['user_photo'] ?>" width="150" height="150">
      </td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $data["user_name"] ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data["user_email"] ?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $data["user_contact"] ?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $data["user_address"] ?></td>
    </tr>
    <tr>
      <td>District</td>
      <td><?php echo $data["district_name"] ?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $data["place_name"] ?></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <a href="EditeProfile.php">Edit Profile</a> |
      <a href="ChangePassword.php">Change Password</a>
      </td>
    </tr>
  </table>

</form>
</body>
</html>
