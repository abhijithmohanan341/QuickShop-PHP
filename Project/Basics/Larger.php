<?php
$Larger ="";
$Smaller =""; 
if(isset($_POST['btn_submit']))
{
$num1 = ($_POST['txt_num1']);
$num2 = ($_POST['txt_num2']);

 if($num1>$num2){
 $Larger =$num1;
 $Smaller =$num2;
 }
 else
{
	$Larger =$num2;
	$Smaller =$num1; 
	}
}
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Num1</td>
      <td><label for="txt_num1"></label>
      <input type="text" name="txt_num1" id="txt_num1" /></td>
    </tr>
    <tr>
      <td>Num2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num2" id="txt_num2" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
    <tr>
      <td>Larger</td>
      <td><?php echo $Larger?></td>
    </tr>
    <tr>
      <td>Smaller</td>
      <td><?php echo $Smaller?></td>
    </tr>
  </table>
</form>
</body>
</html>