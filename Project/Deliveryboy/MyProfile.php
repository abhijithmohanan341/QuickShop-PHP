<?php
include("../Assets/connection/connection.php");
session_start();
 $SelQry="select * from tbl_delivaryboy s inner join tbl_place p on s.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where delivaryboy_id='".$_SESSION["did"]."'";
 
 
$row=$Con->query($SelQry);
$data=$row->fetch_assoc();
?>






<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="808" border="1">
  <tr>
      <td colspan="2"><div align="center"><img src="../Assets/Files/Delivaryboy/Photo/<?php echo $data['delivaryboy_photo'] ?>" width="150" height="150">
        </p>
      </div></td>
    </tr>
 
    <tr>
      <td width="356"></td>
    </tr>
    <tr>
      <td>Name</td>
       <td width="436">
      <?php echo $data["delivaryboy_name"]?></td>

    </tr>
    <tr>
      <td>Email</td>
     <td>
      <?php echo $data["delivaryboy_email"] ?></td>

    </tr>
    <tr>
      <td>Contact</td>
      <td>
      <?php echo $data["delivaryboy_contact"] ?> </td>
    </tr>
    <tr>
      <td>Address</td>
      <td>
      <?php echo $data["delivaryboy_address"] ?></td>
    </tr>
   
    <tr>
      <td>Place</td>
      <td>
      <?php echo $data["place_id"] ?></td>
    </tr>
  </table>
</form>
</body>
</html>