<?php
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Users</title>
</head>
<body>
<h3>Registered Users</h3>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <th>SI.NO</th>
      <th>Name</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Address</th>
      <th>District</th>
      <th>Place</th>
      <th>Photo</th>
    </tr>
    <?php
    $selQry = "SELECT * FROM tbl_user u
               INNER JOIN tbl_place p ON u.place_id=p.place_id 
               INNER JOIN tbl_district d ON p.district_id =d.district_id";
    $i = 0;
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['user_name'] ?></td>
      <td><?php echo $data['user_email'] ?></td>
      <td><?php echo $data['user_contact'] ?></td>
      <td><?php echo $data['user_address'] ?></td>
      <td><?php echo $data['district_name'] ?></td>
      <td><?php echo $data['place_name'] ?></td>
      <td><img src="../Assets/Files/User/Photo/<?php echo $data['user_photo'] ?>" width="100" /></td>
    </tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
