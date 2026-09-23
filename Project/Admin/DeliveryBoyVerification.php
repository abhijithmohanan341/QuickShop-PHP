<?php
include("../Assets/Connection/Connection.php");

if (isset($_GET['aid'])) {
    $upQry = "UPDATE tbl_deliveryboy SET deliveryboy_status=1 WHERE deliveryboy_id='" . $_GET['aid'] . "'";
    if ($Con->query($upQry)) {
       $deliveryboyData = $Con->query("SELECT * FROM tbl_deliveryboy WHERE deliveryboy_id='" .  $_GET['aid'] . "'")->fetch_assoc();
        $email = $deliveryboyData['deliveryboy_email'];
        $name = $deliveryboyData['deliveryboy_name'];

        $subject = "Account Verified";
        $body = "Hello " . $name . ",<br>Congratulations! Your account has been verified by our team. You can now log in and start selling your products.<br><br>Thank you,<br>Your Company Name";

        sendMail($email, $subject, $body); 
?>
        <script>
            alert("Verification Successful");
            window.location = "DeliveryBoyVerification.php";
        </script>
<?php
    }
}

if (isset($_GET['rid'])) {
    $upQry = "UPDATE tbl_deliveryboy SET deliveryboy_status=2 WHERE deliveryboy_id='" . $_GET['rid'] . "'";
    if ($Con->query($upQry)) {
       $deliveryboyData = $Con->query("SELECT * FROM tbl_deliveryboy WHERE deliveryboy_id='" . $_GET['aid'] . "'")->fetch_assoc();
        $email = $deliveryboyData['deliveryboy_email'];
        $name = $deliveryboyData['deliveryboy_name'];

        $subject = "Account Rejected";
        $body = "Hello " . $name . ",<br>We regret to inform you that your account verification has been rejected. Please contact support for more information.<br><br>Thank you,<br>Your Company Name";

        sendMail($email, $subject, $body); 
?>
        <script>
            alert("Verification Rejected");
            window.location = "DeliveryBoyVerification.php";
        </script>
<?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Delivery Boy Verification</title>
</head>
<body>

<h3>Pending Verifications</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>SI.NO</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Address</th>
    <th>Photo</th>
    <th>Proof</th>
    <th>District</th>
    <th>Place</th>
    <th>Action</th>
  </tr>
  <?php
  $selQry = "SELECT * FROM tbl_deliveryboy u
             INNER JOIN tbl_place p ON u.place_id=p.place_id 
             INNER JOIN tbl_district d ON p.district_id=d.district_id 
             WHERE u.deliveryboy_status=0";
  $i = 0;
  $row = $Con->query($selQry);
  while ($data = $row->fetch_assoc()) {
      $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['deliveryboy_name'] ?></td>
    <td><?php echo $data['deliveryboy_email'] ?></td>
    <td><?php echo $data['deliveryboy_contact'] ?></td>
    <td><?php echo $data['deliveryboy_address'] ?></td>
    <td><img src="../Assets/Files/Deliveryboy/Photo/<?php echo $data['deliveryboy_photo'] ?>" width="100" /></td>
    <td><img src="../Assets/Files/Deliveryboy/Proof/<?php echo $data['deliveryboy_proof'] ?>" width="100" /></td>
    <td><?php echo $data['district_name'] ?></td>
    <td><?php echo $data['place_name'] ?></td>
    <td>
      <a href="DeliveryBoyVerification.php?aid=<?php echo $data['deliveryboy_id'] ?>">Accept</a> |
      <a href="DeliveryBoyVerification.php?rid=<?php echo $data['deliveryboy_id'] ?>">Reject</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>

<h3>Accepted Delivery Boys</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>SI.NO</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Address</th>
    <th>Photo</th>
    <th>Proof</th>
    <th>District</th>
    <th>Place</th>
  </tr>
  <?php
  $selQryAccepted = "SELECT * FROM tbl_deliveryboy u
                     INNER JOIN tbl_place p ON u.place_id=p.place_id 
                     INNER JOIN tbl_district d ON p.district_id=d.district_id 
                     WHERE u.deliveryboy_status=1";
  $j = 0;
  $rowAccepted = $Con->query($selQryAccepted);
  while ($dataAccepted = $rowAccepted->fetch_assoc()) {
      $j++;
  ?>
  <tr>
    <td><?php echo $j ?></td>
    <td><?php echo $dataAccepted['deliveryboy_name'] ?></td>
    <td><?php echo $dataAccepted['deliveryboy_email'] ?></td>
    <td><?php echo $dataAccepted['deliveryboy_contact'] ?></td>
    <td><?php echo $dataAccepted['deliveryboy_address'] ?></td>
    <td><img src="../Assets/Files/Deliveryboy/Photo/<?php echo $dataAccepted['deliveryboy_photo'] ?>" width="100" /></td>
    <td><img src="../Assets/Files/Deliveryboy/Proof/<?php echo $dataAccepted['deliveryboy_proof'] ?>" width="100" /></td>
    <td><?php echo $dataAccepted['district_name'] ?></td>
    <td><?php echo $dataAccepted['place_name'] ?></td>
  </tr>
  <?php
  }
  ?>
</table>

<h3>Rejected Delivery Boys</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>SI.NO</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Address</th>
    <th>Photo</th>
    <th>Proof</th>
    <th>District</th>
    <th>Place</th>
  </tr>
  <?php
  $selQryRejected = "SELECT * FROM tbl_deliveryboy u
                     INNER JOIN tbl_place p ON u.place_id=p.place_id 
                     INNER JOIN tbl_district d ON p.district_id=d.district_id 
                     WHERE u.deliveryboy_status=2";
  $k = 0;
  $rowRejected = $Con->query($selQryRejected);
  while ($dataRejected = $rowRejected->fetch_assoc()) {
      $k++;
  ?>
  <tr>
    <td><?php echo $k ?></td>
    <td><?php echo $dataRejected['deliveryboy_name'] ?></td>
    <td><?php echo $dataRejected['deliveryboy_email'] ?></td>
    <td><?php echo $dataRejected['deliveryboy_contact'] ?></td>
    <td><?php echo $dataRejected['deliveryboy_address'] ?></td>
    <td><img src="../Assets/Files/Deliveryboy/Photo/<?php echo $dataRejected['deliveryboy_photo'] ?>" width="100" /></td>
    <td><img src="../Assets/Files/Deliveryboy/Proof/<?php echo $dataRejected['deliveryboy_proof'] ?>" width="100" /></td>
    <td><?php echo $dataRejected['district_name'] ?></td>
    <td><?php echo $dataRejected['place_name'] ?></td>
  </tr>
  <?php
  }
  ?>
</table>

</body>
</html>
