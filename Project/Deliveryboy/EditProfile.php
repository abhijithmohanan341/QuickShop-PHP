<?php
include("../Assets/Connection/Connection.php");
session_start();	
	$SelQry="select * from tbl_delivaryboy where delivaryboy_id='".$_SESSION["did"]."'";
	
		$row=$Con->query($SelQry);
		$data=$row->fetch_assoc();
		
		if(isset($_POST["btn_submit"]))
		{
		$name=$_POST["txt_name"];
		$email=$_POST["txt_email"];
		$contact=$_POST["txt_contact"];
		$address=$_POST["txt_address"];
		
		$upQry="update tbl_delivaryboy set delivaryboy_name='".$name."',delivaryboy_email='".$email."',delivaryboy_contact='".$contact."',delivaryboy_address='".$address."' 
		where delivaryboy_id='".$_SESSION['did']."'";
		if($Con->query($upQry))
		{
			
			?>
		<script>
		alert("Data Update")
		window.location="EditProfile.php";
		</script>
			<?php 
		}
		}
		
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Edit Profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $data['delivaryboy_name']?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $data['delivaryboy_email']?>" /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['delivaryboy_contact']?>"/></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <textarea name="txt_address" id="txt_address" cols="45" rows="5" ><?php echo $data['delivaryboy_address']?></textarea></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="update" />
        <input name="btn_reset" type="reset" id="btn_reset" value="Reset" />
        <a href="EditProfile.php">Edit Profile|</a>
                  <a href="ChangePassword.php">Change Password</a></div></td>
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>