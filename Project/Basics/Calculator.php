<?php
$result="";
if(isset($_POST['btn_Add']))
{
$num1 = ($_POST['txt_num1']);
$num2 = ($_POST['txt_num2']);

 $result=$num1+$num2;
	}

if(isset($_POST['btn_Sub']))
{
$num1 = ($_POST['txt_num1']);
$num2 = ($_POST['txt_num2']);

 $result=$num1-$num2;
	}
if(isset($_POST['btn_mult']))
{
$num1 = ($_POST['txt_num1']);
$num2 = ($_POST['txt_num2']);

 $result=$num1*$num2;
	}
if(isset($_POST['btn_Div']))
{
$num1 = ($_POST['txt_num1']);
$num2 = ($_POST['txt_num2']);

 $result=$num1/$num2;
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
      <td>num2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num2" id="txt_num2" /></td>
    </tr>
    <tr>
      <td colspan="2"><input type="submit" name="btn_Add" id="btn_Add" value="Add" />
      <input type="submit" name="btn_Sub" id="btn_Sub" value="Sub" />
      <input type="submit" name="btn_mult" id="btn_mult" value="Mult" />
      <input type="submit" name="btn_Div" id="btn_Div" value="Div" /></td>
    </tr>
    <tr>
      <td>Result</td>
      <td><?php echo $result ?></td>
    </tr>
  </table>
</form>
</body>
</html>