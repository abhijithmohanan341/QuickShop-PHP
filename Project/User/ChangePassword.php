<?php
session_start();
include("../Assets/connection/connection.php");

if(isset($_POST["btn_submit"]))
{
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];

    $selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
    $res = $Con->query($selQry);
    $data = $res->fetch_assoc();

    if($data['user_password'] == $currentPassword)
    {
        if($newPassword == $rePassword)
        {
            $upQry="UPDATE tbl_user SET user_password ='".$newPassword."' WHERE user_id='".$_SESSION['uid']."'";
            if($Con->query($upQry))
            {
?>
                <script>
                    alert("Password Updated Successfully");
                    window.location = "MyProfile.php";
                </script>
<?php 
            }
        }
        else
        {
?>
            <script>
                alert("The new passwords do not match.");
            </script>
<?php
        }
    }
    else
    {
?>
        <script>
            alert("The current password you entered is incorrect.");
        </script>
<?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
</head>
<body>
<h3>Change Password</h3>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>Current Password</td>
      <td><input type="password" name="txt_password" id="txt_password" required /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><input type="password" name="txt_newpassword" id="txt_newpassword" required /></td>
    </tr>
    <tr>
      <td>Confirm New Password</td>
      <td><input type="password" name="txt_repassword" id="txt_repassword" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Update Password" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>
